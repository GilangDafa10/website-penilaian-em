<template>
    <div class="bg-white border border-line rounded-xl overflow-hidden">
        <div
            class="overflow-auto [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden"
            tabindex="0"
            role="region"
            aria-label="Rekap nilai anggota, geser untuk kolom lainnya"
        >
            <table
                class="border-collapse w-full text-[13px] whitespace-nowrap [&_th]:bg-[#f6f8fc] [&_th]:text-left
                    [&_th]:text-[11px] [&_th]:font-semibold [&_th]:text-[#5d6f87] [&_th]:py-3.75 [&_th]:px-4.5 [&_th]:border-b
                    [&_th]:border-b-line [&_th]:align-middle [&_td]:py-4.25 [&_td]:px-4.5 [&_td]:border-b
                    [&_td]:border-b-[#edf1f6] [&_td]:align-middle [&_tr:last-child_td]:border-b-0
                    [&_tbody_tr:hover]:bg-[#fbfcff] max-[601px]:[&_th]:p-3.5 max-[601px]:[&_td]:py-4 max-[601px]:[&_td]:px-3.5
                    [&_tbody_th]:bg-transparent [&_tbody_th]:border-b [&_tbody_th]:border-b-[#edf1f6]
                    [&_tbody_tr:last-child_th]:border-b-0 max-[601px]:[&_tbody_th]:py-4 max-[601px]:[&_tbody_th]:px-3.5"
            >
                <caption class="sr-only">Rata-rata penilaian anggota, khusus Admin. Skala 1 sampai 5, tanpa pembobotan.</caption>
                <thead>
                    <tr>
                        <th scope="col">Anggota</th>
                        <th v-if="!compact" scope="col">Role</th>
                        <th v-for="criterion in displayedCriteria" :key="criterion.id_kriteria" scope="col">{{ criterion.nama_kriteria }}</th>
                        <th scope="col">Rata-rata</th>
                        <th scope="col">Penilai</th>
                        <th v-if="!compact" scope="col">Terakhir dinilai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in rows" :key="row.id_user">
                        <th scope="row" class="font-normal">
                            <div
                                class="flex items-center gap-2.75 min-w-40 [&_strong]:font-display [&_strong]:text-xs [&_strong]:font-[650]
                                    [&_strong]:block [&_strong]:text-[#2b3c57] [&_strong]:wrap-anywhere [&_strong]:whitespace-normal
                                    [&_>_div_>_span]:text-[11px] [&_>_div_>_span]:text-[#5d6f87] [&_>_div_>_span]:block [&_>_div_>_span]:mt-1
                                    [&_>_div_>_span]:wrap-anywhere [&_>_div_>_span]:whitespace-normal"
                            >
                                <MemberAvatar :name="row.nama" :seed="row.id_user" small />
                                <div>
                                    <strong>{{ row.nama }}</strong>
                                    <span>{{ row.divisi || row.bidang || row.nim }}</span>
                                </div>
                            </div>
                        </th>
                        <td v-if="!compact">
                            <span
                                data-ui="pill"
                                class="inline-flex items-center gap-1.25 rounded-[5px] py-1 px-2 bg-[#edf2f9] text-[#4b658a] text-[11px]
                                    leading-[1.25] whitespace-nowrap [&_.mini-dot]:w-1 [&_.mini-dot]:h-1 [&_.mini-dot]:rounded-full
                                    [&_.mini-dot]:bg-current"
                            >{{ row.role || 'Belum ditetapkan' }}</span>
                        </td>
                        <td v-for="criterion in displayedCriteria" :key="criterion.id_kriteria">
                            <span
                                class="inline-flex items-center justify-center min-w-9.5 py-1.75 px-2 rounded-md bg-[#eef3fa] text-[#335c90]
                                    text-xs font-semibold tabular-nums [&.high]:bg-[#e7f3ef] [&.high]:text-[#34765c] [&.missing]:bg-[#f1f3f6]
                                    [&.missing]:text-[#6b7789]"
                                :class="{ high: typeof row.nilai[criterion.id_kriteria] === 'number' && row.nilai[criterion.id_kriteria] >= 4.2, missing: typeof row.nilai[criterion.id_kriteria] !== 'number' }"
                            >{{ scoreLabel(row.nilai[criterion.id_kriteria]) }}</span>
                        </td>
                        <td>
                            <strong class="text-brand">{{ scoreLabel(row.rata_rata_semua_kriteria) }}</strong>
                        </td>
                        <td class="text-muted">{{ row.jumlah_penilai }} orang</td>
                        <td v-if="!compact" class="text-muted">{{ dateLabel(row.tanggal) }}</td>
                    </tr>
                    <tr v-if="!rows.length">
                        <td
                            :colspan="displayedCriteria.length + (compact ? 3 : 5)"
                            class="text-center py-13.75 px-5 text-[#70819b] [&_svg]:h-8.75 [&_svg]:w-8.75 [&_svg]:mb-3.5 [&_h3]:mb-2
                                [&_h3]:text-[#3e5475] [&_p]:text-sm"
                        >{{ emptyText }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div
            class="py-3.75 px-5 flex justify-between items-center text-[#5d6f87] text-xs bg-[#fcfdff]
                [&_[data-ui=btn]]:min-h-8.5 [&_[data-ui=btn]]:py-1.75 [&_[data-ui=btn]]:px-2.5
                [&_[data-ui=btn]]:text-[10px] max-[601px]:text-[11px] max-[601px]:p-3.5 max-[601px]:gap-2.5
                max-[601px]:flex-wrap"
        >
            <span>{{ rows.length }} anggota ditampilkan</span>
            <span>Skala nilai 1–5</span>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import MemberAvatar from '@/Components/MemberAvatar.vue';
import { scoreLabel, dateLabel } from '@/lib/workspace';
const props = defineProps({ rows: { type: Array, default: () => [] }, criteria: { type: Array, default: () => [] }, compact: Boolean, emptyText: { type: String, default: 'Belum ada penilaian yang dikirim.' } });
const displayedCriteria = computed(() => props.compact ? props.criteria.slice(0, 3) : props.criteria);
</script>
