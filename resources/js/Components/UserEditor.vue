<template>
    <div>
        <PageHeading :title="user ? 'Ubah pengguna' : 'Tambah pengguna'" :description="user ? 'Perbarui akun ' + user.nama + ' dan penempatannya.' : 'Siapkan akun dan penempatan anggota organisasi.'" />
        <section class="panel profile-panel editor-panel">
        <h2 class="editor-heading">Informasi akun</h2>
        <ErrorSummary :errors="form.errors" />
        <form @submit.prevent="submit" :aria-busy="form.processing">
            <UserFields :form="form" :roles="roles" :jabatans="jabatans" :editing="Boolean(user)" />
            <p v-if="user" class="field-caption">Kosongkan password jika tidak ingin menggantinya.</p>
            <div class="form-actions">
                <button type="submit" class="btn primary" :disabled="form.processing">{{ form.processing ? 'Menyimpan…' : 'Simpan pengguna' }}</button>
                <Link href="/usercontrol" class="btn secondary">Batal</Link>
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
