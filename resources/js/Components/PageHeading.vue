<template>
    <div class="page-head"><div><h1>{{ title }}</h1><p v-if="description">{{ description }}</p></div><slot><span class="date-label"><CalendarDays aria-hidden="true" />{{ today }}</span></slot></div>
</template>
<script setup>
import { CalendarDays } from 'lucide-vue-next';
defineProps({ title: String, description: String });
const today = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', day: 'numeric', month: 'long', year: 'numeric' }).format(new Date());
</script>
