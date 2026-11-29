<template>
    <DashboardLayout title="Profil">
        <PageHeading title="Profil saya" description="Periksa data akunmu atau ubah password di sini." />
        <div class="grid items-start gap-6 lg:grid-cols-2">
            <section
                class="bg-white border border-line rounded-xl overflow-hidden p-7.5 my-0 mx-auto max-[601px]:py-6
                    max-[601px]:px-5 w-full min-w-0 max-w-none"
                aria-label="Informasi profil"
            >
                <div
                    class="flex items-center gap-4.5 pb-6.25 border-b border-b-line mb-6.25 [&_[data-ui=avatar]]:w-17.5
                        [&_[data-ui=avatar]]:h-17.5 [&_[data-ui=avatar]]:rounded-[20px] [&_[data-ui=avatar]]:text-[22px]
                        max-[601px]:[&_h2]:text-[17px]"
                >
                    <MemberAvatar :name="user.nama" :seed="user.id_user" />
                    <div>
                        <h2>{{ user.nama }}</h2>
                        <p class="text-muted text-sm">{{ user.role?.nama_role || 'Role belum ditetapkan' }} · {{ user.nim }}</p>
                    </div>
                </div>
                <dl class="grid grid-cols-2 gap-6 max-[601px]:grid-cols-1">
                    <div v-for="item in profileItems" :key="item.label">
                        <dt class="text-xs text-[#5d6f87] mb-1.75">{{ item.label }}</dt>
                        <dd class="text-[15px] text-[#314764] m-0 wrap-anywhere">{{ item.value }}</dd>
                    </div>
                </dl>
                <p class="text-[13px] text-muted my-4.5 mx-0 leading-[1.7]">Hubungi Admin jika identitas atau penempatanmu belum sesuai.</p>
            </section>
            <section
                class="bg-white border border-line rounded-xl overflow-hidden p-7.5 my-0 mx-auto max-[601px]:py-6
                    max-[601px]:px-5 w-full min-w-0 max-w-none"
                aria-labelledby="password-section-title"
            >
                <h2 id="password-section-title">Ubah password</h2>
                <p class="text-sm text-muted mt-2.25 leading-[1.6]">Gunakan minimal 6 karakter dan simpan password dengan aman.</p>
                <ErrorSummary :errors="form.errors" />
                <form class="mt-6 [&_[data-ui=form-field]]:mb-5 max-w-none" :aria-busy="form.processing" @submit.prevent="submit">
                    <div
                        v-for="field in fields"
                        :key="field.name"
                        data-ui="form-field"
                        class="[&_label]:block [&_label]:text-[13px] [&_label]:font-semibold [&_label]:mb-1.75 [&_label]:text-[#45607e]
                            [&_input]:w-full [&_input]:min-h-11 [&_input]:py-2.5 [&_input]:px-3 [&_input]:border
                            [&_input]:border-[#d9e2ef] [&_input]:rounded-[7px] [&_input]:bg-white [&_input]:text-[#334c6d]
                            [&_select]:w-full [&_select]:min-h-11 [&_select]:py-2.5 [&_select]:px-3 [&_select]:border
                            [&_select]:border-[#d9e2ef] [&_select]:rounded-[7px] [&_select]:bg-white [&_select]:text-[#334c6d] min-w-0"
                    >
                        <label :for="field.name" class="block mb-2 text-sm font-semibold text-[#45607e]">{{ field.label }}</label>
                        <input
                            :id="field.name"
                            v-model="form[field.name]"
                            :name="field.name"
                            type="password"
                            :autocomplete="field.autocomplete"
                            :minlength="field.minlength"
                            required
                            class="block w-full max-w-full min-h-11.5 py-2.75 px-3.25 border border-[#d5dfec] rounded-lg bg-white text-base
                                text-[#213954] aria-invalid:border-[#b42332]"
                            :aria-invalid="Boolean(form.errors[field.name])"
                            :aria-describedby="form.errors[field.name] ? field.name + '-error' : undefined"
                         />
                        <p v-if="form.errors[field.name]" :id="field.name + '-error'" class="mt-1.75 text-[#a52532] text-sm">{{ form.errors[field.name] }}</p>
                    </div>
                    <button
                        type="submit"
                        data-ui="btn"
                        class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                            rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                            [&_svg]:w-4 bg-brand text-white hover:bg-[#173c7d] max-[601px]:py-3 max-[601px]:px-3.5
                            max-[601px]:text-[11px] min-[601px]:text-[13px]"
                        :disabled="form.processing"
                    >{{ form.processing ? 'Menyimpan…' : 'Simpan password' }}</button>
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
