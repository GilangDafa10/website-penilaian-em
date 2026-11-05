<template>
    <DashboardLayout title="Profil">
        <PageHeading title="Profil saya" description="Kenali peranmu, jaga keamanan akunmu." />
        <div class="grid items-start gap-6 lg:grid-cols-2">
            <section class="panel profile-panel w-full min-w-0 max-w-none!" aria-label="Informasi profil">
                <div class="profile-header">
                    <MemberAvatar :name="user.nama" :seed="user.id_user" />
                    <div>
                        <h2>{{ user.nama }}</h2>
                        <p class="muted small">{{ user.role?.nama_role || 'Role belum ditetapkan' }} · {{ user.nim }}</p>
                    </div>
                </div>
                <dl class="profile-grid">
                    <div v-for="item in profileItems" :key="item.label">
                        <dt class="profile-label">{{ item.label }}</dt>
                        <dd class="profile-value">{{ item.value }}</dd>
                    </div>
                </dl>
                <p class="submit-note">Hubungi Admin jika identitas atau penempatanmu belum sesuai.</p>
            </section>
            <section class="panel profile-panel w-full min-w-0 max-w-none!" aria-labelledby="password-section-title">
                <h2 id="password-section-title">Ubah password</h2>
                <p class="field-caption">Gunakan minimal 6 karakter dan simpan password dengan aman.</p>
                <ErrorSummary :errors="form.errors" />
                <form class="password-form max-w-none!" :aria-busy="form.processing" @submit.prevent="submit">
                    <div v-for="field in fields" :key="field.name" class="form-field">
                        <label :for="field.name" class="field-label">{{ field.label }}</label>
                        <input :id="field.name" v-model="form[field.name]" :name="field.name" type="password" :autocomplete="field.autocomplete" :minlength="field.minlength" required class="field-control" :aria-invalid="Boolean(form.errors[field.name])" :aria-describedby="form.errors[field.name] ? field.name + '-error' : undefined" />
                        <p v-if="form.errors[field.name]" :id="field.name + '-error'" class="field-error">{{ form.errors[field.name] }}</p>
                    </div>
                    <button type="submit" class="btn primary" :disabled="form.processing">{{ form.processing ? 'Menyimpan…' : 'Simpan password' }}</button>
                </form>
            </section>
        </div>
    </DashboardLayout>
</template>
<script setup>
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import PageHeading from '@/Components/PageHeading.vue';
import MemberAvatar from '@/Components/MemberAvatar.vue';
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
function submit() { if (!form.processing) form.post('/profil', { preserveScroll: true, onSuccess: () => form.reset() }); }
</script>
