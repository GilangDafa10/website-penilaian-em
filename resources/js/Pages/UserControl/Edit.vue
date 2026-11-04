<template>
    <DashboardLayout title="Ubah pengguna"><UserEditor :key="user.id_user" :user="user" :roles="roles" :jabatans="jabatans" /></DashboardLayout>
</template>
<script setup>
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import UserEditor from '@/Components/UserEditor.vue';
defineProps({ user: Object, roles: Array, jabatans: Array });
</script>
