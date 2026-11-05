<template>
    <article class="member-row"><MemberAvatar :name="target.nama" :seed="target.id_user" /><div class="member-info"><h3 class="member-name">{{ target.nama }}</h3><p class="member-meta">{{ target.jabatan?.divisi || target.jabatan?.bidang || 'Penempatan belum ditetapkan' }}<span aria-hidden="true">·</span>{{ target.nim }}</p></div><span class="member-role">{{ target.role?.nama_role || 'Role belum ditetapkan' }}</span><span v-if="target.sudah_dinilai" class="row-done"><CircleCheck aria-hidden="true" /><span>Sudah dinilai</span></span><Link v-else :href="'/penilaian/create/' + encodeURIComponent(target.nim)" class="row-action" :aria-label="'Nilai ' + target.nama"><ArrowRight aria-hidden="true" /></Link></article>
</template>
<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight, CircleCheck } from 'lucide-vue-next';
import MemberAvatar from '@/Components/MemberAvatar.vue';
defineProps({ target: Object });
</script>
