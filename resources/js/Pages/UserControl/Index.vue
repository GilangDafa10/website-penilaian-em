<template>
    <DashboardLayout title="Kelola pengguna">
        <PageHeading title="Kelola pengguna" description="Tambah anggota atau perbarui akun dan penempatannya.">
            <button
                id="add-member-button"
                type="button"
                data-ui="btn"
                class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                    rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                    [&_svg]:w-4 bg-brand text-white hover:bg-[#173c7d] max-[601px]:py-3 max-[601px]:px-3.5
                    max-[601px]:text-[11px] min-[601px]:text-[13px]"
                @click="creating = true"
            ><Plus aria-hidden="true" />Tambah anggota</button>
        </PageHeading>
        <ErrorSummary :errors="directoryErrors" />
        <form
            class="flex items-center justify-between gap-4.5 mb-5 flex-wrap max-[601px]:gap-3.25 max-[601px]:items-stretch
                max-[601px]:[&_[data-ui=tabs]]:w-full max-[601px]:[&_[data-ui=tabs]]:justify-between
                max-[601px]:[&>[data-ui=search-box]]:w-full max-[601px]:[&_[data-ui=select]]:flex-1
                max-[601px]:[&_[data-ui=select]]:min-w-0"
            @submit.prevent="applyFilters"
        >
            <label
                data-ui="search-box"
                class="flex items-center gap-2.25 border border-[#dce3ee] rounded-lg bg-white py-0 px-3 min-w-55 text-[#5d6f87]
                    [&_input]:border-0 [&_input]:outline-none [&_input]:min-h-10.5 [&_input]:min-w-0 [&_input]:w-full
                    [&_input]:text-[13px] [&_input]:bg-transparent [&_svg]:h-4 [&_svg]:w-4"
            >
                <Search aria-hidden="true" />
                <input
                    v-model="search"
                    type="search"
                    maxlength="100"
                    aria-label="Cari pengguna berdasarkan nama atau NIM"
                    placeholder="Cari nama atau NIM…"
                 />
            </label>
            <div class="flex gap-2.5 flex-wrap max-[601px]:w-full max-[601px]:[&_[data-ui=select]]:flex-1
                     max-[601px]:[&_[data-ui=select]]:w-0">
                <div data-ui="select" class="relative min-w-0">
                    <select
                        v-model="role"
                        class="w-full min-w-0 min-h-10.5 appearance-none py-2 pl-3.25 pr-10 border border-[#dce3ee] rounded-lg bg-white text-[#52657f] text-[13px]"
                        aria-label="Filter role"
                    >
                        <option value="">Semua role</option>
                        <option v-for="item in roles" :key="item.id" :value="item.id">{{ item.nama_role }}</option>
                    </select>
                    <ChevronDown aria-hidden="true" class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 size-4 text-muted" />
                </div>
                <button
                    data-ui="btn"
                    class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                        rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                        [&_svg]:w-4 border border-[#dce3ee] bg-white text-[#3d4c65] max-[601px]:py-3 max-[601px]:px-3.5
                        max-[601px]:text-[11px] min-[601px]:text-[13px]"
                    type="submit"
                >Terapkan</button>
            </div>
        </form>
        <div class="bg-white border border-line rounded-xl overflow-hidden">
            <div
                class="overflow-auto [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden"
                role="region"
                aria-label="Tabel pengguna, geser untuk kolom lainnya"
                tabindex="0"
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
                    <caption class="sr-only">Daftar pengguna beserta role dan penempatan</caption>
                    <thead>
                        <tr>
                            <th v-for="heading in ['Anggota', 'NIM', 'Role', 'Bidang', 'Divisi', 'Aksi']" :key="heading" scope="col">{{ heading }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="user in users.data" :key="user.id_user">
                            <th scope="row">
                                <div
                                    class="flex items-center gap-2.75 min-w-40 [&_strong]:font-display [&_strong]:text-xs [&_strong]:font-[650]
                                        [&_strong]:block [&_strong]:text-[#2b3c57] [&_strong]:wrap-anywhere [&_strong]:whitespace-normal
                                        [&_>_div_>_span]:text-[11px] [&_>_div_>_span]:text-[#5d6f87] [&_>_div_>_span]:block [&_>_div_>_span]:mt-1
                                        [&_>_div_>_span]:wrap-anywhere [&_>_div_>_span]:whitespace-normal"
                                >
                                    <MemberAvatar :name="user.nama" :seed="user.id_user" small />
                                    <div>
                                        <strong>{{ user.nama }}</strong>
                                    </div>
                                </div>
                            </th>
                            <td class="text-muted">{{ user.nim }}</td>
                            <td>
                                <span
                                    data-ui="pill"
                                    class="inline-flex items-center gap-1.25 rounded-[5px] py-1 px-2 bg-[#edf2f9] text-[#4b658a] text-[11px]
                                        leading-[1.25] whitespace-nowrap [&_.mini-dot]:w-1 [&_.mini-dot]:h-1 [&_.mini-dot]:rounded-full
                                        [&_.mini-dot]:bg-current"
                                >{{ user.role?.nama_role || 'Belum ditetapkan' }}</span>
                            </td>
                            <td class="text-muted">{{ user.jabatan?.bidang || 'Belum ditetapkan' }}</td>
                            <td class="text-muted">{{ user.jabatan?.divisi || 'Belum ditetapkan' }}</td>
                            <td>
                                <div class="flex gap-1.75">
                                    <button
                                        type="button"
                                        @click="editingUser = user"
                                        data-ui="btn"
                                        class="font-display inline-flex items-center justify-center gap-2.25 font-[650] rounded-lg whitespace-nowrap
                                            transition-[background_.15s,translate_.15s] hover:-translate-y-px border border-[#dce3ee] bg-white
                                            text-[#3d4c65] min-h-9 py-2 px-2.5 text-[11px] [&_svg]:h-3.5 [&_svg]:w-3.5"
                                        :aria-label="'Ubah pengguna ' + user.nama"
                                    ><Pencil aria-hidden="true" />Ubah</button>
                                    <button
                                        data-ui="btn"
                                        class="font-display inline-flex items-center justify-center gap-2.25 font-[650] rounded-lg whitespace-nowrap
                                            transition-[background_.15s,translate_.15s] hover:-translate-y-px min-h-9 py-2 px-2.5 text-[11px]
                                            [&_svg]:h-3.5 [&_svg]:w-3.5 bg-[#fff1f2] text-[#a52532] hover:bg-[#fbe2e5]"
                                        type="button"
                                        :aria-label="'Hapus pengguna ' + user.nama"
                                        @click="openDeleteModal(user)"
                                    ><Trash2 aria-hidden="true" />Hapus</button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!users.data.length">
                            <td
                                colspan="6"
                                class="text-center py-13.75 px-5 text-[#70819b] [&_svg]:h-8.75 [&_svg]:w-8.75 [&_svg]:mb-3.5 [&_h3]:mb-2
                                    [&_h3]:text-[#3e5475] [&_p]:text-sm"
                            >Tidak ada pengguna yang dapat ditampilkan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <nav
                class="py-3.75 px-5 flex justify-between items-center text-[#5d6f87] text-xs bg-[#fcfdff]
                    [&_[data-ui=btn]]:min-h-8.5 [&_[data-ui=btn]]:py-1.75 [&_[data-ui=btn]]:px-2.5
                    [&_[data-ui=btn]]:text-[10px] max-[601px]:text-[11px] max-[601px]:p-3.5 max-[601px]:gap-2.5
                    max-[601px]:flex-wrap"
                aria-label="Halaman daftar pengguna"
            >
                <span>Menampilkan {{ users.from ?? 0 }}–{{ users.to ?? 0 }} dari {{ users.total }} pengguna</span>
                <div class="flex gap-1.75">
                    <button
                        data-ui="btn"
                        class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                            rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                            [&_svg]:w-4 border border-[#dce3ee] bg-white text-[#3d4c65] max-[601px]:py-3 max-[601px]:px-3.5
                            max-[601px]:text-[11px] min-[601px]:text-[13px]"
                        type="button"
                        :disabled="!users.prev_page_url"
                        @click="visitPage(users.prev_page_url)"
                    >Sebelumnya</button>
                    <button
                        data-ui="btn"
                        class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                            rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                            [&_svg]:w-4 border border-[#dce3ee] bg-white text-[#3d4c65] max-[601px]:py-3 max-[601px]:px-3.5
                            max-[601px]:text-[11px] min-[601px]:text-[13px]"
                        type="button"
                        :disabled="!users.next_page_url"
                        @click="visitPage(users.next_page_url)"
                    >Selanjutnya</button>
                </div>
            </nav>
        </div>
        <p class="text-[13px] text-muted my-4.5 mx-0 leading-[1.7]">Role, bidang, dan divisi menentukan siapa yang dapat dinilai oleh setiap anggota. Penempatan yang belum ditetapkan dapat membatasi daftar penilaian.</p>
        <DeleteModal
            :show="Boolean(deleteTarget)"
            title="Hapus pengguna"
            :message="'Hapus akun ' + (deleteTarget?.nama ?? '') + '? Akun dan penilaian terkait akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.'"
            :processing="deleting"
            :error="deleteError"
            @close="deleteTarget = null"
            @confirm="confirmDelete"
         />
        <CreateUserModal
            :show="creating || Boolean(editingUser)"
            :user="editingUser"
            :roles="roles"
            :jabatans="jabatans"
            :context="directoryContext"
            @close="closeCreate"
            @saved="creating = false; editingUser = null"
         />
    </DashboardLayout>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { Plus, Search, Pencil, Trash2, ChevronDown } from 'lucide-vue-next';
import DeleteModal from '@/Components/DeleteModal.vue';
import CreateUserModal from '@/Components/CreateUserModal.vue';
import ErrorSummary from '@/Components/ErrorSummary.vue';
import MemberAvatar from '@/Components/MemberAvatar.vue';
import PageHeading from '@/Components/PageHeading.vue';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
const props = defineProps({ users: Object, roles: { type: Array, default: () => [] }, jabatans: { type: Array, default: () => [] }, openCreate: Boolean, filters: { type: Object, default: () => ({}) } });
const page = usePage();
const creating = ref(props.openCreate);
const editingUser = ref(null);
const directoryContext = computed(() => ({ search: props.filters.search || '', role: props.filters.role || null, page: props.users.current_page }));
const directoryErrors = computed(() => Object.fromEntries(Object.entries(page.props.errors || {}).filter(([key]) => !['createUser', 'editUser'].includes(key))));
watch(() => props.openCreate, value => { if (value) creating.value = true; });
const search = ref(props.filters.search || ''), role = ref(props.filters.role || '');
watch(() => props.filters, value => { search.value = value.search || ''; role.value = value.role || ''; });
const deleteTarget = ref(null), deleting = ref(false), deleteError = ref('');
function closeCreate() {
 creating.value = false;
 editingUser.value = null;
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
