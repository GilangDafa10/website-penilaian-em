<template>
    <div>
        <PageHeading
            :title="user ? 'Ubah pengguna' : 'Tambah pengguna'"
            :description="user ? 'Perbarui akun ' + user.nama + ' dan penempatannya.' : 'Siapkan akun dan penempatan anggota organisasi.'"
         />
        <section
            class="bg-white border border-line rounded-xl overflow-hidden p-7.5 max-w-190 my-0 max-[601px]:py-6
                max-[601px]:px-5 max-[601px]:max-w-full mx-0"
        >
            <h2 class="mb-6">Informasi akun</h2>
            <ErrorSummary :errors="form.errors" />
            <form @submit.prevent="submit" :aria-busy="form.processing">
                <UserFields :form="form" :roles="roles" :jabatans="jabatans" :editing="Boolean(user)" />
                <p v-if="user" class="text-sm text-muted mt-2.25 leading-[1.6]">Kosongkan password jika tidak ingin menggantinya.</p>
                <div class="flex flex-wrap gap-3 mt-7 max-[601px]:[&_[data-ui=btn]]:flex-1">
                    <button
                        type="submit"
                        data-ui="btn"
                        class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                            rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                            [&_svg]:w-4 bg-brand text-white hover:bg-[#173c7d] max-[601px]:py-3 max-[601px]:px-3.5
                            max-[601px]:text-[11px] min-[601px]:text-[13px]"
                        :disabled="form.processing"
                    >{{ form.processing ? 'Menyimpan…' : 'Simpan pengguna' }}</button>
                    <Link
                        href="/usercontrol"
                        data-ui="btn"
                        class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                            rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                            [&_svg]:w-4 border border-[#dce3ee] bg-white text-[#3d4c65] max-[601px]:py-3 max-[601px]:px-3.5
                            max-[601px]:text-[11px] min-[601px]:text-[13px]"
                    >Batal</Link>
                </div>
            </form>
        </section>
    </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import ErrorSummary from '@/Components/ErrorSummary.vue';
import PageHeading from '@/Components/PageHeading.vue';
import UserFields from '@/Components/UserFields.vue';
const props = defineProps({ user: { type: Object, default: null }, roles: { type: Array, default: () => [] }, jabatans: { type: Array, default: () => [] } });
const form = useForm({
    nama: props.user?.nama ?? '', nim: props.user?.nim ?? '', password: '',
    role_id: props.user?.role_id ?? '', id_jabatan: props.user?.id_jabatan ?? null,
});
function submit() {
    if (form.processing) return;
    const options = { preserveScroll: true, onSuccess: () => form.reset('password') };
    if (props.user) form.put('/usercontrol/' + props.user.id_user, options);
    else form.post('/usercontrol', options);
}
</script>
