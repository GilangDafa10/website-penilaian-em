<template>
    <div v-if="messages.length" ref="summary" tabindex="-1" role="alert" class="mb-5 rounded-md border border-red-200 bg-red-50 p-4 text-red-800">
        <p class="font-semibold">Periksa kembali isian Anda</p>
        <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
            <li v-for="message in messages" :key="message">{{ message }}</li>
        </ul>
    </div>
</template>
<script setup>
import { computed, nextTick, ref, watch } from 'vue';
const props = defineProps({ errors: { type: Object, default: () => ({}) } });
const summary = ref(null);
const messages = computed(() => [...new Set(Object.values(props.errors).flat().filter(Boolean))]);
watch(messages, async (value) => { if (value.length) { await nextTick(); summary.value?.focus(); } });
</script>
