<template>
    <DashboardLayout title="Dashboard">
        <PageHeading
            title="Dashboard"
            :description="'Halo, ' + firstName + '. ' + (isAdmin ? 'Berikut ringkasan penilaian tim.' : 'Mari lihat penilaianmu.')"
        >
            <Link v-if="isAdmin" href="/hasilnilai" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-brand px-4 py-3 font-display text-sm font-semibold text-white hover:bg-[#173c7d]">
                Buka rekap<ArrowRight class="size-4" aria-hidden="true" />
            </Link>
        </PageHeading>
        <template v-if="isAdmin">
            <dl class="mb-7 grid grid-cols-2 gap-x-6 gap-y-5 border-y border-line py-5 min-[801px]:grid-cols-4">
                <div v-for="item in adminStats" :key="item.label" class="min-w-0">
                    <dt class="text-sm text-muted">{{ item.label }}</dt>
                    <dd class="mt-1.5 font-display text-2xl font-semibold tabular-nums text-brand">{{ item.value }}</dd>
                </div>
            </dl>
            <div class="grid items-start gap-7 min-[1191px]:grid-cols-[minmax(0,1fr)_260px]">
                <section class="min-w-0" aria-labelledby="dashboard-results-title">
                    <h2 id="dashboard-results-title" class="mb-4">Ringkasan hasil</h2>
                    <ResultTable :rows="reportPreview" :criteria="kriterias" compact />
                </section>
                <section class="min-w-0 border-t border-line pt-5 min-[1191px]:border-t-0 min-[1191px]:pt-0" aria-labelledby="dashboard-members-title">
                    <h2 id="dashboard-members-title" class="text-base">Penempatan anggota</h2>
                    <p v-if="overview.unassigned" class="mt-3 text-sm leading-relaxed text-ink">
                        <strong class="font-semibold">{{ overview.unassigned }} anggota belum memiliki penempatan.</strong>
                        Periksa agar daftar penilaiannya sesuai.
                    </p>
                    <p v-else class="mt-3 text-sm leading-relaxed text-muted">Semua anggota sudah memiliki penempatan. Kamu tetap bisa memeriksa peran, bidang, dan divisinya.</p>
                    <Link href="/usercontrol" class="mt-4 inline-flex min-h-11 items-center gap-2 rounded-lg border border-line bg-white px-4 py-2.5 text-sm font-semibold text-brand hover:bg-slate-50">
                        Kelola anggota<ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                    <p class="mt-6 border-t border-line pt-4 text-sm leading-relaxed text-muted">Saat membaca rata-rata, perhatikan juga jumlah penilai.</p>
                </section>
            </div>
        </template>
        <template v-else>
            <section class="mb-7 rounded-xl border border-line bg-white p-6 max-[601px]:p-5" aria-labelledby="dashboard-status-title">
                <div class="flex flex-wrap items-center justify-between gap-5">
                    <div class="min-w-0">
                        <h2 id="dashboard-status-title" class="text-xl">
                            {{ evaluation.remaining ? evaluation.remaining + ' anggota belum dinilai' : evaluation.total ? 'Semua penilaian selesai' : 'Belum ada anggota untuk dinilai' }}
                        </h2>
                        <p class="mt-2 max-w-145 text-sm leading-relaxed text-muted">
                            {{ evaluation.remaining ? 'Pilih anggota di bawah untuk melanjutkan.' : evaluation.total ? 'Terima kasih, seluruh anggota dalam daftarmu sudah dinilai.' : 'Periksa peran dan penempatan akunmu bersama Admin.' }}
                        </p>
                    </div>
                    <Link v-if="nextTarget" :href="'/penilaian/create/' + encodeURIComponent(nextTarget.nim)" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-accent px-4 py-3 font-display text-sm font-semibold text-[#102744] hover:bg-[#ff963f] max-[601px]:w-full">
                        Mulai menilai<ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                    <Link v-else :href="canEvaluate ? '/penilaian' : '/profil'" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-line bg-white px-4 py-3 text-sm font-semibold text-brand hover:bg-slate-50 max-[601px]:w-full">
                        {{ canEvaluate ? 'Lihat daftar penilaian' : 'Periksa profil' }}<ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                </div>
                <div v-if="evaluation.total" class="mt-5 border-t border-line pt-4">
                    <p class="mb-2 text-sm tabular-nums text-muted">{{ evaluation.completed }} dari {{ evaluation.total }} anggota selesai dinilai</p>
                    <div class="h-2 overflow-hidden rounded-full bg-[#e8edf5]" role="progressbar" aria-label="Progres penilaian anggota" :aria-valuemin="0" :aria-valuemax="evaluation.total" :aria-valuenow="evaluation.completed">
                        <span class="block h-full rounded-full bg-brand" :style="{ width: progressPercent + '%' }"></span>
                    </div>
                </div>
            </section>
            <section aria-labelledby="dashboard-pending-title">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <h2 id="dashboard-pending-title">{{ pending.length ? 'Anggota berikutnya' : 'Daftar penilaian' }}</h2>
                    <Link v-if="canEvaluate" href="/penilaian" class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-brand">
                        Lihat semua<ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                </div>
                <div class="overflow-hidden rounded-xl border border-line bg-white">
                    <MemberRow v-for="target in pending.slice(0, 4)" :key="target.id_user" :target="target" />
                    <div v-if="!pending.length" class="flex items-start gap-3 p-6 text-sm leading-relaxed text-muted max-[601px]:p-5">
                        <CircleCheck v-if="evaluation.total" class="text-success" aria-hidden="true" />
                        <Users v-else aria-hidden="true" />
                        <p>{{ evaluation.total ? 'Tidak ada penilaian yang tertunda.' : 'Daftar anggota akan muncul setelah peran dan penempatanmu sesuai.' }}</p>
                    </div>
                </div>
            </section>
            <p class="mt-5 text-sm text-muted">Butuh panduan? <Link href="/panduan" class="font-semibold text-brand underline underline-offset-4 hover:no-underline">Baca panduan penilaian</Link>.</p>
        </template>
    </DashboardLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, CircleCheck, Users } from 'lucide-vue-next';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import PageHeading from '@/Components/PageHeading.vue';
import MemberRow from '@/Components/MemberRow.vue';
import ResultTable from '@/Components/ResultTable.vue';

const props = defineProps({ targets: { type: Array, default: () => [] }, evaluation: { type: Object, default: () => ({ total: 0, completed: 0, remaining: 0 }) }, overview: { type: Object, default: () => ({ members: 0, assessed: 0, raters: 0, criteria: 0, unassigned: 0 }) }, reportPreview: { type: Array, default: () => [] }, kriterias: { type: Array, default: () => [] } });
const page = usePage();
const user = computed(() => page.props.auth?.user);
const firstName = computed(() => user.value?.nama?.trim().split(/\s+/u)[0] || 'rekan');
const isAdmin = computed(() => user.value?.role?.nama_role === 'Admin');
const canEvaluate = computed(() => ['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff'].includes(user.value?.role?.nama_role));
const pending = computed(() => props.targets.filter(target => !target.sudah_dinilai));
const nextTarget = computed(() => pending.value[0]);
const progressPercent = computed(() => props.evaluation.total > 0 ? Math.min(100, Math.max(0, props.evaluation.completed / props.evaluation.total * 100)) : 0);
const adminStats = computed(() => [
    { label: 'Anggota organisasi', value: props.overview.members },
    { label: 'Sudah mendapat penilaian', value: props.overview.assessed },
    { label: 'Sudah memberikan penilaian', value: props.overview.raters },
    { label: 'Kriteria penilaian', value: props.overview.criteria },
]);
</script>
