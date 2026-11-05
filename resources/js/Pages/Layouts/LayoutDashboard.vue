<template>
    <div class="app-root" :class="{ 'is-compact': isCollapsed && !isMobile, 'sidebar-animating': sidebarAnimating }">
        <Head :title="title" />
        <a href="#main-content" class="skip">Lewati navigasi</a>
        <aside id="primary-navigation" ref="sidebar" class="sidebar" :class="{ open: mobileOpen }" aria-label="Navigasi utama" :inert="isMobile && !mobileOpen" :role="mobileOpen ? 'dialog' : undefined" :aria-modal="mobileOpen ? true : undefined" @keydown="onSidebarKeydown">
            <Link href="/dashboard" class="brand" aria-label="E-Mailkomp, dashboard"><span class="brand-mark"><img :src="logoEM" alt="Logo EM" /></span><div class="brand-copy"><span class="brand-name">E-Mailkomp</span><span class="brand-caption">RUANG EVALUASI EM</span></div></Link>
            <button ref="mobileClose" type="button" class="icon-button side-close" aria-label="Tutup navigasi" @click="closeMobile()"><X aria-hidden="true" /></button>
            <p class="nav-label">Ruang kerja</p>
            <nav aria-label="Menu aplikasi"><Link v-for="item in menuItems" :key="item.href" :href="item.href" class="nav-item" :class="{ active: isActive(item.href) }" :aria-current="isActive(item.href) ? 'page' : undefined" :aria-label="item.name" :title="item.name" @click="closeMobile(false)"><component :is="item.icon" aria-hidden="true" /><span class="nav-copy">{{ item.name }}</span><b v-if="item.href === '/penilaian' && page.props.evaluation" class="nav-count">{{ page.props.evaluation.remaining }}</b></Link></nav>
            <div class="nav-separator"></div>
            <Link href="/panduan" class="nav-item" :class="{ active: isActive('/panduan') }" aria-label="Panduan penilaian" title="Panduan penilaian" @click="closeMobile(false)"><CircleHelp aria-hidden="true" /><span class="nav-copy">Panduan penilaian</span></Link>
            <button type="button" class="nav-item compact-toggle" :aria-expanded="!isCollapsed" aria-controls="primary-navigation" :aria-label="isCollapsed ? 'Perluas navigasi' : 'Ringkas navigasi'" :title="isCollapsed ? 'Perluas navigasi' : 'Ringkas navigasi'" @click="toggleSidebar"><component :is="isCollapsed ? PanelLeftOpen : PanelLeftClose" aria-hidden="true" /><span class="nav-copy">Ringkas navigasi</span></button>
        </aside>
        <div v-if="mobileOpen" class="overlay open" aria-hidden="true" @click="closeMobile()"></div>
        <div ref="shell" class="shell" :inert="mobileOpen">
            <header class="topbar">
                <button ref="mobileTrigger" type="button" class="icon-button mobile-toggle" aria-label="Buka navigasi" :aria-expanded="mobileOpen" aria-controls="primary-navigation" @click="openMobile"><Menu aria-hidden="true" /></button>
                <div class="crumb"><span class="crumb-parent">Ruang kerja</span><ChevronRight class="crumb-arrow" aria-hidden="true" /><strong>{{ title }}</strong></div>
                <form class="header-search" role="search" @submit.prevent="searchMembers"><Search aria-hidden="true" /><label class="sr-only" for="workspace-search">Cari anggota</label><input id="workspace-search" ref="searchInput" v-model="query" type="search" maxlength="100" placeholder="Cari anggota…" autocomplete="off" /><kbd>Ctrl K</kbd></form>
                <div ref="topActions" class="top-actions">
                    <button type="button" class="icon-button" :class="{ notification: page.props.evaluation?.remaining > 0 }" aria-label="Informasi penilaian" :aria-expanded="popover === 'info'" @click="togglePopover('info')"><Bell aria-hidden="true" /></button>
                    <div class="top-divider"></div>
                    <button type="button" class="avatar avatar-button orange" aria-label="Buka menu akun" :aria-expanded="popover === 'account'" @click="togglePopover('account')">{{ initials(user?.nama) }}</button>
                    <section v-if="popover" class="header-popover" aria-label="Informasi akun">
                        <template v-if="popover === 'info'"><h2>{{ isAdmin ? 'Ruang evaluasi organisasi' : 'Status penilaianmu' }}</h2><p v-if="page.props.evaluation">Kamu sudah menilai {{ page.props.evaluation.completed }} dari {{ page.props.evaluation.total }} anggota yang sesuai kewenanganmu.</p><p v-else>{{ isAdmin ? 'Rekap hanya memuat masukan yang sudah dikirim anggota.' : 'Daftar penilaian mengikuti role, bidang, dan divisi akunmu.' }}</p><Link :href="isAdmin ? '/hasilnilai' : '/penilaian'" class="btn primary" @click="popover = null">{{ isAdmin ? 'Buka rekap' : 'Lihat daftar penilaian' }}<ArrowRight aria-hidden="true" /></Link></template>
                        <template v-else><h2>{{ user?.nama }}</h2><p>{{ user?.nim }} · {{ user?.role?.nama_role || 'Role belum ditetapkan' }}</p><div class="account-menu"><Link href="/profil" @click="popover = null"><UserRound aria-hidden="true" />Profil saya</Link><Link href="/panduan" @click="popover = null"><CircleHelp aria-hidden="true" />Panduan penilaian</Link><Link href="/logout" method="post" as="button"><LogOut aria-hidden="true" />Keluar dari akun</Link></div></template>
                    </section>
                </div>
            </header>
            <main id="main-content" ref="mainContent" class="main" tabindex="-1">
                <StatusMessage v-if="page.props.flash?.success && !page.props.flash?.toast" :message="page.props.flash.success" />
                <StatusMessage v-if="page.props.flash?.error" :message="page.props.flash.error" tone="error" />
                <slot />
                <footer class="footer"><span>E-Mailkomp · Ruang evaluasi anggota</span><span class="footer-caption">Eksekutif Mahasiswa Ilmu Komputer</span><Link href="/panduan">Panduan penilaian</Link></footer>
            </main>
        </div>
    </div>
</template>
<script setup>
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { Home, Users, ClipboardList, UserRound, BarChart3, CircleHelp, ArrowRight, Bell, Search, Menu, X, ChevronRight, PanelLeftOpen, PanelLeftClose, LogOut } from 'lucide-vue-next';
import StatusMessage from '@/Components/StatusMessage.vue';
import { initials } from '@/lib/workspace';
import logoEM from '../../../images/logo-em.png';

defineProps({ title: { type: String, default: 'Dashboard' } });
const page = usePage();
const user = computed(() => page.props.auth?.user);
const isAdmin = computed(() => user.value?.role?.nama_role === 'Admin');
const canEvaluate = computed(() => ['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff'].includes(user.value?.role?.nama_role));
const menuItems = computed(() => [
    { name: 'Dashboard', href: '/dashboard', icon: Home },
    ...(isAdmin.value ? [{ name: 'Hasil penilaian', href: '/hasilnilai', icon: BarChart3 }, { name: 'Kelola anggota', href: '/usercontrol', icon: Users }]
        : canEvaluate.value ? [{ name: 'Penilaian', href: '/penilaian', icon: ClipboardList }, { name: 'Profil saya', href: '/profil', icon: UserRound }] : [{ name: 'Profil saya', href: '/profil', icon: UserRound }]),
]);
const isActive = path => page.url.split('?')[0] === path || page.url.startsWith(path + '/');
const isCollapsed = ref(false), isMobile = ref(false), mobileOpen = ref(false), popover = ref(null), query = ref('');
const sidebarAnimating = ref(false), shell = ref(null);
const sidebar = ref(null), mobileTrigger = ref(null), mobileClose = ref(null), mainContent = ref(null), topActions = ref(null), searchInput = ref(null);
let previousOverflow = '', motionRun = 0, motionTimer, sidebarAnimations = [];
function stopSidebarMotion() {
    motionRun++;
    clearTimeout(motionTimer);
    sidebarAnimations.forEach(animation => animation.cancel());
    sidebarAnimations = [];
    sidebarAnimating.value = false;
}
async function toggleSidebar() {
    if (window.innerWidth <= 1000) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !shell.value?.animate) {
        stopSidebarMotion();
        isCollapsed.value = !isCollapsed.value;
        return;
    }
    const elements = () => [shell.value, sidebar.value?.querySelector('.brand-mark'), ...sidebar.value.querySelectorAll('.nav-item > svg')].filter(Boolean);
    const before = elements().map(element => element.getBoundingClientRect());
    const run = ++motionRun;
    clearTimeout(motionTimer);
    sidebarAnimations.forEach(animation => animation.cancel());
    sidebarAnimations = [];
    sidebarAnimating.value = true;
    isCollapsed.value = !isCollapsed.value;
    await nextTick();
    if (run !== motionRun) return;
    // Reflow once, then carry the old positions into the new layout with transforms.
    const targets = elements().map((element, index) => ({ element, left: element.getBoundingClientRect().left, before: before[index] }));
    targets.forEach(({ element, left, before }) => {
        if (!before || Math.abs(before.left - left) < 0.5) return;
        sidebarAnimations.push(element.animate([
            { transform: 'translateX(' + (before.left - left) + 'px)' },
            { transform: 'translateX(0)' },
        ], { duration: 300, easing: 'cubic-bezier(0.16, 1, 0.3, 1)' }));
    });
    motionTimer = setTimeout(() => {
        if (run !== motionRun) return;
        sidebarAnimations = [];
        sidebarAnimating.value = false;
    }, 320);
}
function resize() { stopSidebarMotion(); isMobile.value = window.innerWidth <= 600; if (!isMobile.value) closeMobile(false); }
async function openMobile() { mobileOpen.value = true; popover.value = null; await nextTick(); mobileClose.value?.focus(); }
function closeMobile(restore = true) { if (!mobileOpen.value) return; mobileOpen.value = false; if (restore) nextTick(() => mobileTrigger.value?.focus()); }
function onSidebarKeydown(event) {
    if (!mobileOpen.value) return;
    if (event.key === 'Escape') { event.preventDefault(); closeMobile(); }
    if (event.key !== 'Tab') return;
    const controls = [...sidebar.value.querySelectorAll('a[href],button')].filter(el => el.getClientRects().length);
    if (event.shiftKey && document.activeElement === controls[0]) { event.preventDefault(); controls.at(-1)?.focus(); }
    else if (!event.shiftKey && document.activeElement === controls.at(-1)) { event.preventDefault(); controls[0]?.focus(); }
}
function togglePopover(name) { popover.value = popover.value === name ? null : name; }
function outside(event) { if (!topActions.value?.contains(event.target)) popover.value = null; }
function keyboard(event) {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k' && searchInput.value?.getClientRects().length) { event.preventDefault(); searchInput.value.focus(); }
    if (event.key === 'Escape' && popover.value) { popover.value = null; topActions.value?.querySelector('button')?.focus(); }
}
function searchMembers() {
    router.get(isAdmin.value ? '/usercontrol' : canEvaluate.value ? '/penilaian' : '/profil', query.value.trim() ? { search: query.value.trim() } : {});
}
onMounted(() => {
    resize();
    try { isCollapsed.value = localStorage.getItem('sidebarCollapsed') === 'true'; } catch {}
    window.addEventListener('resize', resize);
    document.addEventListener('click', outside);
    document.addEventListener('keydown', keyboard);
});
onUnmounted(() => {
    stopSidebarMotion();
    window.removeEventListener('resize', resize);
    document.removeEventListener('click', outside);
    document.removeEventListener('keydown', keyboard);
    if (mobileOpen.value) document.body.style.overflow = previousOverflow;
});
watch(isCollapsed, value => { try { localStorage.setItem('sidebarCollapsed', String(value)); } catch {} });
watch(mobileOpen, value => { if (value) { previousOverflow = document.body.style.overflow; document.body.style.overflow = 'hidden'; } else document.body.style.overflow = previousOverflow; });
watch(() => page.url, async () => { closeMobile(false); popover.value = null; await nextTick(); mainContent.value?.focus({ preventScroll: true }); });
</script>
