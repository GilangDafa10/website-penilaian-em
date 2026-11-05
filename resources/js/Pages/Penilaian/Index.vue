<template>
    <DashboardLayout title="Penilaian anggota">
        <section v-if="showSuccess && page.props.flash?.evaluationSubmitted" class="success-view"><div class="success-seal"><Check aria-hidden="true" /></div><h1>Terima kasih.<br />Masukanmu berarti.</h1><p>Penilaian untuk <strong>{{ page.props.flash.evaluationSubmitted.nama }}</strong> berhasil disimpan. Terima kasih sudah membantu rekanmu bertumbuh.</p><div class="welcome-actions"><button type="button" class="btn primary" @click="showSuccess = false">Lihat anggota lainnya<ArrowRight aria-hidden="true" /></button><Link href="/dashboard" class="btn secondary">Kembali ke dashboard</Link></div></section>
        <template v-else>
            <PageHeading title="Penilaian anggota" description="Kenali rekanmu. Berikan masukan yang membangun." />
            <div class="toolbar"><div class="tabs" role="group" aria-label="Status penilaian"><button v-for="tab in tabs" :key="tab.key" type="button" class="tab" :class="{ active: filter === tab.key }" :aria-pressed="filter === tab.key" @click="filter = tab.key">{{ tab.label }}<span class="tab-count">{{ tab.count }}</span></button></div><div class="search-box"><Search aria-hidden="true" /><label for="member-search" class="sr-only">Cari nama atau NIM</label><input id="member-search" v-model="search" type="search" maxlength="100" placeholder="Cari nama atau NIM…" /></div></div>
            <div class="workspace-grid"><section class="panel directory-panel" aria-label="Anggota sesuai kewenanganmu"><MemberRow v-for="target in filtered" :key="target.id_user" :target="target" /><div v-if="!filtered.length" class="empty-state"><CircleCheck v-if="filter === 'pending' && evaluation.total && !evaluation.remaining && !search" aria-hidden="true" /><Search v-else aria-hidden="true" /><h2>{{ !daftarTarget.length ? 'Belum ada anggota yang dapat dinilai.' : filter === 'pending' && !evaluation.remaining && !search ? 'Semua penilaianmu sudah selesai.' : 'Belum ada anggota yang cocok.' }}</h2><p>{{ !daftarTarget.length ? 'Daftar mengikuti role dan penempatan akunmu. Hubungi Admin jika belum sesuai.' : 'Coba kata pencarian lain atau ubah filter status.' }}</p></div></section><EvaluationGuide /></div>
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
