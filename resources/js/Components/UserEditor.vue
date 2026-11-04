<template>
    <div class="mx-auto max-w-2xl rounded-lg bg-white p-4 shadow sm:p-6">
        <h1 class="mb-6 break-words text-2xl font-semibold text-gray-900">{{ user ? 'Ubah pengguna: ' + user.nama : 'Tambah pengguna baru' }}</h1>
        <ErrorSummary :errors="form.errors" />
        <form @submit.prevent="submit" :aria-busy="form.processing">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div v-for="field in fields" :key="field.name">
                    <label :for="'user-' + field.name" class="field-label">{{ field.label }}</label>
                    <input :id="'user-' + field.name" v-model="form[field.name]" :name="field.name" :type="field.type" :autocomplete="field.autocomplete" :required="field.required" :maxlength="field.maxlength" :minlength="field.minlength" class="field-control" :aria-invalid="Boolean(form.errors[field.name])" :aria-describedby="form.errors[field.name] ? 'user-' + field.name + '-error' : undefined" />
                    <p v-if="form.errors[field.name]" :id="'user-' + field.name + '-error'" class="field-error">{{ form.errors[field.name] }}</p>
                </div>
                <div>
                    <label for="user-role" class="field-label">Role</label>
                    <select id="user-role" v-model="form.role_id" name="role_id" class="field-control" required :aria-invalid="Boolean(form.errors.role_id)" :aria-describedby="form.errors.role_id ? 'user-role-error' : undefined">
                        <option value="" disabled>Pilih role</option>
                        <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.nama_role }}</option>
                    </select>
                    <p v-if="form.errors.role_id" id="user-role-error" class="field-error">{{ form.errors.role_id }}</p>
                </div>
                <div class="sm:col-span-2">
                    <label for="user-jabatan" class="field-label">Jabatan dan penempatan</label>
                    <select id="user-jabatan" v-model="form.id_jabatan" name="id_jabatan" class="field-control" :aria-invalid="Boolean(form.errors.id_jabatan)" :aria-describedby="'user-jabatan-hint' + (form.errors.id_jabatan ? ' user-jabatan-error' : '')">
                        <option :value="null">Belum ditetapkan</option>
                        <option v-for="jabatan in jabatans" :key="jabatan.id_jabatan" :value="jabatan.id_jabatan">{{ placementLabel(jabatan) }}</option>
                    </select>
                    <p id="user-jabatan-hint" class="mt-2 text-sm text-gray-600">Pilih penempatan yang sesuai. Hak menilai mengikuti role, bidang, dan divisi pengguna.</p>
                    <p v-if="form.errors.id_jabatan" id="user-jabatan-error" class="field-error">{{ form.errors.id_jabatan }}</p>
                </div>
            </div>
            <p v-if="user" class="mt-5 text-sm text-gray-600">Kosongkan password jika tidak ingin menggantinya.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <button type="submit" class="action-button bg-indigo-700 text-white hover:bg-indigo-800" :disabled="form.processing">{{ form.processing ? 'Menyimpan…' : 'Simpan pengguna' }}</button>
                <Link href="/usercontrol" class="action-button border border-gray-300 text-gray-700 hover:bg-gray-100">Batal</Link>
            </div>
        </form>
    </div>
</template>
<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import ErrorSummary from '@/Components/ErrorSummary.vue';
const props = defineProps({ user: { type: Object, default: null }, roles: { type: Array, default: () => [] }, jabatans: { type: Array, default: () => [] } });
const form = useForm({
    nama: props.user?.nama ?? '', nim: props.user?.nim ?? '', password: '',
    role_id: props.user?.role_id ?? '', id_jabatan: props.user?.id_jabatan ?? null,
});
const fields = [
    { name: 'nama', label: 'Nama', type: 'text', autocomplete: 'name', required: true, maxlength: 100 },
    { name: 'nim', label: 'NIM', type: 'text', autocomplete: 'off', required: true, maxlength: 20 },
    { name: 'password', label: props.user ? 'Password baru (opsional)' : 'Password', type: 'password', autocomplete: 'new-password', required: !props.user, minlength: 6 },
];
const placementLabel = jabatan => [jabatan.nama_jabatan, jabatan.bidang, jabatan.divisi].filter(Boolean).join(' / ');
function submit() {
    if (form.processing) return;
    const options = { preserveScroll: true, onSuccess: () => form.reset('password') };
    if (props.user) form.put('/usercontrol/' + props.user.id_user, options);
    else form.post('/usercontrol', options);
}
</script>
