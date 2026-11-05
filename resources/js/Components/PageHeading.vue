<template>
    <div
        class="flex justify-between items-center mb-6.75 gap-4 [&_p]:text-muted [&_p]:text-[15px] [&_p]:mt-2.25
            [&_h1]:text-[27px] [&_h1]:tracking-[-.8px] max-[601px]:items-start max-[601px]:mb-5.5 max-[601px]:gap-3.75
            max-[601px]:flex-wrap max-[601px]:[&_h1]:text-2xl max-[601px]:[&_h1]:leading-[1.4]
            max-[601px]:[&_p]:text-sm max-[601px]:[&_p]:mt-1.75 max-[601px]:[&_[data-ui=btn]]:text-[10px]
            max-[601px]:[&_[data-ui=btn]]:p-2.75"
    >
        <div>
            <h1>{{ title }}</h1>
            <p v-if="description">{{ description }}</p>
        </div>
        <slot>
            <span class="flex gap-2 items-center text-[#67738a] text-[13px] [&_svg]:w-4 [&_svg]:h-4 max-[601px]:hidden"><CalendarDays aria-hidden="true" />{{ today }}</span>
        </slot>
    </div>
</template>

<script setup>
import { CalendarDays } from 'lucide-vue-next';
defineProps({ title: String, description: String });
const today = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', day: 'numeric', month: 'long', year: 'numeric' }).format(new Date());
</script>
