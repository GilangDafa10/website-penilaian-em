<template>
    <DashboardLayout title="Hasil penilaian">
        <div class="rounded-lg bg-white p-4 shadow sm:p-6">
            <h1 class="text-2xl font-semibold text-gray-900">Hasil penilaian</h1>
            <p id="results-explanation" class="mt-2 mb-5 max-w-3xl text-sm leading-6 text-gray-700">Setiap kolom menampilkan rata-rata skor kriteria dari penilai yang sudah mengirim. Rata-rata keseluruhan dihitung dari rata-rata kriteria yang tersedia, tanpa pembobotan. Tanda — berarti belum ada nilai.</p>
            <div class="overflow-x-auto rounded-md border border-gray-200" role="region" aria-label="Tabel hasil penilaian, geser untuk melihat semua kriteria" tabindex="0">
                <table class="min-w-full text-sm" aria-describedby="results-explanation">
                    <caption class="sr-only">Rekap rata-rata penilaian anggota, khusus Admin</caption>
                    <thead class="bg-blue-100 text-gray-900"><tr>
                        <th scope="col" class="min-w-44 border-b border-gray-200 p-3 text-left">Nama</th>
                        <th scope="col" class="min-w-32 border-b border-gray-200 p-3 text-left">Penilaian terakhir</th>
                        <th v-for="criterion in kriterias" :key="criterion.id_kriteria" scope="col" class="min-w-28 border-b border-gray-200 p-3 text-center">{{ criterion.nama_kriteria }}</th>
                        <th scope="col" class="min-w-32 border-b border-gray-200 p-3 text-center">Rata-rata keseluruhan</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="(row, index) in data" :key="row.id_user ?? index" class="hover:bg-gray-50">
                            <th scope="row" class="p-3 text-left font-medium text-gray-900">{{ row.nama }}</th>
                            <td class="p-3">{{ dateLabel(row.tanggal) }}</td>
                            <td v-for="criterion in kriterias" :key="criterion.id_kriteria" class="p-3 text-center">{{ scoreLabel(row.nilai?.[criterion.id_kriteria]) }}</td>
                            <td class="p-3 text-center font-semibold">{{ scoreLabel(row.rata_rata_semua_kriteria) }}</td>
                        </tr>
                        <tr v-if="!data.length"><td :colspan="kriterias.length + 3" class="p-6 text-center text-gray-600">Belum ada penilaian yang dikirim.</td></tr>
                    </tbody>
                </table>
            </div>
            <Link href="/dashboard" class="action-button mt-6 border border-gray-300 text-gray-700 hover:bg-gray-100">Kembali ke dashboard</Link>
        </div>
    </DashboardLayout>
</template>
<script setup>
import { Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
defineProps({ data: { type: Array, default: () => [] }, kriterias: { type: Array, default: () => [] } });
const scoreLabel = value => typeof value === 'number' ? new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(value) : '—';
function dateLabel(value) {
    if (!value || value === '-') return '—';
    const date = new Date(String(value).slice(0, 10) + 'T00:00:00');
    return Number.isNaN(date.getTime()) ? '—' : new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }).format(date);
}
</script>
