<template>
    <DashboardLayout title="Hasil penilaian">
        <PageHeading title="Hasil penilaian" description="Lihat rekap penilaian anggota dan unduh hasilnya.">
            <button
                data-ui="btn"
                class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                    rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                    [&_svg]:w-4 bg-brand text-white hover:bg-[#173c7d] max-[601px]:py-3 max-[601px]:px-3.5
                    max-[601px]:text-[11px] min-[601px]:text-[13px]"
                type="button"
                :disabled="!filtered.length || exporting"
                :aria-busy="exporting"
                @click="exportResults"
            ><Download aria-hidden="true" />{{ exporting ? 'Menyiapkan Excel…' : 'Ekspor Excel' }}</button>
        </PageHeading>
        <div
            class="flex gap-8.5 items-center py-5.25 px-6.25 bg-white border border-line rounded-xl mb-6 [&>div]:flex
                [&>div]:gap-2.75 [&>div]:items-baseline [&_strong]:font-display [&_strong]:text-[#163967]
                [&_strong]:text-2xl [&_strong]:tracking-[-.6px] [&_span]:text-[13px] [&_span]:text-[#5d6f87]
                [&_[data-ui=pill]]:ml-auto [&_[data-ui=pill]]:text-[11px] max-[801px]:gap-6
                max-[801px]:[&_[data-ui=pill]]:hidden max-[601px]:p-4.5 max-[601px]:gap-4 max-[601px]:justify-between
                max-[601px]:[&>div]:block max-[601px]:[&_strong]:block max-[601px]:[&_strong]:text-[21px]
                max-[601px]:[&_span]:text-[11px] max-[601px]:[&_[data-ui=pill]]:hidden"
        >
            <div>
                <strong>{{ data.length }}</strong>
                <span>anggota pada rekap</span>
            </div>
            <div>
                <strong>{{ kriterias.length }}</strong>
                <span>kriteria penilaian</span>
            </div>
            <div>
                <strong>1–5</strong>
                <span>skala nilai</span>
            </div>
            <span
                data-ui="pill"
                class="inline-flex items-center gap-1.25 rounded-[5px] py-1 px-2 bg-[#edf2f9] text-[#4b658a] text-[11px]
                    leading-[1.25] whitespace-nowrap [&_.mini-dot]:w-1 [&_.mini-dot]:h-1 [&_.mini-dot]:rounded-full
                    [&_.mini-dot]:bg-current"
            >Hanya Admin</span>
        </div>
        <div
            class="flex items-center justify-between gap-4.5 mb-5 flex-wrap max-[601px]:gap-3.25 max-[601px]:items-stretch
                max-[601px]:[&_[data-ui=tabs]]:w-full max-[601px]:[&_[data-ui=tabs]]:justify-between
                max-[601px]:[&>[data-ui=search-box]]:w-full max-[601px]:[&_[data-ui=select]]:flex-1
                max-[601px]:[&_[data-ui=select]]:min-w-0"
        >
            <label
                data-ui="search-box"
                class="flex items-center gap-2.25 border border-[#dce3ee] rounded-lg bg-white py-0 px-3 min-w-55 text-[#5d6f87]
                    [&_input]:border-0 [&_input]:outline-none [&_input]:min-h-10.5 [&_input]:min-w-0 [&_input]:w-full
                    [&_input]:text-[13px] [&_input]:bg-transparent [&_svg]:h-4 [&_svg]:w-4"
            >
                <Search aria-hidden="true" />
                <input
                    v-model="search"
                    type="search"
                    aria-label="Cari hasil berdasarkan nama atau NIM"
                    placeholder="Cari nama atau NIM…"
                 />
            </label>
            <div class="flex gap-2.5 flex-wrap max-[601px]:w-full max-[601px]:[&_[data-ui=select]]:flex-1
                     max-[601px]:[&_[data-ui=select]]:w-0">
                <div data-ui="select" class="relative min-w-0">
                    <select
                        v-model="role"
                        class="w-full min-w-0 min-h-10.5 appearance-none py-2 pl-3.25 pr-10 border border-[#dce3ee] rounded-lg bg-white text-[#52657f] text-[13px]"
                        aria-label="Filter role"
                    >
                        <option value="">Semua role</option>
                        <option v-for="item in roles" :key="item">{{ item }}</option>
                    </select>
                    <ChevronDown aria-hidden="true" class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 size-4 text-muted" />
                </div>
                <div data-ui="select" class="relative min-w-0">
                    <select
                        v-model="sort"
                        class="w-full min-w-0 min-h-10.5 appearance-none py-2 pl-3.25 pr-10 border border-[#dce3ee] rounded-lg bg-white text-[#52657f] text-[13px]"
                        aria-label="Urutkan hasil"
                    >
                        <option value="name">Nama A–Z</option>
                        <option value="highest">Nilai tertinggi</option>
                        <option value="lowest">Nilai terendah</option>
                        <option value="latest">Terbaru dinilai</option>
                    </select>
                    <ChevronDown aria-hidden="true" class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 size-4 text-muted" />
                </div>
            </div>
        </div>
        <ResultTable
            :rows="filtered"
            :criteria="kriterias"
            :empty-text="data.length ? 'Tidak ada hasil yang cocok. Coba nama, NIM, atau role lainnya.' : 'Belum ada penilaian yang dikirim.'"
         />
        <p class="text-[13px] text-muted my-4.5 mx-0 leading-[1.7]">Setiap skor adalah rata-rata kriteria dari penilai yang telah mengirim. Rata-rata keseluruhan dihitung dari rata-rata kriteria yang tersedia, tanpa pembobotan. Tanda — berarti belum ada nilai. Ekspor mengikuti pencarian, filter, dan urutan yang ditampilkan.</p>
    </DashboardLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Download, Search, ChevronDown } from 'lucide-vue-next';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import PageHeading from '@/Components/PageHeading.vue';
import ResultTable from '@/Components/ResultTable.vue';
import { downloadExcel } from '@/lib/workspace';
import { toast } from '@/lib/toasts';
const props = defineProps({ data: { type: Array, default: () => [] }, kriterias: { type: Array, default: () => [] } });
const search = ref(''), role = ref(''), sort = ref('name');
const exporting = ref(false);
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
async function exportResults() {
 if (exporting.value || !filtered.value.length) return;
 exporting.value = true;
 try {
  await downloadExcel([
   ['Nama', 'NIM', 'Role', 'Bidang', 'Divisi', ...props.kriterias.map(item => item.nama_kriteria), 'Rata-rata keseluruhan', 'Jumlah penilai', 'Terakhir dinilai'],
   ...filtered.value.map(row => [row.nama, row.nim, row.role, row.bidang, row.divisi, ...props.kriterias.map(item => typeof row.nilai[item.id_kriteria] === 'number' ? row.nilai[item.id_kriteria] : ''), typeof row.rata_rata_semua_kriteria === 'number' ? row.rata_rata_semua_kriteria : '', row.jumlah_penilai, row.tanggal === '-' ? '' : row.tanggal]),
  ], 'hasil-penilaian.xlsx');
 } catch {
  toast.error('File Excel belum dapat dibuat. Silakan coba lagi.');
 } finally {
  exporting.value = false;
 }
}
</script>
