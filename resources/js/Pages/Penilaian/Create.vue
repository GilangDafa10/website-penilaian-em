<template>
    <DashboardLayout title="Form penilaian">
        <div class="mx-auto max-w-4xl rounded-lg bg-white p-4 shadow sm:p-6">
            <h1 class="text-2xl font-semibold text-gray-900">Form penilaian</h1>
            <p class="mt-2 break-words text-gray-700">Menilai <strong>{{ target.nama }}</strong> · {{ target.role?.nama_role || 'Role belum ditetapkan' }}</p>
            <dl class="mt-5 grid grid-cols-1 gap-3 rounded-md bg-gray-50 p-4 text-sm sm:grid-cols-3">
                <div><dt class="text-gray-600">NIM</dt><dd class="mt-1 font-medium">{{ target.nim }}</dd></div>
                <div><dt class="text-gray-600">Bidang</dt><dd class="mt-1 font-medium">{{ target.jabatan?.bidang || 'Belum ditetapkan' }}</dd></div>
                <div><dt class="text-gray-600">Divisi</dt><dd class="mt-1 font-medium">{{ target.jabatan?.divisi || 'Belum ditetapkan' }}</dd></div>
            </dl>
            <p id="evaluation-guidance" class="my-5 text-sm leading-6 text-gray-700">Nilai seluruh kriteria pada skala 1 (sangat buruk) hingga 5 (sangat baik). Nilai awal adalah 3 (cukup); periksa setiap jawaban sebelum menyimpan. Penilaian hanya dapat dikirim sekali untuk setiap anggota. Hasil hanya dapat dilihat Admin.</p>
            <ErrorSummary :errors="form.errors" />
            <form @submit.prevent="submit" aria-describedby="evaluation-guidance" :aria-busy="form.processing" class="space-y-6">
                <div v-for="criterion in kriteria" :key="criterion.id_kriteria" class="border-b border-gray-200 pb-5">
                    <label :for="'score-' + criterion.id_kriteria" class="field-label">{{ criterion.nama_kriteria }}</label>
                    <input :id="'score-' + criterion.id_kriteria" v-model.number="form.nilai[criterion.id_kriteria]" type="range" min="1" max="5" step="1" class="min-h-11 w-full cursor-pointer accent-indigo-700" :aria-valuetext="form.nilai[criterion.id_kriteria] + ' — ' + descriptions[form.nilai[criterion.id_kriteria] - 1]" :aria-invalid="Boolean(form.errors['nilai.' + criterion.id_kriteria])" :aria-describedby="'score-value-' + criterion.id_kriteria + (form.errors['nilai.' + criterion.id_kriteria] ? ' score-error-' + criterion.id_kriteria : '')" />
                    <div class="flex justify-between text-xs text-gray-600 sm:text-sm" aria-hidden="true"><span>1 · Sangat buruk</span><span>3 · Cukup</span><span>5 · Sangat baik</span></div>
                    <output :id="'score-value-' + criterion.id_kriteria" :for="'score-' + criterion.id_kriteria" class="mt-3 block text-right font-semibold text-indigo-800">{{ form.nilai[criterion.id_kriteria] }} — {{ descriptions[form.nilai[criterion.id_kriteria] - 1] }}</output>
                    <p v-if="form.errors['nilai.' + criterion.id_kriteria]" :id="'score-error-' + criterion.id_kriteria" class="field-error">{{ form.errors['nilai.' + criterion.id_kriteria] }}</p>
                </div>
                <p v-if="!kriteria.length" role="status" class="rounded-md bg-amber-50 p-4 text-amber-900">Kriteria belum tersedia. Hubungi Admin sebelum melakukan penilaian.</p>
                <div class="flex flex-col-reverse justify-between gap-3 pt-2 sm:flex-row">
                    <Link href="/penilaian" class="action-button border border-gray-300 text-gray-700 hover:bg-gray-100">Kembali ke daftar</Link>
                    <button type="submit" class="action-button bg-indigo-700 text-white hover:bg-indigo-800" :disabled="form.processing || !kriteria.length">{{ form.processing ? 'Menyimpan…' : 'Simpan penilaian' }}</button>
                </div>
            </form>
        </div>
    </DashboardLayout>
</template>
<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import ErrorSummary from '@/Components/ErrorSummary.vue';
const props = defineProps({ target: Object, kriteria: { type: Array, default: () => [] } });
const descriptions = ['Sangat buruk', 'Buruk', 'Cukup', 'Baik', 'Sangat baik'];
const form = useForm({ nim_dinilai: props.target.nim, nilai: Object.fromEntries(props.kriteria.map(criterion => [criterion.id_kriteria, 3])) });
function submit() {
    if (form.processing || !props.kriteria.length) return;
    form.post('/penilaian', { preserveScroll: true });
}
</script>
