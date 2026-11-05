<template>
    <div
        v-if="message"
        :role="tone === 'error' ? 'alert' : 'status'"
        :class="{ error: tone === 'error' }"
        class="flex items-start gap-2.5 py-3.75 px-4.5 rounded-[9px] mb-5.5 bg-[#e8f4ee] text-[#236548] text-sm
            [&.error]:bg-[#fff0f1] [&.error]:text-[#9f2934] [&_svg]:h-4.5 [&_svg]:w-4.5 [&_svg]:mt-0.5"
    ><component :is="tone === 'error' ? CircleAlert : CircleCheck" aria-hidden="true" />
        {{ message }}</div>
</template>

<script setup>
import { CircleAlert, CircleCheck } from 'lucide-vue-next';
defineProps({ message: String, tone: { type: String, default: 'success' } });
</script>
