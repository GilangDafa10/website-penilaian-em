<template>
    <DashboardLayout title="Profil pengguna">
        <div class="mx-auto max-w-xl rounded-lg bg-white p-4 shadow sm:p-6">
            <h1 class="mb-6 text-2xl font-semibold text-gray-900">Profil Anda</h1>
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div v-for="item in profileItems" :key="item.label"><dt class="text-sm text-gray-600">{{ item.label }}</dt><dd class="mt-1 break-words font-medium text-gray-900">{{ item.value }}</dd></div>
            </dl>
            <div class="mt-6 border-t border-gray-200 pt-6">
                <h2 class="mb-4 text-lg font-semibold">Ubah password</h2>
                <ErrorSummary :errors="form.errors" />
                <form @submit.prevent="submit" class="space-y-5" :aria-busy="form.processing">
                    <div v-for="field in fields" :key="field.name">
                        <label :for="field.name" class="field-label">{{ field.label }}</label>
                        <input :id="field.name" v-model="form[field.name]" :name="field.name" type="password" :autocomplete="field.autocomplete" :minlength="field.minlength" required class="field-control" :aria-invalid="Boolean(form.errors[field.name])" :aria-describedby="form.errors[field.name] ? field.name + '-error' : undefined" />
                        <p v-if="form.errors[field.name]" :id="field.name + '-error'" class="field-error">{{ form.errors[field.name] }}</p>
                    </div>
                    <button type="submit" class="action-button w-full bg-indigo-700 text-white hover:bg-indigo-800" :disabled="form.processing">{{ form.processing ? 'Menyimpan…' : 'Simpan password' }}</button>
                </form>
            </div>
        </div>
    </DashboardLayout>
</template>
<script setup>
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import ErrorSummary from '@/Components/ErrorSummary.vue';
const props = defineProps({ user: Object });
const form = useForm({ current_password: '', new_password: '', new_password_confirmation: '' });
const fields = [
    { name: 'current_password', label: 'Password saat ini', autocomplete: 'current-password' },
    { name: 'new_password', label: 'Password baru', autocomplete: 'new-password', minlength: 6 },
    { name: 'new_password_confirmation', label: 'Konfirmasi password baru', autocomplete: 'new-password', minlength: 6 },
];
const profileItems = computed(() => [
    { label: 'Nama', value: props.user.nama }, { label: 'NIM', value: props.user.nim },
    { label: 'Divisi', value: props.user.jabatan?.divisi || 'Belum ditetapkan' },
    { label: 'Bidang', value: props.user.jabatan?.bidang || 'Belum ditetapkan' },
    { label: 'Role', value: props.user.role?.nama_role || 'Belum ditetapkan' },
]);
function submit() {
    if (form.processing) return;
    form.post('/profil', { preserveScroll: true, onSuccess: () => form.reset() });
}
</script>
