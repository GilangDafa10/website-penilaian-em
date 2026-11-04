<template>
    <DashboardLayout title="Kelola pengguna">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-semibold text-gray-900">Daftar pengguna</h1>
            <Link href="/usercontrol/create" class="action-button bg-indigo-700 text-white hover:bg-indigo-800"><Plus class="h-5 w-5" aria-hidden="true" />Tambah pengguna</Link>
        </div>
        <ErrorSummary :errors="page.props.errors" />
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="overflow-x-auto" role="region" aria-label="Tabel pengguna, geser untuk melihat semua kolom" tabindex="0">
                <table class="min-w-full text-left text-sm">
                    <caption class="sr-only">Daftar pengguna beserta role dan penempatannya</caption>
                    <thead class="bg-gray-50 text-gray-700"><tr><th v-for="heading in ['No', 'Nama', 'NIM', 'Divisi', 'Bidang', 'Role', 'Aksi']" :key="heading" scope="col" class="px-4 py-3 font-semibold">{{ heading }}</th></tr></thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="(user, index) in users.data" :key="user.id_user" class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ (users.current_page - 1) * users.per_page + index + 1 }}</td>
                            <th scope="row" class="min-w-40 px-4 py-3 font-medium text-gray-900">{{ user.nama }}</th>
                            <td class="px-4 py-3">{{ user.nim }}</td>
                            <td class="px-4 py-3">{{ user.jabatan?.divisi || 'Belum ditetapkan' }}</td>
                            <td class="px-4 py-3">{{ user.jabatan?.bidang || 'Belum ditetapkan' }}</td>
                            <td class="px-4 py-3">{{ user.role?.nama_role || 'Belum ditetapkan' }}</td>
                            <td class="px-4 py-3"><div class="flex gap-2">
                                <Link :href="'/usercontrol/' + user.id_user + '/edit'" class="action-button text-indigo-800 hover:bg-indigo-50" :aria-label="'Ubah pengguna ' + user.nama">Ubah</Link>
                                <button type="button" @click="openDeleteModal(user)" class="action-button bg-red-700 text-white hover:bg-red-800" :aria-label="'Hapus pengguna ' + user.nama">Hapus</button>
                            </div></td>
                        </tr>
                        <tr v-if="!users.data.length"><td colspan="7" class="p-6 text-center text-gray-600">Belum ada pengguna yang dapat ditampilkan.</td></tr>
                    </tbody>
                </table>
            </div>
            <nav aria-label="Halaman daftar pengguna" class="flex flex-wrap items-center justify-between gap-4 border-t border-gray-200 bg-gray-50 p-4">
                <p class="text-sm text-gray-700">Menampilkan {{ users.from ?? 0 }}–{{ users.to ?? 0 }} dari {{ users.total }} pengguna</p>
                <div class="flex flex-wrap gap-2">
                    <button type="button" :disabled="!users.prev_page_url" @click="visitPage(users.prev_page_url)" class="action-button border border-gray-300 bg-white text-gray-700 hover:bg-gray-100">Sebelumnya</button>
                    <button type="button" :disabled="!users.next_page_url" @click="visitPage(users.next_page_url)" class="action-button border border-gray-300 bg-white text-gray-700 hover:bg-gray-100">Selanjutnya</button>
                </div>
            </nav>
        </div>
        <DeleteModal :show="Boolean(deleteTarget)" title="Hapus pengguna" :message="'Hapus akun ' + (deleteTarget?.nama ?? '') + '? Akun dan penilaian terkait akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.'" :processing="deleting" :error="deleteError" @close="deleteTarget = null" @confirm="confirmDelete" />
    </DashboardLayout>
</template>
<script setup>
import { ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';
import DeleteModal from '@/Components/DeleteModal.vue';
import ErrorSummary from '@/Components/ErrorSummary.vue';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
defineProps({ users: Object });
const page = usePage();
const deleteTarget = ref(null), deleting = ref(false), deleteError = ref('');
function visitPage(url) { if (url) router.visit(url); }
function openDeleteModal(user) { deleteTarget.value = user; deleteError.value = ''; }
function confirmDelete() {
    if (!deleteTarget.value || deleting.value) return;
    deleting.value = true;
    router.delete('/usercontrol/' + deleteTarget.value.id_user, {
        preserveScroll: true,
        onSuccess: () => { deleteTarget.value = null; },
        onError: errors => { deleteError.value = errors.error || 'Pengguna belum dapat dihapus. Periksa kembali lalu coba lagi.'; },
        onFinish: () => { deleting.value = false; },
    });
}
</script>
