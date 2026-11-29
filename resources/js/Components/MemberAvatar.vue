<template>
    <span
        data-ui="avatar"
        class="grid shrink-0 place-items-center font-display font-[750]"
        :class="[tones[avatarTone(seed || name)], small ? 'size-8.5 rounded-[10px] text-[11px]' : 'size-10 rounded-[13px] text-xs']"
        aria-hidden="true"
    >{{ initials(name) }}</span>
</template>

<script setup>
import { avatarTone, initials } from '@/lib/workspace';
defineProps({ name: { type: String, default: '' }, seed: [String, Number], small: Boolean });
const tones = {
    blue: 'bg-[#e6eefb] text-[#345d9a]',
    purple: 'bg-[#eee9fa] text-[#6e4e9a]',
    orange: 'bg-[#fff0e2] text-[#a65013]',
    green: 'bg-[#e6f2ed] text-[#39775c]',
    rose: 'bg-[#fae9ef] text-[#a75673]',
};
</script>
