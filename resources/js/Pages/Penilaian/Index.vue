<template>
    <DashboardLayout title="Penilaian anggota">
        <Teleport to="body">
            <dialog
                ref="successDialog"
                class="m-auto w-[min(440px,calc(100vw_-_32px))] max-w-none max-h-[calc(100dvh_-_32px)] overflow-y-auto rounded-xl border border-line bg-white p-6 text-ink shadow-[0_20px_65px_#011b5433] backdrop:bg-[#00183f80] open:animate-[member-dialog-enter_180ms_ease-out] max-[601px]:p-5"
                aria-labelledby="evaluation-success-title"
                aria-describedby="evaluation-success-description"
                @cancel.prevent="closeSuccess"
                @click="onSuccessBackdrop"
                @keydown="onSuccessKeydown"
            >
                <h2 id="evaluation-success-title" class="text-xl">Penilaian tersimpan</h2>
                <p id="evaluation-success-description" class="mt-2 text-sm leading-relaxed text-muted wrap-anywhere">{{ submitted?.nama }} sudah dinilai.</p>
                <div class="mt-6 flex flex-wrap justify-end gap-3 max-[601px]:flex-col-reverse">
                    <button
                        type="button"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg border border-line px-4 py-2.5 text-sm font-semibold"
                        :class="nextTarget ? 'bg-white text-brand hover:bg-slate-50' : 'bg-brand text-white hover:bg-[#173c7d]'"
                        :data-success-primary="nextTarget ? undefined : ''"
                        @click="closeSuccess"
                    >{{ nextTarget ? 'Lihat daftar' : 'Selesai' }}</button>
                    <Link
                        v-if="nextTarget"
                        :href="'/penilaian/create/' + encodeURIComponent(nextTarget.nim)"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#173c7d]"
                        data-success-primary
                        @click="closeSuccess"
                    >Nilai berikutnya</Link>
                </div>
            </dialog>
        </Teleport>
            <PageHeading title="Penilaian anggota" description="Pilih anggota yang ingin kamu nilai." />
            <div
                class="flex items-center justify-between gap-4.5 mb-5 flex-wrap max-[601px]:gap-3.25 max-[601px]:items-stretch
                    max-[601px]:[&_[data-ui=tabs]]:w-full max-[601px]:[&_[data-ui=tabs]]:justify-between
                    max-[601px]:[&>[data-ui=search-box]]:w-full max-[601px]:[&_[data-ui=select]]:flex-1
                    max-[601px]:[&_[data-ui=select]]:min-w-0"
            >
                <div data-ui="tabs"
                     class="flex gap-1.25 p-1 bg-[#e8edf5] rounded-[9px]" role="group" aria-label="Status penilaian">
                    <button
                        v-for="tab in tabs"
                        :key="tab.key"
                        type="button"
                        class="text-xs py-2.25 px-3.5 bg-transparent rounded-md text-[#738099] min-h-9.25 [&.active]:bg-white
                            [&.active]:text-[#193b75] [&.active]:shadow-[0_2px_5px_#011b5408] [&.active]:font-[650] max-[601px]:py-2
                            max-[601px]:px-2.5 max-[601px]:flex-1"
                        :class="{ active: filter === tab.key }"
                        :aria-pressed="filter === tab.key"
                        @click="filter = tab.key"
                    >{{ tab.label }}<span class="ml-1.25 text-[10px] opacity-65">{{ tab.count }}</span></button>
                </div>
                <div
                    data-ui="search-box"
                    class="flex items-center gap-2.25 border border-[#dce3ee] rounded-lg bg-white py-0 px-3 min-w-55 text-[#5d6f87]
                        [&_input]:border-0 [&_input]:outline-none [&_input]:min-h-10.5 [&_input]:min-w-0 [&_input]:w-full
                        [&_input]:text-[13px] [&_input]:bg-transparent [&_svg]:h-4 [&_svg]:w-4"
                >
                    <Search aria-hidden="true" />
                    <label for="member-search" class="sr-only">Cari nama atau NIM</label>
                    <input id="member-search" v-model="search" type="search" maxlength="100" placeholder="Cari nama atau NIM…" />
                </div>
            </div>
            <div
                class="grid grid-cols-[minmax(0,1fr)_290px] gap-6.75 max-[1191px]:grid-cols-[minmax(0,1fr)_260px]
                    max-[1191px]:gap-5 max-[1001px]:grid-cols-[minmax(0,1fr)_260px] max-[801px]:grid-cols-1"
            >
                <section
                    class="bg-white border border-line rounded-xl overflow-hidden [&_[data-ui=member-row]]:py-5.25
                        [&_[data-ui=member-row]_[data-ui=avatar]]:w-11.25 [&_[data-ui=member-row]_[data-ui=avatar]]:h-11.25
                        [&_[data-ui=member-name]]:text-sm max-[601px]:[&_[data-ui=member-name]]:text-[13px]
                        max-[601px]:[&_[data-ui=member-row]]:py-4.75 max-[601px]:[&_[data-ui=member-row]]:px-3.75
                        max-[601px]:[&_[data-ui=member-row]_[data-ui=avatar]]:w-9.75
                        max-[601px]:[&_[data-ui=member-row]_[data-ui=avatar]]:h-9.75
                        max-[601px]:[&_[data-ui=member-row]_[data-ui=avatar]]:rounded-xl
                        max-[601px]:[&_[data-ui=member-row]_[data-ui=avatar]]:text-[11px]"
                    aria-label="Anggota sesuai kewenanganmu"
                >
                    <MemberRow v-for="target in filtered" :key="target.id_user" :target="target" />
                    <div
                        v-if="!filtered.length"
                        class="text-center py-13.75 px-5 text-[#70819b] [&_svg]:h-8.75 [&_svg]:w-8.75 [&_svg]:mb-3.5 [&_h3]:mb-2
                            [&_h3]:text-[#3e5475] [&_p]:text-sm"
                    >
                        <CircleCheck v-if="filter === 'pending' && evaluation.total && !evaluation.remaining && !search" aria-hidden="true" />
                        <Search v-else aria-hidden="true" />
                        <h2>{{ !daftarTarget.length ? 'Belum ada anggota yang dapat dinilai.' : filter === 'pending' && !evaluation.remaining && !search ? 'Semua penilaianmu sudah selesai.' : 'Belum ada anggota yang cocok.' }}</h2>
                        <p>{{ !daftarTarget.length ? 'Daftar mengikuti role dan penempatan akunmu. Hubungi Admin jika belum sesuai.' : 'Coba kata pencarian lain atau ubah filter status.' }}</p>
                    </div>
                </section>
                <EvaluationGuide />
            </div>
    </DashboardLayout>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Search, CircleCheck } from 'lucide-vue-next';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import PageHeading from '@/Components/PageHeading.vue';
import MemberRow from '@/Components/MemberRow.vue';
import EvaluationGuide from '@/Components/EvaluationGuide.vue';
const props = defineProps({ daftarTarget: { type: Array, default: () => [] }, evaluation: { type: Object, default: () => ({ total: 0, completed: 0, remaining: 0 }) }, filters: { type: Object, default: () => ({ search: '' }) } });
const page = usePage();
const showSuccess = ref(Boolean(page.props.flash?.evaluationSubmitted));
const submitted = computed(() => page.props.flash?.evaluationSubmitted);
const nextTarget = computed(() => props.daftarTarget.find(target => !target.sudah_dinilai));
const successDialog = ref(null);
let previousOverflow = '', scrollLocked = false;
const search = ref(props.filters.search || '');
const filter = ref(search.value ? 'all' : 'pending');
const tabs = computed(() => [{ key: 'pending', label: 'Belum dinilai', count: props.evaluation.remaining }, { key: 'done', label: 'Selesai', count: props.evaluation.completed }, { key: 'all', label: 'Semua', count: props.evaluation.total }]);
const filtered = computed(() => props.daftarTarget.filter(target => (filter.value === 'all' || (filter.value === 'done') === Boolean(target.sudah_dinilai)) && [target.nama, target.nim, target.role?.nama_role, target.jabatan?.bidang, target.jabatan?.divisi].join(' ').toLocaleLowerCase('id-ID').includes(search.value.toLocaleLowerCase('id-ID').trim())));
watch(() => props.filters.search, value => { search.value = value || ''; if (value) filter.value = 'all'; });
watch(() => page.props.flash?.evaluationSubmitted, value => { showSuccess.value = Boolean(value); });
function restoreScroll() {
    if (!scrollLocked) return;
    document.body.style.overflow = previousOverflow;
    scrollLocked = false;
}
function closeSuccess() { showSuccess.value = false; }
function onSuccessKeydown(event) {
    if (event.key !== 'Tab') return;
    const controls = [...successDialog.value.querySelectorAll('button:not([disabled]), a[href]')]
        .filter(element => element.getClientRects().length);
    if (event.shiftKey && document.activeElement === controls[0]) {
        event.preventDefault();
        controls.at(-1)?.focus();
    } else if (!event.shiftKey && document.activeElement === controls.at(-1)) {
        event.preventDefault();
        controls[0]?.focus();
    }
}
function onSuccessBackdrop(event) {
    if (event.target !== successDialog.value) return;
    const rect = successDialog.value.getBoundingClientRect();
    if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) closeSuccess();
}
watch(showSuccess, async show => {
    await nextTick();
    if (show && showSuccess.value && successDialog.value && !successDialog.value.open) {
        previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        scrollLocked = true;
        successDialog.value.showModal();
        successDialog.value.querySelector('[data-success-primary]')?.focus({ preventScroll: true });
    } else if (!show) {
        successDialog.value?.close();
        restoreScroll();
        document.getElementById('main-content')?.focus({ preventScroll: true });
    }
}, { immediate: true, flush: 'post' });
onBeforeUnmount(() => { successDialog.value?.close(); restoreScroll(); });
</script>
