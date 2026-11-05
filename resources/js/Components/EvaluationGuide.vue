<template>
    <div class="side-help"><section class="guide"><div class="guide-title"><span><ClipboardList aria-hidden="true" /></span><h2>Masukan yang berarti</h2></div><div v-for="(step, index) in steps" :key="step.title" class="guide-step"><span class="step-num" aria-hidden="true">{{ index + 1 }}</span><div><strong>{{ step.title }}</strong><p>{{ step.text }}</p></div></div></section><div class="privacy-note"><ShieldCheck aria-hidden="true" /><div><strong>Ruang evaluasi yang terjaga</strong><p>Hasil penilaian hanya dapat diakses Admin. Berikan masukan berdasarkan pengalaman bekerja bersama.</p></div></div></div>
</template>
<script setup>
import { ClipboardList, ShieldCheck } from 'lucide-vue-next';
const steps = [
    { title: 'Pilih rekanmu', text: 'Kenali nama dan penempatan anggota yang akan kamu nilai.' },
    { title: 'Nilai dengan jujur', text: 'Berikan skor berdasarkan pengalaman bekerja bersama.' },
    { title: 'Periksa, lalu kirim', text: 'Setiap penilaian hanya bisa dikirim satu kali.' },
];
</script>
