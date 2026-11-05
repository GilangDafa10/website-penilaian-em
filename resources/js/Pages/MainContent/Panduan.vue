<template>
  <DashboardLayout title="Panduan">
    <PageHeading title="Ruang panduan" description="Sedikit arahan untuk masukan yang lebih bermakna." />
    <section class="panel profile-panel w-full min-w-0 max-w-none!">
      <div class="profile-header">
        <BookOpen class="help-emblem" aria-hidden="true" />
        <div>
          <h2>Mulai dari pengalaman bersama.</h2>
          <p class="muted small">Penilaian rekan kerja di E-Mailkomp</p>
        </div>
      </div>
      <div class="grid gap-x-8 md:grid-cols-2 lg:grid-cols-3">
        <section v-for="item in sections" :key="item.title" class="help-section min-w-0">
          <h2>{{ item.title }}</h2>
          <p>{{ item.body }}</p>
        </section>
      </div>
      <div class="form-actions">
        <Link :href="isAdmin ? '/hasilnilai' : '/penilaian'" class="btn primary">
          {{ isAdmin ? 'Buka hasil penilaian' : 'Buka daftar penilaian' }}<ArrowRight aria-hidden="true" />
        </Link>
        <Link href="/profil" class="btn secondary">Periksa profil</Link>
      </div>
    </section>
  </DashboardLayout>
</template>
<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { BookOpen, ArrowRight } from 'lucide-vue-next';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import PageHeading from '@/Components/PageHeading.vue';
const page = usePage();
const isAdmin = computed(() => page.props.auth?.user?.role?.nama_role === 'Admin');
const sections = [
 { title: '01. Temukan rekanmu', body: 'Daftar anggota yang dapat dinilai mengikuti role, bidang, dan divisi akunmu. Kamu tidak dapat menilai diri sendiri. Jika daftar tidak sesuai, periksa profil dan hubungi Admin.' },
 { title: '02. Beri skor dengan perhatian', body: 'Gunakan pengalaman bekerja bersama sebagai dasar penilaian. Isi seluruh kriteria pada skala 1–5: sangat buruk, buruk, cukup, baik, dan sangat baik. Tidak ada jawaban yang dipilih otomatis.' },
 { title: '03. Tinjau sebelum mengirim', body: 'Periksa nama anggota dan seluruh jawaban pada halaman tinjauan. Penilaian hanya dapat dikirim satu kali untuk setiap anggota dan tidak dapat diubah setelah dikirim.' },
 { title: 'Siapa yang dapat melihat hasil?', body: 'Hasil penilaian hanya dapat dilihat Admin. Anggota melihat progres penilaiannya sendiri. Admin dapat membaca rata-rata per kriteria, jumlah penilai, dan mengekspor rekap CSV.' },
 { title: 'Membaca angka dalam konteks', body: 'Rata-rata keseluruhan dihitung dari rata-rata kriteria yang tersedia, tanpa pembobotan. Tanda — berarti belum ada nilai. Pertimbangkan jumlah penilai saat membaca hasil, lalu gunakan masukan sebagai awal percakapan.' },
 { title: 'Butuh bantuan akun?', body: 'Hubungi Admin organisasi jika NIM, role, atau penempatan belum sesuai, atau jika kamu tidak dapat masuk. Password dapat diubah melalui profil menggunakan password saat ini.' },
];
</script>
