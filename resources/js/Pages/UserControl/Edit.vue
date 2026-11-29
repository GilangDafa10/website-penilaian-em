<template>
    <DashboardLayout title="Ubah pengguna">
        <CreateUserModal :show="true" :user="user" :roles="roles" :jabatans="jabatans" @close="router.get('/usercontrol')" />
    </DashboardLayout>
</template>
<script setup>
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import CreateUserModal from '@/Components/CreateUserModal.vue';
import { router } from '@inertiajs/vue3';
defineProps({ user: Object, roles: Array, jabatans: Array });
</script>
