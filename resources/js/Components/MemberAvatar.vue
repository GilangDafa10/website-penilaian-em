<template><span class="avatar" :class="[avatarTone(seed || name), small ? 'small-avatar' : '']" aria-hidden="true">{{ initials(name) }}</span></template>
<script setup>
import { avatarTone, initials } from '@/lib/workspace';
defineProps({ name: { type: String, default: '' }, seed: [String, Number], small: Boolean });
</script>
