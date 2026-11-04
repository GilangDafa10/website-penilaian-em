<template>
    <div class="flex min-h-screen bg-gray-100">
        <Head :title="title" />
        <a href="#main-content" class="skip-link">Lewati navigasi</a>
        <div v-if="isMobileMenuOpen" class="fixed inset-0 z-40 bg-black/50 lg:hidden" aria-hidden="true" @click="closeMobileMenu()"></div>
        <aside id="primary-navigation" ref="sidebar" aria-label="Navigasi utama" :inert="isMobile && !isMobileMenuOpen" :role="isMobileMenuOpen ? 'dialog' : undefined" :aria-modal="isMobileMenuOpen ? true : undefined" class="sidebar-motion fixed top-0 z-50 flex h-dvh flex-col bg-white text-gray-800 lg:sticky" :class="[compact ? 'w-20' : 'w-64', isMobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']" @keydown="onSidebarKeydown">
            <div class="flex min-h-20 items-center gap-3 border-b border-gray-200 px-4 py-3">
                <img :src="logoEM" alt="Logo EM" class="h-9 w-auto shrink-0" />
                <span v-if="!compact" class="text-lg font-bold">E-Mailkomp</span>
                <button ref="mobileClose" type="button" @click="closeMobileMenu()" aria-label="Tutup navigasi" class="ml-auto flex min-h-11 min-w-11 items-center justify-center rounded-md text-gray-600 hover:bg-gray-100 lg:hidden"><X class="h-5 w-5" aria-hidden="true" /></button>
            </div>
            <nav class="flex-1 space-y-2 overflow-y-auto p-3" aria-label="Menu aplikasi">
                <Link v-for="item in menuItems" :key="item.href" :href="item.href" :aria-current="isActive(item.href) ? 'page' : undefined" :aria-label="item.name" :title="compact ? item.name : undefined" @click="closeMobileMenu(false)" class="flex min-h-12 items-center gap-3 rounded-lg px-3 py-3 hover:bg-gray-100" :class="isActive(item.href) ? 'bg-indigo-50 font-semibold text-indigo-900' : 'text-gray-700'">
                    <component :is="item.icon" class="h-5 w-5 shrink-0" aria-hidden="true" /><span :class="compact ? 'sr-only' : ''">{{ item.name }}</span>
                </Link>
            </nav>
            <div class="hidden border-t border-gray-200 p-3 lg:block">
                <button type="button" @click="isCollapsed = !isCollapsed" :aria-expanded="!isCollapsed" aria-controls="primary-navigation" :aria-label="compact ? 'Perluas navigasi' : 'Ringkas navigasi'" class="flex min-h-11 w-full items-center gap-3 rounded-md px-3 text-gray-700 hover:bg-gray-100">
                    <component :is="compact ? PanelLeftOpen : PanelLeftClose" class="h-5 w-5 shrink-0" aria-hidden="true" /><span v-if="!compact">Ringkas navigasi</span>
                </button>
            </div>
        </aside>
        <div class="flex min-w-0 flex-1 flex-col" :inert="isMobileMenuOpen">
            <header class="sticky top-0 z-30 flex min-h-20 items-center justify-between gap-3 bg-white p-3 shadow-sm sm:p-4">
                <button ref="mobileTrigger" type="button" @click="openMobileMenu" aria-label="Buka navigasi" :aria-expanded="isMobileMenuOpen" aria-controls="primary-navigation" class="flex min-h-11 min-w-11 items-center justify-center rounded-md text-gray-700 hover:bg-gray-100 lg:hidden"><Menu class="h-6 w-6" aria-hidden="true" /></button>
                <div class="ml-auto flex min-w-0 items-center gap-3">
                    <span class="max-w-40 truncate text-sm text-gray-700 sm:max-w-none" :title="page.props.auth?.user?.nama">Halo, {{ page.props.auth?.user?.nama }}</span>
                    <Link href="/logout" method="post" as="button" class="action-button bg-red-700 text-white hover:bg-red-800">Keluar</Link>
                </div>
            </header>
            <main id="main-content" tabindex="-1" class="min-w-0 flex-1 p-3 sm:p-4 md:p-6">
                <div class="mx-auto max-w-7xl">
                    <StatusMessage v-if="page.props.flash?.success" :message="page.props.flash.success" class="mb-5" />
                    <StatusMessage v-if="page.props.flash?.error" :message="page.props.flash.error" tone="error" class="mb-5" />
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>

<script setup>
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Home, Users, ClipboardList, UserRound, BarChart3, Menu, X, PanelLeftClose, PanelLeftOpen } from 'lucide-vue-next';
import StatusMessage from '@/Components/StatusMessage.vue';
import logoEM from '../../../images/logo-em.png';

defineProps({ title: { type: String, default: 'E-Mailkomp' } });
const page = usePage();
const isCollapsed = ref(false);
const isMobile = ref(false);
const isMobileMenuOpen = ref(false);
const sidebar = ref(null);
const mobileTrigger = ref(null);
const mobileClose = ref(null);
let previousOverflow = '';
const compact = computed(() => !isMobile.value && isCollapsed.value);
const menuItems = computed(() => {
    const role = page.props.auth?.user?.role?.nama_role;
    const dashboard = { name: 'Dashboard', href: '/dashboard', icon: Home };
    if (role === 'Admin') return [dashboard, { name: 'Kelola pengguna', href: '/usercontrol', icon: Users }, { name: 'Hasil penilaian', href: '/hasilnilai', icon: BarChart3 }];
    if (['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff'].includes(role)) return [dashboard, { name: 'Profil', href: '/profil', icon: UserRound }, { name: 'Penilaian', href: '/penilaian', icon: ClipboardList }];
    return [dashboard];
});
const isActive = (path) => page.url.split('?')[0] === path || page.url.startsWith(path + '/');
async function openMobileMenu() {
    isMobileMenuOpen.value = true;
    await nextTick();
    mobileClose.value?.focus();
}
function closeMobileMenu(restoreFocus = true) {
    if (!isMobileMenuOpen.value) return;
    isMobileMenuOpen.value = false;
    if (restoreFocus) nextTick(() => mobileTrigger.value?.focus());
}
function onSidebarKeydown(event) {
    if (!isMobileMenuOpen.value) return;
    if (event.key === 'Escape') { event.preventDefault(); closeMobileMenu(); }
    if (event.key !== 'Tab') return;
    const controls = [...sidebar.value.querySelectorAll('a[href], button:not([disabled])')].filter(el => el.getClientRects().length);
    const first = controls[0], last = controls.at(-1);
    if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
    else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
}
function handleResize() {
    isMobile.value = window.innerWidth < 1024;
    if (!isMobile.value) closeMobileMenu(false);
}
onMounted(() => {
    handleResize();
    try { isCollapsed.value = localStorage.getItem('sidebarCollapsed') === 'true'; } catch { /* Storage may be disabled. */ }
    window.addEventListener('resize', handleResize);
});
onUnmounted(() => {
    window.removeEventListener('resize', handleResize);
    if (isMobileMenuOpen.value) document.body.style.overflow = previousOverflow;
});
watch(isCollapsed, value => { try { localStorage.setItem('sidebarCollapsed', String(value)); } catch { /* Navigation remains usable. */ } });
watch(isMobileMenuOpen, value => {
    if (value) { previousOverflow = document.body.style.overflow; document.body.style.overflow = 'hidden'; }
    else document.body.style.overflow = previousOverflow;
});
watch(() => page.url, () => closeMobileMenu(false));
</script>
