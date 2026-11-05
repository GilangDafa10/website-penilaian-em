<template>
    <div v-if="message" :role="tone === 'error' ? 'alert' : 'status'" :class="{ error: tone === 'error' }" class="flash-message">
        <component :is="tone === 'error' ? CircleAlert : CircleCheck" aria-hidden="true" />
        {{ message }}
    </div>
</template>
<script setup>
import { CircleAlert, CircleCheck } from 'lucide-vue-next';
defineProps({ message: String, tone: { type: String, default: 'success' } });
</script>
