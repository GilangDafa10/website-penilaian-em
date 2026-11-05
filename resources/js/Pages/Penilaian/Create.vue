<template>
    <DashboardLayout :title="reviewing ? 'Tinjau penilaian' : 'Form penilaian'">
        <template v-if="!reviewing">
            <Link href="/penilaian" class="back-link"><ArrowLeft aria-hidden="true" />Kembali ke daftar anggota</Link>
            <PageHeading title="Berikan penilaian" description="Masukanmu membantu rekan satu tim bertumbuh." />
            <section class="target-banner"><MemberAvatar :name="target.nama" :seed="target.id_user" /><div><h2>{{ target.nama }}</h2><p>{{ target.role?.nama_role || 'Role belum ditetapkan' }} · {{ target.jabatan?.divisi || target.jabatan?.bidang || 'Penempatan belum ditetapkan' }} · {{ target.nim }}</p></div><span class="pill">Penilaian rekan kerja</span></section>
            <ErrorSummary :errors="form.errors" />
            <form class="assessment-grid" :aria-busy="form.processing" @submit.prevent="openReview">
                <section class="form-panel"><div class="form-intro"><h2>Bagaimana pengalamanmu bekerja bersama?</h2><p>Pilih satu nilai untuk setiap kriteria, dari 1 (sangat buruk) hingga 5 (sangat baik). Tidak ada nilai yang dipilih otomatis.</p></div>
                    <fieldset v-for="(criterion, index) in kriteria" :key="criterion.id_kriteria" class="criterion"><legend>{{ index + 1 }}. {{ criterion.nama_kriteria }}</legend><p :id="'criterion-help-' + criterion.id_kriteria">Pilih skor sesuai pengalaman bekerja bersama.</p><div class="rating-grid" role="radiogroup" :aria-label="criterion.nama_kriteria" :aria-describedby="'criterion-help-' + criterion.id_kriteria" :aria-invalid="Boolean(form.errors['nilai.' + criterion.id_kriteria])"><label v-for="(description, score) in scoreDescriptions" :key="score" class="rating-option"><input :id="'score-' + criterion.id_kriteria + '-' + (score + 1)" v-model="form.nilai[criterion.id_kriteria]" type="radio" :name="'criterion-' + criterion.id_kriteria" :value="score + 1" :aria-label="(score + 1) + ', ' + description" :disabled="form.processing" /><span class="rating-face"><strong>{{ score + 1 }}</strong><small>{{ description }}</small></span></label></div><p v-if="form.errors['nilai.' + criterion.id_kriteria]" class="field-error">{{ form.errors['nilai.' + criterion.id_kriteria] }}</p></fieldset>
                    <p v-if="!kriteria.length" class="review-warning" role="status">Kriteria penilaian belum tersedia. Hubungi Admin sebelum memberikan penilaian.</p>
                </section>
                <aside class="assessment-aside"><section class="summary"><h2>Ringkasan jawaban</h2><div class="summary-progress"><span>Kriteria terisi</span><strong>{{ answered }} dari {{ kriteria.length }}</strong></div><div class="progress-rail" role="progressbar" aria-label="Kelengkapan jawaban" aria-valuemin="0" :aria-valuemax="kriteria.length || 1" :aria-valuenow="answered"><span :style="{ width: (kriteria.length ? answered / kriteria.length * 100 : 0) + '%' }"></span></div><div class="summary-list"><div v-for="criterion in kriteria" :key="criterion.id_kriteria" class="summary-line"><span>{{ criterion.nama_kriteria }}</span><span v-if="Number.isInteger(form.nilai[criterion.id_kriteria])" class="value">{{ form.nilai[criterion.id_kriteria] }} / 5</span><span v-else class="unanswered">Belum diisi</span></div></div><button type="submit" class="btn primary full" :disabled="!complete || form.processing">Tinjau penilaian<ArrowRight aria-hidden="true" /></button><p class="summary-note">Kamu masih bisa memeriksa jawaban sebelum mengirim.</p></section><div class="privacy-note"><LockKeyhole aria-hidden="true" /><div><strong>Satu kali, dengan penuh perhatian</strong><p>Penilaian yang sudah dikirim tidak dapat diubah. Hasil hanya dapat dilihat Admin.</p></div></div></aside>
            </form>
        </template>
        <template v-else>
            <button ref="reviewBack" type="button" class="back-link" @click="reviewing = false"><ArrowLeft aria-hidden="true" />Kembali mengisi penilaian</button>
            <section ref="reviewPanel" class="review-panel" tabindex="-1" aria-labelledby="review-title"><h1 id="review-title" class="review-heading">Sudah sesuai dengan pengalamanmu?</h1><p class="review-copy">Periksa kembali masukan untuk <strong>{{ target.nama }}</strong> sebelum mengirim.</p><section class="target-banner"><MemberAvatar :name="target.nama" :seed="target.id_user" /><div><h2>{{ target.nama }}</h2><p>{{ target.role?.nama_role }} · {{ target.jabatan?.divisi || target.jabatan?.bidang || 'Penempatan belum ditetapkan' }}</p></div></section><ErrorSummary :errors="form.errors" /><div v-for="criterion in kriteria" :key="criterion.id_kriteria" class="review-row"><span>{{ criterion.nama_kriteria }}</span><strong>{{ form.nilai[criterion.id_kriteria] }} — {{ scoreDescriptions[form.nilai[criterion.id_kriteria] - 1] }}</strong></div><div class="review-warning">Penilaian hanya dapat dikirim satu kali untuk anggota ini. Setelah dikirim, jawaban tidak dapat diubah. Pastikan seluruh skor sudah sesuai.</div><div class="form-footer"><button type="button" class="btn secondary" :disabled="form.processing" @click="reviewing = false"><Pencil aria-hidden="true" />Ubah jawaban</button><button type="button" class="btn primary" :disabled="form.processing || !complete" @click="submit">{{ form.processing ? 'Mengirim…' : 'Kirim penilaian' }}<ArrowRight aria-hidden="true" /></button></div></section>
        </template>
    </DashboardLayout>
</template>
<script setup>
import { computed, nextTick, ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, LockKeyhole, Pencil } from 'lucide-vue-next';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import PageHeading from '@/Components/PageHeading.vue';
import MemberAvatar from '@/Components/MemberAvatar.vue';
import ErrorSummary from '@/Components/ErrorSummary.vue';
import { hasCompleteScores, scoreDescriptions } from '@/lib/workspace';
const props = defineProps({ target: Object, kriteria: { type: Array, default: () => [] } });
const form = useForm({ nim_dinilai: props.target.nim, nilai: Object.fromEntries(props.kriteria.map(criterion => [criterion.id_kriteria, null])) });
const reviewing = ref(false), reviewPanel = ref(null), reviewBack = ref(null);
const answered = computed(() => props.kriteria.filter(criterion => Number.isInteger(form.nilai[criterion.id_kriteria])).length);
const complete = computed(() => hasCompleteScores(props.kriteria, form.nilai));
async function openReview() { if (!complete.value || form.processing) return; reviewing.value = true; await nextTick(); window.scrollTo({ top: 0, behavior: 'instant' }); reviewPanel.value?.focus({ preventScroll: true }); }
function submit() { if (!reviewing.value || !complete.value || form.processing) return; form.post('/penilaian', { preserveScroll: true }); }
</script>
