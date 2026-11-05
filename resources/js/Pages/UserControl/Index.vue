<template>
<DashboardLayout title="Kelola pengguna">
<PageHeading title="Kelola pengguna" description="Orang-orang di balik langkah organisasi."><button id="add-member-button" type="button" class="btn primary" @click="creating = true"><Plus aria-hidden="true" />Tambah anggota</button></PageHeading>
<ErrorSummary :errors="directoryErrors" />
<form class="toolbar" @submit.prevent="applyFilters"><label class="search-box"><Search aria-hidden="true" /><input v-model="search" type="search" maxlength="100" aria-label="Cari pengguna berdasarkan nama atau NIM" placeholder="Cari nama atau NIM…" /></label><div class="table-toolbar-right"><select v-model="role" class="select" aria-label="Filter role"><option value="">Semua role</option><option v-for="item in roles" :key="item.id" :value="item.id">{{ item.nama_role }}</option></select><button class="btn secondary" type="submit">Terapkan</button></div></form>
<div class="panel"><div class="table-wrap" role="region" aria-label="Tabel pengguna, geser untuk kolom lainnya" tabindex="0"><table class="data-table"><caption class="sr-only">Daftar pengguna beserta role dan penempatan</caption><thead><tr><th v-for="heading in ['Anggota', 'NIM', 'Role', 'Bidang', 'Divisi', 'Aksi']" :key="heading" scope="col">{{ heading }}</th></tr></thead><tbody><tr v-for="user in users.data" :key="user.id_user"><th scope="row"><div class="table-name"><MemberAvatar :name="user.nama" :seed="user.id_user" small /><div><strong>{{ user.nama }}</strong></div></div></th><td class="muted">{{ user.nim }}</td><td><span class="pill">{{ user.role?.nama_role || 'Belum ditetapkan' }}</span></td><td class="muted">{{ user.jabatan?.bidang || 'Belum ditetapkan' }}</td><td class="muted">{{ user.jabatan?.divisi || 'Belum ditetapkan' }}</td><td><div class="table-actions"><Link :href="'/usercontrol/' + user.id_user + '/edit'" class="btn secondary table-action" :aria-label="'Ubah pengguna ' + user.nama"><Pencil aria-hidden="true" />Ubah</Link><button class="btn table-action delete-action" type="button" :aria-label="'Hapus pengguna ' + user.nama" @click="openDeleteModal(user)"><Trash2 aria-hidden="true" />Hapus</button></div></td></tr><tr v-if="!users.data.length"><td colspan="6" class="empty-state">Tidak ada pengguna yang dapat ditampilkan.</td></tr></tbody></table></div>
<nav class="table-foot" aria-label="Halaman daftar pengguna"><span>Menampilkan {{ users.from ?? 0 }}–{{ users.to ?? 0 }} dari {{ users.total }} pengguna</span><div class="table-actions"><button class="btn secondary" type="button" :disabled="!users.prev_page_url" @click="visitPage(users.prev_page_url)">Sebelumnya</button><button class="btn secondary" type="button" :disabled="!users.next_page_url" @click="visitPage(users.next_page_url)">Selanjutnya</button></div></nav></div>
<p class="submit-note">Role, bidang, dan divisi menentukan siapa yang dapat dinilai oleh setiap anggota. Penempatan yang belum ditetapkan dapat membatasi daftar penilaian.</p>
<DeleteModal :show="Boolean(deleteTarget)" title="Hapus pengguna" :message="'Hapus akun ' + (deleteTarget?.nama ?? '') + '? Akun dan penilaian terkait akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.'" :processing="deleting" :error="deleteError" @close="deleteTarget = null" @confirm="confirmDelete" />
<CreateUserModal :show="creating" :roles="roles" :jabatans="jabatans" :context="directoryContext" @close="closeCreate" @saved="creating = false" />
</DashboardLayout>
</template>
<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Plus, Search, Pencil, Trash2 } from 'lucide-vue-next';
import DeleteModal from '@/Components/DeleteModal.vue';
import CreateUserModal from '@/Components/CreateUserModal.vue';
import ErrorSummary from '@/Components/ErrorSummary.vue';
import MemberAvatar from '@/Components/MemberAvatar.vue';
import PageHeading from '@/Components/PageHeading.vue';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
const props = defineProps({ users: Object, roles: { type: Array, default: () => [] }, jabatans: { type: Array, default: () => [] }, openCreate: Boolean, filters: { type: Object, default: () => ({}) } });
const page = usePage();
const creating = ref(props.openCreate);
const directoryContext = computed(() => ({ search: props.filters.search || '', role: props.filters.role || null, page: props.users.current_page }));
const directoryErrors = computed(() => Object.fromEntries(Object.entries(page.props.errors || {}).filter(([key]) => key !== 'createUser')));
watch(() => props.openCreate, value => { if (value) creating.value = true; });
const search = ref(props.filters.search || ''), role = ref(props.filters.role || '');
watch(() => props.filters, value => { search.value = value.search || ''; role.value = value.role || ''; });
const deleteTarget = ref(null), deleting = ref(false), deleteError = ref('');
function closeCreate() {
 creating.value = false;
 if (props.openCreate) {
  const query = Object.fromEntries(Object.entries(directoryContext.value).filter(([key, value]) => value !== '' && value !== null && (key !== 'page' || value !== 1)));
  router.get('/usercontrol', query, {
   replace: true, preserveState: true, preserveScroll: true,
   onFinish: () => { if (!creating.value) document.getElementById('add-member-button')?.focus({ preventScroll: true }); },
  });
 }
}
function applyFilters() { router.get('/usercontrol', { search: search.value.trim() || undefined, role: role.value || undefined }, { preserveState: true, preserveScroll: true }); }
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
