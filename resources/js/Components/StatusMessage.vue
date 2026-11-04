<template>
    <div v-if="message" :role="tone === 'error' ? 'alert' : 'status'" :class="tone === 'error' ? 'border-red-200 bg-red-50 text-red-800' : 'border-green-200 bg-green-50 text-green-800'" class="rounded-md border p-4 text-sm">
        {{ message }}
    </div>
</template>
<script setup>
defineProps({ message: String, tone: { type: String, default: 'success' } });
</script>
