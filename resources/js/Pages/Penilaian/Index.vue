<template>
    <DashboardLayout title="Daftar penilaian">
        <div class="rounded-lg bg-white p-4 shadow sm:p-6">
            <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-gray-200 pb-5">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Daftar penilaian</h1>
                    <p class="mt-2 text-sm text-gray-700">Anggota yang dapat Anda nilai sebagai {{ auth.user.role?.nama_role || 'pengguna' }}.</p>
                </div>
                <button type="button" @click="refreshPage" class="action-button border border-gray-300 text-gray-700 hover:bg-gray-100" :disabled="refreshing"><RefreshCw class="h-4 w-4" aria-hidden="true" />{{ refreshing ? 'Memuat…' : 'Perbarui daftar' }}</button>
            </div>
            <div v-if="daftarTarget.length" class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3" :aria-busy="refreshing">
                <article v-for="target in daftarTarget" :key="target.id_user" class="flex min-w-0 flex-col break-words rounded-lg border border-gray-200 bg-gray-50 p-5">
                    <h2 class="break-words text-lg font-semibold text-gray-900">{{ target.nama }}</h2>
                    <p class="mt-1 text-sm text-gray-600">{{ target.role?.nama_role || 'Role belum ditetapkan' }}</p>
                    <dl class="my-5 space-y-2 text-sm text-gray-700">
                        <div><dt class="inline font-medium">NIM: </dt><dd class="inline">{{ target.nim }}</dd></div>
                        <div><dt class="inline font-medium">Bidang: </dt><dd class="inline">{{ target.jabatan?.bidang || 'Belum ditetapkan' }}</dd></div>
                        <div><dt class="inline font-medium">Divisi: </dt><dd class="inline">{{ target.jabatan?.divisi || 'Belum ditetapkan' }}</dd></div>
                    </dl>
                    <div class="mt-auto">
                        <Link v-if="!target.sudah_dinilai" :href="'/penilaian/create/' + encodeURIComponent(target.nim)" class="action-button w-full bg-indigo-700 text-white hover:bg-indigo-800" :aria-label="'Nilai ' + target.nama">Nilai sekarang</Link>
                        <p v-else class="flex min-h-11 items-center justify-center gap-2 rounded-md bg-green-100 px-3 py-2 text-sm font-medium text-green-900"><BadgeCheck class="h-5 w-5" aria-hidden="true" />Sudah dinilai</p>
                    </div>
                </article>
            </div>
            <div v-else role="status" class="py-8 text-center text-gray-700">
                <p class="font-medium">Belum ada anggota yang dapat Anda nilai.</p>
                <p class="mx-auto mt-2 max-w-xl text-sm leading-6">Daftar mengikuti role dan penempatan akun Anda. Hubungi Admin jika bidang atau divisi Anda belum sesuai.</p>
            </div>
        </div>
    </DashboardLayout>
</template>
<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { RefreshCw, BadgeCheck } from 'lucide-vue-next';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
defineProps({ daftarTarget: { type: Array, default: () => [] }, auth: Object });
const refreshing = ref(false);
function refreshPage() {
    if (refreshing.value) return;
    refreshing.value = true;
    router.reload({ only: ['daftarTarget'], onFinish: () => { refreshing.value = false; } });
}
</script>
