<template>
    <DashboardLayout :title="reviewing ? 'Tinjau penilaian' : 'Form penilaian'">
        <template v-if="!reviewing">
            <Link
                href="/penilaian"
                class="inline-flex items-center gap-1.75 text-xs text-[#69809f] mb-5 [&_svg]:w-3.5 [&_svg]:h-3.5"
            ><ArrowLeft aria-hidden="true" />Kembali ke daftar anggota</Link>
            <PageHeading title="Berikan penilaian" description="Beri skor sesuai pengalamanmu bekerja bersama." />
            <section
                class="flex gap-3.75 items-center bg-white py-5.25 px-6 rounded-xl border border-line mb-5.5
                    [&_[data-ui=avatar]]:w-12.75 [&_[data-ui=avatar]]:h-12.75 [&_[data-ui=avatar]]:text-base
                    [&_[data-ui=avatar]]:rounded-[14px] [&_h2]:text-[17px] [&_p]:text-[13px] [&_p]:text-[#5d6f87]
                    [&_p]:mt-1.25 [&>[data-ui=pill]]:ml-auto max-[601px]:p-4.5 max-[601px]:gap-3 max-[601px]:mb-4.5
                    max-[601px]:[&_h2]:text-sm max-[601px]:[&_h2]:wrap-anywhere max-[601px]:[&_p]:text-[11px]
                    max-[601px]:[&>[data-ui=pill]]:hidden max-[601px]:[&_[data-ui=avatar]]:h-10.75
                    max-[601px]:[&_[data-ui=avatar]]:w-10.75 max-[601px]:[&_[data-ui=avatar]]:text-[13px]"
            >
                <MemberAvatar :name="target.nama" :seed="target.id_user" />
                <div>
                    <h2>{{ target.nama }}</h2>
                    <p>{{ target.role?.nama_role || 'Role belum ditetapkan' }} · {{ target.jabatan?.divisi || target.jabatan?.bidang || 'Penempatan belum ditetapkan' }} · {{ target.nim }}</p>
                </div>
                <span
                    data-ui="pill"
                    class="inline-flex items-center gap-1.25 rounded-[5px] py-1 px-2 bg-[#edf2f9] text-[#4b658a] text-[11px]
                        leading-[1.25] whitespace-nowrap [&_.mini-dot]:w-1 [&_.mini-dot]:h-1 [&_.mini-dot]:rounded-full
                        [&_.mini-dot]:bg-current"
                >Penilaian rekan kerja</span>
            </section>
            <ErrorSummary :errors="form.errors" />
            <form
                class="grid grid-cols-[minmax(0,1fr)_285px] gap-6.5 items-start max-[1191px]:grid-cols-[minmax(0,1fr)_250px]
                    max-[1191px]:gap-5 max-[1001px]:grid-cols-[minmax(0,1fr)_250px] max-[801px]:grid-cols-1
                    max-[801px]:[&>[data-ui=form-panel]]:order-1"
                :aria-busy="form.processing"
                @submit.prevent="openReview"
            >
                <section
                    data-ui="form-panel"
                    class="bg-white border border-line rounded-xl p-6.5 max-[801px]:p-6 max-[601px]:py-5.25 max-[601px]:px-4.25"
                >
                    <div
                        class="pb-6 border-b border-b-line [&_h2]:text-lg [&_p]:mt-2 [&_p]:text-sm [&_p]:text-muted
                            max-[601px]:[&_h2]:text-[17px] max-[601px]:[&_p]:text-[13px]"
                    >
                        <h2>Bagaimana pengalamanmu bekerja bersama?</h2>
                        <p>Pilih satu nilai untuk setiap kriteria, dari 1 (sangat buruk) hingga 5 (sangat baik). Tidak ada nilai yang dipilih otomatis.</p>
                    </div>
                    <fieldset
                        v-for="(criterion, index) in kriteria"
                        :key="criterion.id_kriteria"
                        class="border-0 border-b border-b-line py-6.5 px-0 m-0 min-w-0 last-of-type:border-b-0 last-of-type:pb-1.25
                            [&_legend]:float-left [&_legend]:w-full [&_legend]:font-display [&_legend]:text-[13px]
                            [&_legend]:font-[650] [&_legend]:mb-1.75 [&_p]:clear-both [&_p]:text-xs [&_p]:text-[#5d6f87] [&_p]:mb-4.25
                            max-[601px]:py-5.75 max-[601px]:px-0 max-[601px]:[&_legend]:text-[13px] max-[601px]:[&_p]:text-xs
                            max-[601px]:[&_p]:leading-[1.6]"
                    >
                        <legend>{{ index + 1 }}. {{ criterion.nama_kriteria }}</legend>
                        <p :id="'criterion-help-' + criterion.id_kriteria">Pilih skor sesuai pengalaman bekerja bersama.</p>
                        <div
                            class="grid grid-cols-5 gap-2 max-[1001px]:gap-1.25 max-[601px]:gap-1.25"
                            role="radiogroup"
                            :aria-label="criterion.nama_kriteria"
                            :aria-describedby="'criterion-help-' + criterion.id_kriteria"
                            :aria-invalid="Boolean(form.errors['nilai.' + criterion.id_kriteria])"
                        >
                            <label
                                v-for="(description, score) in scoreDescriptions"
                                :key="score"
                                class="relative text-center cursor-pointer min-w-0 [&_input]:absolute [&_input]:opacity-0 [&_input]:w-px
                                    [&_input]:h-px [&:hover_[data-ui=rating-face]]:bg-[#f0f5fd]
                                    [&:hover_[data-ui=rating-face]]:border-[#bdcde4] [&:hover_[data-ui=rating-face]]:-translate-y-0.5
                                    [&_input:checked+[data-ui=rating-face]]:bg-[#edf3fd] [&_input:checked+[data-ui=rating-face]]:border-2
                                    [&_input:checked+[data-ui=rating-face]]:border-[#214c87] [&_input:checked+[data-ui=rating-face]]:py-2
                                    [&_input:checked+[data-ui=rating-face]]:px-0.75
                                    [&_input:checked+[data-ui=rating-face]_strong]:text-[#163d79]
                                    [&_input:checked+[data-ui=rating-face]_small]:text-[#385d93]
                                    [&_input:focus-visible+[data-ui=rating-face]]:outline-3
                                    [&_input:focus-visible+[data-ui=rating-face]]:outline-solid
                                    [&_input:focus-visible+[data-ui=rating-face]]:outline-[#f4a15b]
                                    [&_input:focus-visible+[data-ui=rating-face]]:outline-offset-3
                                    [&_input:disabled+[data-ui=rating-face]]:opacity-60
                                    [&_input:disabled+[data-ui=rating-face]]:cursor-not-allowed"
                            >
                                <input
                                    :id="'score-' + criterion.id_kriteria + '-' + (score + 1)"
                                    v-model="form.nilai[criterion.id_kriteria]"
                                    type="radio"
                                    :name="'criterion-' + criterion.id_kriteria"
                                    :value="score + 1"
                                    :aria-label="(score + 1) + ', ' + description"
                                    :disabled="form.processing"
                                 />
                                <span
                                    data-ui="rating-face"
                                    class="flex flex-col items-center justify-center border border-[#e0e6ef] bg-white rounded-lg min-h-19 py-2.25
                                        px-1 transition-[background_.15s,border-color_.15s,translate_.15s] [&_strong]:font-display
                                        [&_strong]:text-[21px] [&_strong]:text-[#516480] [&_strong]:font-semibold [&_small]:text-[10px]
                                        [&_small]:text-[#5d6f87] [&_small]:mt-1.25 max-[1001px]:min-h-18 max-[1001px]:[&_small]:text-[9px]
                                        max-[801px]:[&_small]:text-[11px] max-[601px]:min-h-16.75 max-[601px]:rounded-[7px]
                                        max-[601px]:[&_strong]:text-[19px] max-[601px]:[&_small]:text-[8px]"
                                >
                                    <strong>{{ score + 1 }}</strong>
                                    <small>{{ description }}</small>
                                </span>
                            </label>
                        </div>
                        <p v-if="form.errors['nilai.' + criterion.id_kriteria]" class="mt-1.75 text-[#a52532] text-sm">{{ form.errors['nilai.' + criterion.id_kriteria] }}</p>
                    </fieldset>
                    <p
                        v-if="!kriteria.length"
                        class="bg-[#fff6eb] text-[#8b5e29] py-3.75 px-4.25 text-[13px] leading-[1.6] rounded-lg my-5.5 mx-0
                            max-[601px]:text-xs"
                        role="status"
                    >Kriteria penilaian belum tersedia. Hubungi Admin sebelum memberikan penilaian.</p>
                </section>
                <aside
                    class="sticky top-25.5 max-[801px]:static max-[801px]:order-2
                        max-[801px]:[&>[data-ui=summary]_[data-ui=summary-list]]:hidden
                        max-[801px]:[&_[data-ui=privacy-note]]:hidden"
                >
                    <section
                        data-ui="summary"
                        class="bg-white border border-line rounded-xl p-5.75 [&_h3]:mb-5 [&_h3]:text-sm max-[1191px]:p-5 max-[801px]:p-5
                            max-[801px]:grid max-[801px]:grid-cols-2 max-[801px]:gap-[10px_25px] max-[801px]:items-center
                            max-[801px]:[&_h3]:col-start-1 max-[801px]:[&_h3]:mb-0 max-[801px]:[&>[data-ui=progress-rail]]:col-start-1
                            max-[801px]:[&>[data-ui=btn]]:col-start-2 max-[801px]:[&>[data-ui=btn]]:row-[1/4] max-[601px]:block
                            max-[601px]:p-5 max-[601px]:[&_h3]:mb-3.25 max-[601px]:[&>[data-ui=btn]]:mt-4.5 [&_h2]:text-[15px]
                            [&_h2]:mb-5.5 max-[801px]:[&_h2]:col-start-1 max-[801px]:[&_h2]:m-0 max-[601px]:[&_h2]:mb-3.25"
                    >
                        <h2>Ringkasan jawaban</h2>
                        <div
                            class="flex justify-between text-xs text-muted mb-2.25 max-[801px]:col-start-1 max-[801px]:m-0 max-[601px]:mb-2.5"
                        >
                            <span>Kriteria terisi</span>
                            <strong>{{ answered }} dari {{ kriteria.length }}</strong>
                        </div>
                        <div
                            data-ui="progress-rail"
                            class="h-1.25 bg-[#e8edf5] rounded-[9px] overflow-hidden [&_span]:block [&_span]:h-full [&_span]:bg-[#3a659d]
                                [&_span]:rounded-[9px]"
                            role="progressbar"
                            aria-label="Kelengkapan jawaban"
                            aria-valuemin="0"
                            :aria-valuemax="kriteria.length || 1"
                            :aria-valuenow="answered"
                        >
                            <span :style="{ width: (kriteria.length ? answered / kriteria.length * 100 : 0) + '%' }"></span>
                        </div>
                        <div data-ui="summary-list"
                             class="py-3.75 px-0 mb-2">
                            <div
                                v-for="criterion in kriteria"
                                :key="criterion.id_kriteria"
                                class="flex justify-between items-center gap-2.5 my-3.5 mx-0 text-xs text-muted
                                    [&_[data-ui=value]]:text-[#214c87] [&_[data-ui=value]]:font-bold [&_[data-ui=unanswered]]:text-[11px]
                                    [&_[data-ui=unanswered]]:text-[#5d6f87]"
                            >
                                <span>{{ criterion.nama_kriteria }}</span>
                                <span v-if="Number.isInteger(form.nilai[criterion.id_kriteria])" data-ui="value"
                                                                                                 class="">{{ form.nilai[criterion.id_kriteria] }} / 5</span>
                                <span v-else data-ui="unanswered"
                                             class="">Belum diisi</span>
                            </div>
                        </div>
                        <button
                            type="submit"
                            data-ui="btn"
                            class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                                rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                                [&_svg]:w-4 bg-brand text-white hover:bg-[#173c7d] w-full max-[601px]:py-3 max-[601px]:px-3.5
                                max-[601px]:text-[11px] min-[601px]:text-[13px]"
                            :disabled="!complete || form.processing"
                        >Tinjau penilaian<ArrowRight aria-hidden="true" /></button>
                        <p
                            class="text-[11px] text-[#5d6f87] leading-[1.6] text-center mt-3 max-[801px]:col-span-2 max-[801px]:mt-0.75
                                max-[601px]:text-[11px]"
                        >Kamu masih bisa memeriksa jawaban sebelum mengirim.</p>
                    </section>
                    <div
                        data-ui="privacy-note"
                        class="flex gap-2.5 py-4.75 px-1 [&_svg]:w-4.25 [&_svg]:h-4.25 [&_svg]:text-[#7187a6] [&_svg]:mt-0.75
                            [&_strong]:text-xs [&_strong]:font-semibold [&_strong]:text-[#526987] [&_p]:text-xs [&_p]:text-[#5d6f87]
                            [&_p]:mt-1 [&_p]:leading-[1.6]"
                    >
                        <LockKeyhole aria-hidden="true" />
                        <div>
                            <strong>Satu kali, dengan penuh perhatian</strong>
                            <p>Penilaian yang sudah dikirim tidak dapat diubah. Hasil hanya dapat dilihat Admin.</p>
                        </div>
                    </div>
                </aside>
            </form>
        </template>
        <template v-else>
            <button
                ref="reviewBack"
                type="button"
                class="inline-flex items-center gap-1.75 text-xs text-[#69809f] mb-5 [&_svg]:w-3.5 [&_svg]:h-3.5"
                @click="reviewing = false"
            ><ArrowLeft aria-hidden="true" />Kembali mengisi penilaian</button>
            <section
                ref="reviewPanel"
                class="max-w-195 m-auto bg-white border border-line p-7.5 rounded-[14px] max-[601px]:py-5.75 max-[601px]:px-5
                    max-[601px]:[&_[data-ui=form-footer]]:flex-wrap max-[601px]:[&_[data-ui=form-footer]_[data-ui=btn]]:flex-1"
                tabindex="-1"
                aria-labelledby="review-title"
            >
                <h1 id="review-title" class="text-[27px] max-[601px]:text-2xl">Sudah sesuai dengan pengalamanmu?</h1>
                <p class="mt-3 mr-0 mb-6 ml-0 text-base text-muted">Periksa kembali masukan untuk <strong>{{ target.nama }}</strong> sebelum mengirim.</p>
                <section
                    class="flex gap-3.75 items-center bg-white py-5.25 px-6 rounded-xl border border-line mb-5.5
                        [&_[data-ui=avatar]]:w-12.75 [&_[data-ui=avatar]]:h-12.75 [&_[data-ui=avatar]]:text-base
                        [&_[data-ui=avatar]]:rounded-[14px] [&_h2]:text-[17px] [&_p]:text-[13px] [&_p]:text-[#5d6f87]
                        [&_p]:mt-1.25 [&>[data-ui=pill]]:ml-auto max-[601px]:p-4.5 max-[601px]:gap-3 max-[601px]:mb-4.5
                        max-[601px]:[&_h2]:text-sm max-[601px]:[&_h2]:wrap-anywhere max-[601px]:[&_p]:text-[11px]
                        max-[601px]:[&>[data-ui=pill]]:hidden max-[601px]:[&_[data-ui=avatar]]:h-10.75
                        max-[601px]:[&_[data-ui=avatar]]:w-10.75 max-[601px]:[&_[data-ui=avatar]]:text-[13px]"
                >
                    <MemberAvatar :name="target.nama" :seed="target.id_user" />
                    <div>
                        <h2>{{ target.nama }}</h2>
                        <p>{{ target.role?.nama_role }} · {{ target.jabatan?.divisi || target.jabatan?.bidang || 'Penempatan belum ditetapkan' }}</p>
                    </div>
                </section>
                <ErrorSummary :errors="form.errors" />
                <div
                    v-for="criterion in kriteria"
                    :key="criterion.id_kriteria"
                    class="flex justify-between gap-3.75 py-4.5 px-0 border-b border-b-line text-sm [&_strong]:text-[#315582]
                        [&_strong]:font-semibold max-[601px]:text-[13px] max-[601px]:items-center max-[601px]:[&_strong]:text-xs"
                >
                    <span>{{ criterion.nama_kriteria }}</span>
                    <strong>{{ form.nilai[criterion.id_kriteria] }} — {{ scoreDescriptions[form.nilai[criterion.id_kriteria] - 1] }}</strong>
                </div>
                <div
                    class="bg-[#fff6eb] text-[#8b5e29] py-3.75 px-4.25 text-[13px] leading-[1.6] rounded-lg my-5.5 mx-0
                        max-[601px]:text-xs"
                >Penilaian hanya dapat dikirim satu kali untuk anggota ini. Setelah dikirim, jawaban tidak dapat diubah. Pastikan seluruh skor sudah sesuai.</div>
                <div data-ui="form-footer"
                     class="flex items-center justify-between mt-6 gap-3">
                    <button
                        type="button"
                        data-ui="btn"
                        class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                            rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                            [&_svg]:w-4 border border-[#dce3ee] bg-white text-[#3d4c65] max-[601px]:py-3 max-[601px]:px-3.5
                            max-[601px]:text-[11px] min-[601px]:text-[13px]"
                        :disabled="form.processing"
                        @click="reviewing = false"
                    ><Pencil aria-hidden="true" />Ubah jawaban</button>
                    <button
                        type="button"
                        data-ui="btn"
                        class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                            rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                            [&_svg]:w-4 bg-brand text-white hover:bg-[#173c7d] max-[601px]:py-3 max-[601px]:px-3.5
                            max-[601px]:text-[11px] min-[601px]:text-[13px]"
                        :disabled="form.processing || !complete"
                        @click="submit"
                    >{{ form.processing ? 'Mengirim…' : 'Kirim penilaian' }}<ArrowRight aria-hidden="true" /></button>
                </div>
            </section>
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
