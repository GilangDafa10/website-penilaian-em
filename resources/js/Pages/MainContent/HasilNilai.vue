<template>
<DashboardLayout title="Hasil penilaian">
<PageHeading title="Hasil penilaian" description="Masukan tim, sebagai bekal untuk tumbuh bersama."><button class="btn primary" type="button" :disabled="!filtered.length" @click="exportResults"><Download aria-hidden="true" />Ekspor CSV</button></PageHeading>
<div class="data-summary"><div><strong>{{ data.length }}</strong><span>anggota pada rekap</span></div><div><strong>{{ kriterias.length }}</strong><span>kriteria penilaian</span></div><div><strong>1–5</strong><span>skala nilai</span></div><span class="pill">Hanya Admin</span></div>
<div class="toolbar"><label class="search-box"><Search aria-hidden="true" /><input v-model="search" type="search" aria-label="Cari hasil berdasarkan nama atau NIM" placeholder="Cari nama atau NIM…" /></label><div class="table-toolbar-right"><select v-model="role" class="select" aria-label="Filter role"><option value="">Semua role</option><option v-for="item in roles" :key="item">{{ item }}</option></select><select v-model="sort" class="select" aria-label="Urutkan hasil"><option value="name">Nama A–Z</option><option value="highest">Nilai tertinggi</option><option value="lowest">Nilai terendah</option><option value="latest">Terbaru dinilai</option></select></div></div>
<ResultTable :rows="filtered" :criteria="kriterias" :empty-text="data.length ? 'Tidak ada hasil yang cocok. Coba nama, NIM, atau role lainnya.' : 'Belum ada penilaian yang dikirim.'" />
<p class="submit-note">Setiap skor adalah rata-rata kriteria dari penilai yang telah mengirim. Rata-rata keseluruhan dihitung dari rata-rata kriteria yang tersedia, tanpa pembobotan. Tanda — berarti belum ada nilai. Ekspor mengikuti pencarian, filter, dan urutan yang ditampilkan.</p>
</DashboardLayout>
</template>
<script setup>
import { computed, ref } from 'vue';
import { Download, Search } from 'lucide-vue-next';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import PageHeading from '@/Components/PageHeading.vue';
import ResultTable from '@/Components/ResultTable.vue';
import { downloadCsv } from '@/lib/workspace';
const props = defineProps({ data: { type: Array, default: () => [] }, kriterias: { type: Array, default: () => [] } });
const search = ref(''), role = ref(''), sort = ref('name');
const roles = computed(() => [...new Set(props.data.map(row => row.role).filter(Boolean))].sort());
const filtered = computed(() => {
 const query = search.value.trim().toLocaleLowerCase('id-ID');
 return props.data.filter(row => (!role.value || row.role === role.value) && (!query || [row.nama, row.nim].some(value => String(value || '').toLocaleLowerCase('id-ID').includes(query)))).sort((a, b) => {
  if (sort.value === 'latest') return String(b.tanggal).localeCompare(String(a.tanggal)) || a.nama.localeCompare(b.nama, 'id');
  if (sort.value === 'highest' || sort.value === 'lowest') {
   const left = typeof a.rata_rata_semua_kriteria === 'number' ? a.rata_rata_semua_kriteria : null;
   const right = typeof b.rata_rata_semua_kriteria === 'number' ? b.rata_rata_semua_kriteria : null;
   if (left === null) return right === null ? 0 : 1;
   if (right === null) return -1;
   return (sort.value === 'highest' ? right - left : left - right) || a.nama.localeCompare(b.nama, 'id');
  }
  return a.nama.localeCompare(b.nama, 'id');
 });
});
function exportResults() {
 downloadCsv([
  ['Nama', 'NIM', 'Role', 'Bidang', 'Divisi', ...props.kriterias.map(item => item.nama_kriteria), 'Rata-rata keseluruhan', 'Jumlah penilai', 'Terakhir dinilai'],
  ...filtered.value.map(row => [row.nama, row.nim, row.role, row.bidang, row.divisi, ...props.kriterias.map(item => typeof row.nilai[item.id_kriteria] === 'number' ? row.nilai[item.id_kriteria] : ''), typeof row.rata_rata_semua_kriteria === 'number' ? row.rata_rata_semua_kriteria : '', row.jumlah_penilai, row.tanggal === '-' ? '' : row.tanggal]),
 ], 'hasil-penilaian.csv');
}
</script>
