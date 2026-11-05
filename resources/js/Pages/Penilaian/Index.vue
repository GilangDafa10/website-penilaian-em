<template>
    <DashboardLayout title="Penilaian anggota">
        <section
            v-if="showSuccess && page.props.flash?.evaluationSubmitted"
            class="max-w-172.5 text-center py-17.5 px-12.5 bg-white border border-line rounded-[18px] my-8.75 mx-auto
                [&_h1]:text-[28px] [&_h1]:mb-4 [&_p]:text-[#73829a] [&_p]:text-[15px]
                [&_[data-ui=welcome-actions]]:justify-center [&_[data-ui=welcome-actions]]:mt-7 max-[601px]:py-10.5
                max-[601px]:px-6 max-[601px]:my-3 max-[601px]:mx-auto max-[601px]:[&_h1]:text-[25px]
                max-[601px]:[&_p]:text-sm max-[601px]:[&_[data-ui=welcome-actions]]:flex-col"
        >
            <div
                class="w-18.75 h-18.75 rounded-full bg-[#e7f5ee] text-[#27805b] grid place-items-center mt-0 mr-auto mb-7 ml-auto
                    [&_svg]:h-8.5 [&_svg]:w-8.5"
            >
                <Check aria-hidden="true" />
            </div>
            <h1>Terima kasih.<br />Masukanmu berarti.</h1>
            <p>Penilaian untuk <strong>{{ page.props.flash.evaluationSubmitted.nama }}</strong> berhasil disimpan. Terima kasih sudah membantu rekanmu bertumbuh.</p>
            <div
                data-ui="welcome-actions"
                class="flex items-center gap-3.75 max-[1191px]:gap-2.5 max-[801px]:[&>[data-ui=text-action]]:hidden
                    max-[601px]:[&_[data-ui=btn]]:text-[11px]"
            >
                <button
                    type="button"
                    data-ui="btn"
                    class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                        rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                        [&_svg]:w-4 bg-brand text-white hover:bg-[#173c7d] max-[601px]:py-3 max-[601px]:px-3.5
                        max-[601px]:text-[11px] min-[601px]:text-[13px]"
                    @click="showSuccess = false"
                >Lihat anggota lainnya<ArrowRight aria-hidden="true" /></button>
                <Link
                    href="/dashboard"
                    data-ui="btn"
                    class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                        rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                        [&_svg]:w-4 border border-[#dce3ee] bg-white text-[#3d4c65] max-[601px]:py-3 max-[601px]:px-3.5
                        max-[601px]:text-[11px] min-[601px]:text-[13px]"
                >Kembali ke dashboard</Link>
            </div>
        </section>
        <template v-else>
            <PageHeading title="Penilaian anggota" description="Kenali rekanmu. Berikan masukan yang membangun." />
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
        </template>
    </DashboardLayout>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, Check, Search, CircleCheck } from 'lucide-vue-next';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import PageHeading from '@/Components/PageHeading.vue';
import MemberRow from '@/Components/MemberRow.vue';
import EvaluationGuide from '@/Components/EvaluationGuide.vue';
const props = defineProps({ daftarTarget: { type: Array, default: () => [] }, evaluation: { type: Object, default: () => ({ total: 0, completed: 0, remaining: 0 }) }, filters: { type: Object, default: () => ({ search: '' }) } });
const page = usePage();
const showSuccess = ref(Boolean(page.props.flash?.evaluationSubmitted));
const search = ref(props.filters.search || '');
const filter = ref(search.value ? 'all' : 'pending');
const tabs = computed(() => [{ key: 'pending', label: 'Belum dinilai', count: props.evaluation.remaining }, { key: 'done', label: 'Selesai', count: props.evaluation.completed }, { key: 'all', label: 'Semua', count: props.evaluation.total }]);
const filtered = computed(() => props.daftarTarget.filter(target => (filter.value === 'all' || (filter.value === 'done') === Boolean(target.sudah_dinilai)) && [target.nama, target.nim, target.role?.nama_role, target.jabatan?.bidang, target.jabatan?.divisi].join(' ').toLocaleLowerCase('id-ID').includes(search.value.toLocaleLowerCase('id-ID').trim())));
watch(() => props.filters.search, value => { search.value = value || ''; if (value) filter.value = 'all'; });
watch(() => page.props.flash?.evaluationSubmitted, value => { showSuccess.value = Boolean(value); });
</script>
