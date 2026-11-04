<template>
    <DashboardLayout title="Dashboard">
        <section class="max-w-4xl rounded-lg bg-white p-5 shadow sm:p-8">
            <h1 class="break-words text-2xl font-semibold text-gray-900">Selamat datang, {{ user?.nama }}</h1>
            <p class="mt-3 leading-7 text-gray-700">{{ isAdmin ? 'Kelola akun anggota dan tinjau hasil penilaian organisasi.' : 'Berikan penilaian untuk anggota sesuai kewenangan role, bidang, dan divisi Anda.' }}</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <template v-if="isAdmin">
                    <Link href="/hasilnilai" class="action-button bg-indigo-700 text-white hover:bg-indigo-800">Lihat hasil penilaian</Link>
                    <Link href="/usercontrol" class="action-button border border-gray-300 text-gray-700 hover:bg-gray-100">Kelola pengguna</Link>
                </template>
                <template v-else-if="canEvaluate">
                    <Link href="/penilaian" class="action-button bg-indigo-700 text-white hover:bg-indigo-800">Buka daftar penilaian</Link>
                    <Link href="/profil" class="action-button border border-gray-300 text-gray-700 hover:bg-gray-100">Periksa profil Anda</Link>
                </template>
                <p v-else role="status" class="text-amber-900">Role akun belum memiliki akses penilaian. Hubungi Admin untuk memeriksa akun Anda.</p>
            </div>
            <div class="mt-8 border-t border-gray-200 pt-6">
                <h2 class="text-lg font-semibold text-gray-900">Panduan penilaian</h2>
                <ul class="mt-3 list-disc space-y-2 pl-5 leading-7 text-gray-700">
                    <li>Penilaian hanya dapat dikirim sekali untuk setiap anggota. Periksa seluruh skor sebelum menyimpan.</li>
                    <li>Hasil penilaian hanya dapat diakses Admin.</li>
                    <li v-if="!isAdmin">Jika daftar anggota kosong atau penempatan Anda belum benar, hubungi Admin.</li>
                    <li v-else>Pastikan role serta penempatan anggota sesuai sebelum proses penilaian dimulai.</li>
                </ul>
            </div>
        </section>
    </DashboardLayout>
</template>
<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
const page = usePage();
const user = computed(() => page.props.auth?.user);
const isAdmin = computed(() => user.value?.role?.nama_role === 'Admin');
const canEvaluate = computed(() => ['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff'].includes(user.value?.role?.nama_role));
</script>
