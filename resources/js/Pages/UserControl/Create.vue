<template>
    <DashboardLayout title="Tambah pengguna"><UserEditor :roles="roles" :jabatans="jabatans" /></DashboardLayout>
</template>
<script setup>
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import UserEditor from '@/Components/UserEditor.vue';
defineProps({ roles: Array, jabatans: Array });
</script>
