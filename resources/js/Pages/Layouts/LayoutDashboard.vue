<template>
    <div
        class="group/app [--side:238px] [--sidebar-expanded:238px] [--sidebar-padding:19px] max-[1191px]:[--side:212px]
            max-[1191px]:[--sidebar-expanded:212px] max-[1191px]:[--sidebar-padding:13px] max-[1001px]:[--side:76px]
            max-[1001px]:[--sidebar-padding:10px] max-[601px]:[--side:0px] [&.is-compact]:[--side:76px]
            [&.is-compact]:[--sidebar-padding:10px] min-[1001px]:overflow-x-clip"
        :class="{ 'is-compact': isCollapsed && !isMobile, 'sidebar-animating': sidebarAnimating }"
    >
        <Head :title="title" />
        <a href="#main-content" class="fixed top-2 left-2 z-100 -translate-y-[200%] bg-white p-3 focus:translate-y-0">Lewati navigasi</a>
        <aside
            id="primary-navigation"
            ref="sidebar"
            class="fixed inset-y-0 left-0 z-30 flex w-[var(--sidebar-expanded)] flex-col bg-brand px-[var(--sidebar-padding)]
                pt-7.5 pb-5 text-white min-[1001px]:[clip-path:inset(0_calc(var(--sidebar-expanded)_-_var(--side))_0_0)]
                min-[1001px]:group-[.sidebar-animating]/app:transition-[clip-path_300ms_cubic-bezier(0.16,1,0.3,1)]
                min-[1001px]:group-[.sidebar-animating]/app:will-change-[clip-path] max-[1001px]:w-19 max-[1001px]:pt-6
                max-[1001px]:pb-4 max-[601px]:z-50 max-[601px]:w-64.5 max-[601px]:-translate-x-full max-[601px]:px-4.25
                max-[601px]:py-6.25 max-[601px]:transition-transform max-[601px]:duration-200
                max-[601px]:[&.open]:translate-x-0 min-[601px]:[@media(max-height:560px)]:pt-4.5
                min-[601px]:[@media(max-height:560px)]:pb-3"
            :class="{ open: mobileOpen }"
            aria-label="Navigasi utama"
            :inert="isMobile && !mobileOpen"
            :role="mobileOpen ? 'dialog' : undefined"
            :aria-modal="mobileOpen ? true : undefined"
            @keydown="onSidebarKeydown"
        >
            <Link
                href="/dashboard"
                class="flex shrink-0 items-center gap-2.75 px-3 pb-8.25 font-display max-[1001px]:px-2 max-[1001px]:pb-7
                    max-[601px]:pl-2.25 min-[1001px]:group-[.is-compact]/app:px-2
                    min-[601px]:[@media(max-height:560px)]:pb-4.5"
                aria-label="E-Mailkomp, dashboard"
            >
                <span
                    class="brand-mark grid h-10.75 w-10 shrink-0 place-items-center rounded-[11px] bg-white max-[1001px]:w-9.75
                        max-[601px]:mr-px"
                >
                    <img :src="logoEM" alt="Logo EM" class="h-8.5 w-auto" />
                </span>
                <div
                    class="shrink-0 whitespace-nowrap max-[1001px]:hidden max-[601px]:block
                        min-[1001px]:group-[.is-compact]/app:invisible min-[1001px]:group-[.is-compact]/app:-translate-x-2
                        min-[1001px]:group-[.is-compact]/app:opacity-0 min-[1001px]:group-[.is-compact]/app:pointer-events-none
                        min-[1001px]:group-[.sidebar-animating]/app:transition-[opacity_140ms_ease-out_80ms,translate_220ms_ease-out_80ms,visibility_0s]
                        min-[1001px]:group-[.sidebar-animating.is-compact]/app:transition-[opacity_110ms_ease-out,translate_160ms_ease-out,visibility_0s_110ms]"
                >
                    <span class="text-lg font-[750] tracking-[-.65px]">E-Mailkomp</span>
                    <span class="mt-0.75 block font-sans text-[11px] tracking-[.45px] text-[#b5c4e2]">RUANG EVALUASI EM</span>
                </div>
            </Link>
            <button
                ref="mobileClose"
                type="button"
                data-ui="icon-button"
                class="w-9.5 h-10.5 bg-transparent grid place-items-center text-[#536179] rounded-lg hover:bg-[#f0f3f9] absolute
                    top-6.5 right-2.5 hidden text-[#bfcce5] max-[601px]:grid"
                aria-label="Tutup navigasi"
                @click="closeMobile()"
            >
                <X aria-hidden="true" />
            </button>
            <p
                class="mt-3.75 mb-3 shrink-0 px-3.75 text-[11px] font-[650] tracking-[1.5px] text-[#a7b8d9] uppercase
                    max-[1001px]:hidden max-[601px]:block min-[601px]:[@media(max-height:560px)]:my-2
                    min-[1001px]:group-[.is-compact]/app:invisible min-[1001px]:group-[.is-compact]/app:-translate-x-2
                    min-[1001px]:group-[.is-compact]/app:opacity-0 min-[1001px]:group-[.is-compact]/app:pointer-events-none
                    min-[1001px]:group-[.sidebar-animating]/app:transition-[opacity_140ms_ease-out_80ms,translate_220ms_ease-out_80ms,visibility_0s]
                    min-[1001px]:group-[.sidebar-animating.is-compact]/app:transition-[opacity_110ms_ease-out,translate_160ms_ease-out,visibility_0s_110ms]"
            >Ruang kerja</p>
            <nav
                aria-label="Menu aplikasi"
                class="flex-none overflow-visible min-[1001px]:w-[calc(var(--side)_-_var(--sidebar-padding)*2)]"
            >
                <Link
                    v-for="item in menuItems"
                    :key="item.href"
                    :href="item.href"
                    class="nav-item relative my-1 flex min-h-11.5 items-center gap-3 rounded-[9px] px-3.75 py-3.25 font-display
                        text-[13px] font-[550] text-[#bfcce5] hover:bg-[#12316b] hover:text-white aria-[current=page]:bg-[#244279]
                        aria-[current=page]:text-white [&[aria-current=page]>svg]:text-[#ff9d55] max-[1001px]:justify-center
                        max-[1001px]:p-3.5 max-[1001px]:[&>svg]:size-5.5 max-[601px]:justify-start max-[601px]:text-xs
                        min-[1001px]:group-[.is-compact]/app:px-4.5 min-[1001px]:group-[.is-compact]/app:py-3.5"
                    :aria-current="isActive(item.href) ? 'page' : undefined"
                    :aria-label="item.name"
                    :title="item.name"
                    @click="closeMobile(false)"
                >
                    <component :is="item.icon" aria-hidden="true" />
                    <span
                        class="whitespace-nowrap min-[1001px]:absolute min-[1001px]:start-11.75 max-[1001px]:hidden max-[601px]:block
                            min-[1001px]:group-[.is-compact]/app:invisible min-[1001px]:group-[.is-compact]/app:-translate-x-2
                            min-[1001px]:group-[.is-compact]/app:opacity-0 min-[1001px]:group-[.is-compact]/app:pointer-events-none
                            min-[1001px]:group-[.sidebar-animating]/app:transition-[opacity_140ms_ease-out_80ms,translate_220ms_ease-out_80ms,visibility_0s]
                            min-[1001px]:group-[.sidebar-animating.is-compact]/app:transition-[opacity_110ms_ease-out,translate_160ms_ease-out,visibility_0s_110ms]"
                    >{{ item.name }}</span>
                    <b
                        v-if="item.href === '/penilaian' && page.props.evaluation"
                        class="ml-auto min-w-5.75 rounded-[5px] bg-white/10 px-1.25 py-0.25 text-center font-sans text-xs text-white
                            min-[1001px]:absolute min-[1001px]:right-3 max-[1001px]:hidden max-[601px]:inline
                            min-[1001px]:group-[.is-compact]/app:invisible min-[1001px]:group-[.is-compact]/app:-translate-x-2
                            min-[1001px]:group-[.is-compact]/app:opacity-0 min-[1001px]:group-[.is-compact]/app:pointer-events-none
                            min-[1001px]:group-[.sidebar-animating]/app:transition-[opacity_140ms_ease-out_80ms,translate_220ms_ease-out_80ms,visibility_0s]
                            min-[1001px]:group-[.sidebar-animating.is-compact]/app:transition-[opacity_110ms_ease-out,translate_160ms_ease-out,visibility_0s_110ms]"
                    >{{ page.props.evaluation.remaining }}</b>
                </Link>
            </nav>
            <div
                class="mx-3 mt-6.5 mb-5.5 h-px shrink-0 bg-white/8
                    min-[1001px]:w-[calc(var(--side)_-_var(--sidebar-padding)*2_-_24px)] max-[1001px]:mx-1.25
                    min-[601px]:[@media(max-height:560px)]:mt-3.75 min-[601px]:[@media(max-height:560px)]:mb-3.5"
            ></div>
            <Link
                href="/panduan"
                class="nav-item relative my-1 flex min-h-11.5 items-center gap-3 rounded-[9px] px-3.75 py-3.25 font-display
                    text-[13px] font-[550] text-[#bfcce5] hover:bg-[#12316b] hover:text-white aria-[current=page]:bg-[#244279]
                    aria-[current=page]:text-white [&[aria-current=page]>svg]:text-[#ff9d55] max-[1001px]:justify-center
                    max-[1001px]:p-3.5 max-[1001px]:[&>svg]:size-5.5 max-[601px]:justify-start max-[601px]:text-xs
                    min-[1001px]:group-[.is-compact]/app:px-4.5 min-[1001px]:group-[.is-compact]/app:py-3.5 shrink-0
                    min-[1001px]:w-[calc(var(--side)_-_var(--sidebar-padding)*2)]"
                :aria-current="isActive('/panduan') ? 'page' : undefined"
                aria-label="Panduan penilaian"
                title="Panduan penilaian"
                @click="closeMobile(false)"
            >
                <CircleHelp aria-hidden="true" />
                <span
                    class="whitespace-nowrap min-[1001px]:absolute min-[1001px]:start-11.75 max-[1001px]:hidden max-[601px]:block
                        min-[1001px]:group-[.is-compact]/app:invisible min-[1001px]:group-[.is-compact]/app:-translate-x-2
                        min-[1001px]:group-[.is-compact]/app:opacity-0 min-[1001px]:group-[.is-compact]/app:pointer-events-none
                        min-[1001px]:group-[.sidebar-animating]/app:transition-[opacity_140ms_ease-out_80ms,translate_220ms_ease-out_80ms,visibility_0s]
                        min-[1001px]:group-[.sidebar-animating.is-compact]/app:transition-[opacity_110ms_ease-out,translate_160ms_ease-out,visibility_0s_110ms]"
                >Panduan penilaian</span>
            </Link>
            <button
                type="button"
                class="nav-item relative my-1 flex min-h-11.5 items-center gap-3 rounded-[9px] px-3.75 py-3.25 font-display
                    text-[13px] font-[550] text-[#bfcce5] hover:bg-[#12316b] hover:text-white aria-[current=page]:bg-[#244279]
                    aria-[current=page]:text-white [&[aria-current=page]>svg]:text-[#ff9d55] max-[1001px]:justify-center
                    max-[1001px]:p-3.5 max-[1001px]:[&>svg]:size-5.5 max-[601px]:justify-start max-[601px]:text-xs
                    min-[1001px]:group-[.is-compact]/app:px-4.5 min-[1001px]:group-[.is-compact]/app:py-3.5 w-full shrink-0
                    bg-transparent text-left max-[1001px]:hidden min-[1001px]:w-[calc(var(--side)_-_var(--sidebar-padding)*2)]"
                :aria-expanded="!isCollapsed"
                aria-controls="primary-navigation"
                :aria-label="isCollapsed ? 'Perluas navigasi' : 'Ringkas navigasi'"
                :title="isCollapsed ? 'Perluas navigasi' : 'Ringkas navigasi'"
                @click="toggleSidebar"
            >
                <component :is="isCollapsed ? PanelLeftOpen : PanelLeftClose" aria-hidden="true" />
                <span
                    class="whitespace-nowrap min-[1001px]:absolute min-[1001px]:start-11.75 max-[1001px]:hidden max-[601px]:block
                        min-[1001px]:group-[.is-compact]/app:invisible min-[1001px]:group-[.is-compact]/app:-translate-x-2
                        min-[1001px]:group-[.is-compact]/app:opacity-0 min-[1001px]:group-[.is-compact]/app:pointer-events-none
                        min-[1001px]:group-[.sidebar-animating]/app:transition-[opacity_140ms_ease-out_80ms,translate_220ms_ease-out_80ms,visibility_0s]
                        min-[1001px]:group-[.sidebar-animating.is-compact]/app:transition-[opacity_110ms_ease-out,translate_160ms_ease-out,visibility_0s_110ms]"
                >Ringkas navigasi</span>
            </button>
        </aside>
        <div v-if="mobileOpen" class="fixed inset-0 z-40 bg-[#001437]/50" aria-hidden="true" @click="closeMobile()"></div>
        <div ref="shell" class="ml-[var(--side)] min-h-screen" :inert="mobileOpen">
            <header
                class="sticky top-0 z-20 flex h-19.5 items-center gap-5 border-b border-line bg-white/93 px-10 max-[1191px]:px-7
                    max-[1001px]:gap-4 max-[601px]:h-17 max-[601px]:gap-2.5 max-[601px]:px-4.5"
            >
                <button
                    ref="mobileTrigger"
                    type="button"
                    data-ui="icon-button"
                    class="w-9.5 h-10.5 bg-transparent grid place-items-center text-[#536179] rounded-lg hover:bg-[#f0f3f9] hidden
                        max-[601px]:grid max-[601px]:h-10 max-[601px]:w-8 max-[601px]:p-0"
                    aria-label="Buka navigasi"
                    :aria-expanded="mobileOpen"
                    aria-controls="primary-navigation"
                    @click="openMobile"
                >
                    <Menu aria-hidden="true" />
                </button>
                <div
                    class="flex items-center gap-2.5 text-[13px] whitespace-nowrap text-[#5d6f87] max-[601px]:gap-1.75
                        max-[601px]:text-xs"
                >
                    <span class="max-[601px]:hidden">Ruang kerja</span>
                    <ChevronRight class="size-3.25 max-[601px]:hidden" aria-hidden="true" />
                    <strong class="font-medium text-[#344155]">{{ title }}</strong>
                </div>
                <form
                    class="ml-auto flex w-57.5 items-center gap-2.25 text-[#5d6f87] max-[1191px]:w-45 max-[1001px]:w-52.5
                        max-[601px]:hidden"
                    role="search"
                    @submit.prevent="searchMembers"
                >
                    <Search aria-hidden="true" />
                    <label class="sr-only" for="workspace-search">Cari anggota</label>
                    <input
                        id="workspace-search"
                        ref="searchInput"
                        v-model="query"
                        type="search"
                        maxlength="100"
                        placeholder="Cari anggota…"
                        autocomplete="off"
                        class="min-h-11 w-full border-0 bg-transparent text-[13px] text-ink outline-none"
                     />
                    <kbd class="rounded-sm border border-line px-1.25 py-0.75 text-[10px] whitespace-nowrap text-[#5d6f87]">Ctrl K</kbd>
                </form>
                <div ref="topActions" class="relative flex items-center gap-4.25 max-[601px]:ml-auto max-[601px]:gap-2.25">
                    <button
                        type="button"
                        data-ui="icon-button"
                        class="w-9.5 h-10.5 bg-transparent grid place-items-center text-[#536179] rounded-lg hover:bg-[#f0f3f9] relative
                            max-[601px]:h-8.75 max-[601px]:w-7.5"
                        :class="page.props.evaluation?.remaining > 0 ? 'after:absolute after:top-2.25 after:right-2.25 after:size-1.25 after:rounded-full after:bg-accent after:shadow-[0_0_0_2px_white]' : ''"
                        aria-label="Informasi penilaian"
                        :aria-expanded="popover === 'info'"
                        @click="togglePopover('info')"
                    >
                        <Bell aria-hidden="true" />
                    </button>
                    <div class="h-6.5 w-px bg-line max-[601px]:hidden"></div>
                    <button
                        type="button"
                        class="grid size-10 shrink-0 place-items-center rounded-[13px] border-0 bg-[#fff0e2] font-display text-xs
                            font-[750] text-[#a65013] max-[601px]:size-8 max-[601px]:rounded-[10px] max-[601px]:p-0
                            max-[601px]:text-[10px]"
                        aria-label="Buka menu akun"
                        :aria-expanded="popover === 'account'"
                        @click="togglePopover('account')"
                    >{{ initials(user?.nama) }}</button>
                    <section
                        v-if="popover"
                        class="absolute top-13 right-0 z-35 w-71.25 rounded-[11px] border border-line bg-white p-4.75 text-ink
                            shadow-[0_12px_35px_#011b541a] max-[601px]:-right-1.25 max-[601px]:w-[min(285px,calc(100vw_-_32px))]
                            [&_h2]:mb-2 [&_h2]:text-[15px] [&_p]:text-sm [&_p]:leading-[1.6] [&_p]:wrap-anywhere [&_p]:text-muted"
                        aria-label="Informasi akun"
                    >
                        <template v-if="popover === 'info'">
                            <h2>{{ isAdmin ? 'Ruang evaluasi organisasi' : 'Status penilaianmu' }}</h2>
                            <p v-if="page.props.evaluation">Kamu sudah menilai {{ page.props.evaluation.completed }} dari {{ page.props.evaluation.total }} anggota yang sesuai kewenanganmu.</p>
                            <p v-else>{{ isAdmin ? 'Rekap hanya memuat masukan yang sudah dikirim anggota.' : 'Daftar penilaian mengikuti role, bidang, dan divisi akunmu.' }}</p>
                            <Link
                                :href="isAdmin ? '/hasilnilai' : '/penilaian'"
                                data-ui="btn"
                                class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                                    rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                                    [&_svg]:w-4 bg-brand text-white hover:bg-[#173c7d] max-[601px]:py-3 max-[601px]:px-3.5
                                    max-[601px]:text-[11px] min-[601px]:text-[13px] mt-3.75 w-full"
                                @click="popover = null"
                            >{{ isAdmin ? 'Buka rekap' : 'Lihat daftar penilaian' }}<ArrowRight aria-hidden="true" /></Link>
                        </template>
                        <template v-else>
                            <h2>{{ user?.nama }}</h2>
                            <p>{{ user?.nim }} · {{ user?.role?.nama_role || 'Role belum ditetapkan' }}</p>
                            <div class="mt-3.25 grid gap-1.25">
                                <Link
                                    href="/profil"
                                    class="flex items-center gap-2.25 rounded-md bg-transparent px-2 py-2.5 text-left text-sm text-[#354f74]
                                        hover:bg-[#eef3fa]"
                                    @click="popover = null"
                                ><UserRound aria-hidden="true" />Profil saya</Link>
                                <Link
                                    href="/panduan"
                                    class="flex items-center gap-2.25 rounded-md bg-transparent px-2 py-2.5 text-left text-sm text-[#354f74]
                                        hover:bg-[#eef3fa]"
                                    @click="popover = null"
                                ><CircleHelp aria-hidden="true" />Panduan penilaian</Link>
                                <Link
                                    href="/logout"
                                    method="post"
                                    as="button"
                                    class="flex items-center gap-2.25 rounded-md bg-transparent px-2 py-2.5 text-left text-sm text-[#354f74]
                                        hover:bg-[#eef3fa]"
                                ><LogOut aria-hidden="true" />Keluar dari akun</Link>
                            </div>
                        </template>
                    </section>
                </div>
            </header>
            <main
                id="main-content"
                ref="mainContent"
                class="mx-auto max-w-357.5 px-10 pt-8.25 pb-7 min-[1600px]:pt-10.5 max-[1191px]:p-7 max-[801px]:p-6.25
                    max-[601px]:px-4.5 max-[601px]:py-6"
                tabindex="-1"
            >
                <StatusMessage v-if="page.props.flash?.success && !page.props.flash?.toast" :message="page.props.flash.success" />
                <StatusMessage v-if="page.props.flash?.error" :message="page.props.flash.error" tone="error" />
                <slot />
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
