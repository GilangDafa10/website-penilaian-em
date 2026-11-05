<template>
    <article
        data-ui="member-row"
        class="flex items-center gap-3.25 py-4.5 px-5.25 border-b border-b-[#edf0f6] transition-[background_.15s]
            last:border-0 hover:bg-[#fbfcff] max-[601px]:py-4.25 max-[601px]:px-4 max-[601px]:gap-2.75"
    >
        <MemberAvatar :name="target.nama" :seed="target.id_user" />
        <div class="min-w-0 wrap-anywhere">
            <h3
                data-ui="member-name"
                class="font-display text-[13px] font-[650] tracking-[-.2px] wrap-anywhere max-[601px]:text-xs min-[601px]:text-sm"
            >{{ target.nama }}</h3>
            <p class="text-xs text-[#5d6f87] mt-1.25 flex gap-1.75 flex-wrap max-[601px]:text-[11px] min-[601px]:text-[13px]">{{ target.jabatan?.divisi || target.jabatan?.bidang || 'Penempatan belum ditetapkan' }}<span aria-hidden="true">·</span>{{ target.nim }}</p>
        </div>
        <span class="ml-auto text-xs text-[#63718a] max-[601px]:hidden min-[601px]:text-[13px]">{{ target.role?.nama_role || 'Role belum ditetapkan' }}</span>
        <span
            v-if="target.sudah_dinilai"
            class="text-success text-[11px] flex items-center gap-1 ml-auto [&_svg]:w-3.75 [&_svg]:h-3.75
                max-[601px]:[&_span]:hidden"
        >
            <CircleCheck aria-hidden="true" />
            <span>Sudah dinilai</span>
        </span>
        <Link
            v-else
            :href="'/penilaian/create/' + encodeURIComponent(target.nim)"
            class="h-8 w-8 grid place-items-center border border-[#e0e6ef] rounded-lg bg-white text-[#3d5f92] ml-1.75
                hover:bg-[#eaf0fa] hover:border-[#b4c6e0] [&_svg]:w-3.75 [&_svg]:h-3.75 max-[601px]:ml-auto
                max-[601px]:h-8.5 max-[601px]:w-8.5"
            :aria-label="'Nilai ' + target.nama"
        >
            <ArrowRight aria-hidden="true" />
        </Link>
    </article>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight, CircleCheck } from 'lucide-vue-next';
import MemberAvatar from '@/Components/MemberAvatar.vue';
defineProps({ target: Object });
</script>
