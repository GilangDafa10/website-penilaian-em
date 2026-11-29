<template>
    <DashboardLayout title="Panduan">
        <PageHeading title="Panduan penilaian" description="Ikuti langkah berikut sebelum mulai menilai." />
        <section
            class="bg-white border border-line rounded-xl overflow-hidden p-7.5 my-0 mx-auto max-[601px]:py-6
                max-[601px]:px-5 w-full min-w-0 max-w-none"
        >
            <div
                class="flex items-center gap-4.5 pb-6.25 border-b border-b-line mb-6.25 [&_[data-ui=avatar]]:w-17.5
                    [&_[data-ui=avatar]]:h-17.5 [&_[data-ui=avatar]]:rounded-[20px] [&_[data-ui=avatar]]:text-[22px]
                    max-[601px]:[&_h2]:text-[17px]"
            >
                <BookOpen class="w-12 h-12 text-[#4874ac] shrink-0" aria-hidden="true" />
                <div>
                    <h2>Cara menilai anggota</h2>
                    <p class="text-muted text-sm">Pilih anggota, beri skor, lalu tinjau sebelum mengirim.</p>
                </div>
            </div>
            <div class="grid gap-x-8 md:grid-cols-2 lg:grid-cols-3">
                <section
                    v-for="item in sections"
                    :key="item.title"
                    class="py-6 px-0 border-b border-b-line [&_h3]:mb-2.25 [&_p]:text-[15px] [&_p]:text-[#5d6f87] [&_h2]:text-base
                        [&_h2]:mb-2.5 max-[801px]:[&_h2]:text-[15px] min-w-0"
                >
                    <h2>{{ item.title }}</h2>
                    <p>{{ item.body }}</p>
                </section>
            </div>
            <div class="flex flex-wrap gap-3 mt-7 max-[601px]:[&_[data-ui=btn]]:flex-1">
                <Link
                    :href="isAdmin ? '/hasilnilai' : '/penilaian'"
                    data-ui="btn"
                    class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                        rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                        [&_svg]:w-4 bg-brand text-white hover:bg-[#173c7d] max-[601px]:py-3 max-[601px]:px-3.5
                        max-[601px]:text-[11px] min-[601px]:text-[13px]"
                >{{ isAdmin ? 'Buka hasil penilaian' : 'Buka daftar penilaian' }}<ArrowRight aria-hidden="true" /></Link>
                <Link
                    href="/profil"
                    data-ui="btn"
                    class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                        rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                        [&_svg]:w-4 border border-[#dce3ee] bg-white text-[#3d4c65] max-[601px]:py-3 max-[601px]:px-3.5
                        max-[601px]:text-[11px] min-[601px]:text-[13px]"
                >Periksa profil</Link>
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
 { title: 'Siapa yang dapat melihat hasil?', body: 'Hasil penilaian hanya dapat dilihat Admin. Anggota melihat progres penilaiannya sendiri. Admin dapat membaca rata-rata per kriteria, jumlah penilai, dan mengekspor rekap Excel (.xlsx).' },
 { title: 'Membaca angka dalam konteks', body: 'Rata-rata keseluruhan dihitung dari rata-rata kriteria yang tersedia, tanpa pembobotan. Tanda — berarti belum ada nilai. Pertimbangkan jumlah penilai saat membaca hasil, lalu gunakan masukan sebagai awal percakapan.' },
 { title: 'Butuh bantuan akun?', body: 'Hubungi Admin organisasi jika NIM, role, atau penempatan belum sesuai, atau jika kamu tidak dapat masuk. Password dapat diubah melalui profil menggunakan password saat ini.' },
];
</script>
