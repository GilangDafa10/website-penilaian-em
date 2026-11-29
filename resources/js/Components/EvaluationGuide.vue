<template>
    <div class="max-[801px]:hidden">
        <section data-ui="guide"
                 class="py-5.25 px-5.5 bg-white border border-line rounded-xl">
            <div
                class="flex items-center gap-2.25 mb-5.25 [&>span]:grid [&>span]:place-items-center [&>span]:rounded-[7px]
                    [&>span]:bg-[#eef3fb] [&>span]:text-[#45699a] [&>span]:h-7.25 [&>span]:w-7.25 [&_svg]:w-4 [&_svg]:h-4
                    [&_h3]:text-sm [&_h2]:text-sm"
            >
                <span>
                    <ClipboardList aria-hidden="true" />
                </span>
                <h2>Masukan yang berarti</h2>
            </div>
            <div
                v-for="(step, index) in steps"
                :key="step.title"
                class="flex gap-3 mb-5.5 relative [&:not(:last-child):after]:content-[''] [&:not(:last-child):after]:absolute
                    [&:not(:last-child):after]:left-2.75 [&:not(:last-child):after]:top-7.25 [&:not(:last-child):after]:w-px
                    [&:not(:last-child):after]:h-[calc(100%_-_12px)] [&:not(:last-child):after]:bg-[#e9edf4]
                    [&_strong]:text-[13px] [&_strong]:font-semibold [&_p]:text-xs [&_p]:leading-[1.65] [&_p]:text-[#5d6f87]
                    [&_p]:mt-0.75 min-[601px]:[&_strong]:text-sm min-[601px]:[&_p]:text-[13px]"
            >
                <span
                    class="h-5.75 w-5.75 rounded-full border border-[#e1e7f0] grid place-items-center text-[#5a7295] text-[11px]
                        shrink-0"
                    aria-hidden="true"
                >{{ index + 1 }}</span>
                <div>
                    <strong>{{ step.title }}</strong>
                    <p>{{ step.text }}</p>
                </div>
            </div>
        </section>
        <div
            data-ui="privacy-note"
            class="flex gap-2.5 py-4.75 px-1 [&_svg]:w-4.25 [&_svg]:h-4.25 [&_svg]:text-[#7187a6] [&_svg]:mt-0.75
                [&_strong]:text-xs [&_strong]:font-semibold [&_strong]:text-[#526987] [&_p]:text-xs [&_p]:text-[#5d6f87]
                [&_p]:mt-1 [&_p]:leading-[1.6]"
        >
            <ShieldCheck aria-hidden="true" />
            <div>
                <strong>Ruang evaluasi yang terjaga</strong>
                <p>Hasil penilaian hanya dapat diakses Admin. Berikan masukan berdasarkan pengalaman bekerja bersama.</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ClipboardList, ShieldCheck } from 'lucide-vue-next';
const steps = [
    { title: 'Pilih rekanmu', text: 'Kenali nama dan penempatan anggota yang akan kamu nilai.' },
    { title: 'Nilai dengan jujur', text: 'Berikan skor berdasarkan pengalaman bekerja bersama.' },
    { title: 'Periksa, lalu kirim', text: 'Setiap penilaian hanya bisa dikirim satu kali.' },
];
</script>
