<template>
    <DashboardLayout title="Dashboard">
        <PageHeading
            title="Dashboard"
            :description="isAdmin ? 'Dengarkan tim, temukan ruang untuk berkembang.' : 'Ruang kecil untuk dampak yang lebih besar.'"
         />
        <template v-if="isAdmin">
            <section
                class="flex justify-between items-center gap-6 bg-white border border-line py-7 px-7.5 rounded-[14px] mb-6.5
                    [&_p]:text-sm [&_p]:text-muted [&_p]:mt-2.5 [&_p]:mr-0 [&_p]:mb-5 [&_p]:ml-0 [&_p]:max-w-135
                    [&_h2]:text-3xl max-[801px]:p-6.25 max-[601px]:py-6.25 max-[601px]:px-5.5 max-[601px]:[&_h2]:text-[28px]
                    max-[601px]:[&_p]:text-sm"
            >
                <div>
                    <h2>Gambaran tim,<br />dalam satu ruang.</h2>
                    <p>Pahami masukan yang terkumpul, periksa penempatan anggota, dan bantu organisasi bergerak lebih baik.</p>
                    <Link
                        href="/hasilnilai"
                        data-ui="btn"
                        class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                            rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                            [&_svg]:w-4 bg-brand text-white hover:bg-[#173c7d] max-[601px]:py-3 max-[601px]:px-3.5
                            max-[601px]:text-[11px] min-[601px]:text-[13px]"
                    >Jelajahi hasil penilaian<ArrowRight aria-hidden="true" /></Link>
                </div>
                <ShieldCheck
                    class="w-25 h-25 text-[#c3d3ec] my-5 mx-6.25 stroke-1 max-[801px]:w-17.5 max-[801px]:h-17.5 max-[801px]:m-2.5
                        max-[601px]:hidden"
                    aria-hidden="true"
                 />
            </section>
            <div
                class="flex gap-8.5 items-center py-5.25 px-6.25 bg-white border border-line rounded-xl mb-6 [&>div]:flex
                    [&>div]:gap-2.75 [&>div]:items-baseline [&_strong]:font-display [&_strong]:text-[#163967]
                    [&_strong]:text-2xl [&_strong]:tracking-[-.6px] [&_span]:text-[13px] [&_span]:text-[#5d6f87]
                    [&_[data-ui=pill]]:ml-auto [&_[data-ui=pill]]:text-[11px] max-[801px]:gap-6
                    max-[801px]:[&_[data-ui=pill]]:hidden max-[601px]:p-4.5 max-[601px]:gap-4 max-[601px]:justify-between
                    max-[601px]:[&>div]:block max-[601px]:[&_strong]:block max-[601px]:[&_strong]:text-[21px]
                    max-[601px]:[&_span]:text-[11px] max-[601px]:[&_[data-ui=pill]]:hidden"
            >
                <div>
                    <strong>{{ overview.assessed }}</strong>
                    <span>anggota pada rekap</span>
                </div>
                <div>
                    <strong>{{ overview.criteria }}</strong>
                    <span>kriteria penilaian</span>
                </div>
                <div>
                    <strong>{{ overview.raters }}</strong>
                    <span>anggota sudah menilai</span>
                </div>
                <span
                    data-ui="pill"
                    class="inline-flex items-center gap-1.25 rounded-[5px] py-1 px-2 bg-[#edf2f9] text-[#4b658a] text-[11px]
                        leading-[1.25] whitespace-nowrap [&_.mini-dot]:w-1 [&_.mini-dot]:h-1 [&_.mini-dot]:rounded-full
                        [&_.mini-dot]:bg-current"
                >Hanya Admin</span>
            </div>
            <div
                class="grid grid-cols-[minmax(0,1fr)_285px] gap-6.25 max-[1191px]:grid-cols-1
                    max-[1191px]:[&>[data-ui=guide]]:hidden max-[601px]:gap-5"
            >
                <section>
                    <div
                        class="flex justify-between items-center gap-4 mb-4.25 [&_h2]:flex [&_h2]:items-center [&_h2]:gap-2.25
                            [&_h2_[data-ui=pill]]:font-sans [&_h2_[data-ui=pill]]:tracking-[0] [&>a]:text-[#335b8c] [&>a]:text-xs
                            [&>a]:font-semibold [&>a]:flex [&>a]:items-center [&>a]:gap-1.25 [&>a_svg]:w-3.5 [&>a_svg]:h-3.5
                            max-[601px]:mb-3.75 max-[601px]:[&_h2]:text-[17px] max-[601px]:[&>a]:text-[11px]"
                    >
                        <h2>Ringkasan hasil anggota</h2>
                        <Link href="/hasilnilai">Buka rekap<ArrowRight aria-hidden="true" /></Link>
                    </div>
                    <ResultTable :rows="reportPreview" :criteria="kriterias" compact />
                </section>
                <section data-ui="guide"
                         class="py-5.25 px-5.5 bg-white border border-line rounded-xl">
                    <div
                        class="flex items-center gap-2.25 mb-5.25 [&>span]:grid [&>span]:place-items-center [&>span]:rounded-[7px]
                            [&>span]:bg-[#eef3fb] [&>span]:text-[#45699a] [&>span]:h-7.25 [&>span]:w-7.25 [&_svg]:w-4 [&_svg]:h-4
                            [&_h3]:text-sm [&_h2]:text-sm"
                    >
                        <span>
                            <ShieldCheck aria-hidden="true" />
                        </span>
                        <h2>Catatan untuk Admin</h2>
                    </div>
                    <p class="text-sm text-muted">Gunakan angka sebagai awal percakapan, bukan satu-satunya kesimpulan.</p>
                    <div
                        data-ui="privacy-note"
                        class="flex gap-2.5 py-4.75 px-1 [&_svg]:w-4.25 [&_svg]:h-4.25 [&_svg]:text-[#7187a6] [&_svg]:mt-0.75
                            [&_strong]:text-xs [&_strong]:font-semibold [&_strong]:text-[#526987] [&_p]:text-xs [&_p]:text-[#5d6f87]
                            [&_p]:mt-1 [&_p]:leading-[1.6]"
                    >
                        <Users aria-hidden="true" />
                        <div>
                            <strong>{{ overview.members }} anggota organisasi</strong>
                            <p>{{ overview.unassigned ? overview.unassigned + ' anggota belum memiliki jabatan. Periksa penempatannya sebelum penilaian.' : 'Periksa role, bidang, dan divisi agar hak penilaian sesuai.' }}</p>
                        </div>
                    </div>
                    <div
                        data-ui="privacy-note"
                        class="flex gap-2.5 py-4.75 px-1 [&_svg]:w-4.25 [&_svg]:h-4.25 [&_svg]:text-[#7187a6] [&_svg]:mt-0.75
                            [&_strong]:text-xs [&_strong]:font-semibold [&_strong]:text-[#526987] [&_p]:text-xs [&_p]:text-[#5d6f87]
                            [&_p]:mt-1 [&_p]:leading-[1.6]"
                    >
                        <ClipboardList aria-hidden="true" />
                        <div>
                            <strong>Perhatikan jumlah penilai</strong>
                            <p>Jumlah masukan memberi konteks saat membaca rata-rata.</p>
                        </div>
                    </div>
                    <Link
                        href="/usercontrol"
                        data-ui="btn"
                        class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                            rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                            [&_svg]:w-4 border border-[#dce3ee] bg-white text-[#3d4c65] w-full max-[601px]:py-3 max-[601px]:px-3.5
                            max-[601px]:text-[11px] min-[601px]:text-[13px]"
                    >Kelola anggota<ArrowRight aria-hidden="true" /></Link>
                </section>
            </div>
        </template>
        <template v-else>
            <section
                class="grid grid-cols-[minmax(0,1.35fr)_minmax(280px,.85fr)] border border-[#dce4f0] rounded-[17px]
                    overflow-hidden bg-white mb-7.5 shadow-[0_6px_22px_#193b7503] min-[1600px]:mb-9
                    max-[801px]:grid-cols-[minmax(0,1.3fr)_minmax(230px,.8fr)] max-[601px]:grid-cols-1 max-[601px]:mb-6.5
                    max-[601px]:rounded-[13px]"
            >
                <div
                    class="pt-8.75 pr-8.5 pb-8 pl-8.5 relative [&_h2]:text-[35px] [&_h2]:max-w-127.5 [&_h2]:leading-[1.32]
                        [&_h2]:mb-4 [&_h2_span]:text-[#28508a] [&_p]:max-w-117.5 [&_p]:text-[15px] [&_p]:text-[#69768b]
                        [&_p]:mb-5.75 min-[1600px]:[&_h2]:text-[41px] min-[1600px]:p-10 max-[1191px]:p-7.25
                        max-[1191px]:[&_h2]:text-[29px] max-[1001px]:[&_h2]:text-[31px] max-[801px]:p-6.25
                        max-[801px]:[&_h2]:text-[28px] max-[801px]:[&_p]:text-sm max-[601px]:py-6.5 max-[601px]:px-6
                        max-[601px]:[&_h2]:text-3xl max-[601px]:[&_h2]:tracking-[-1px] max-[601px]:[&_h2]:mb-3.25
                        max-[601px]:[&_p]:text-sm max-[601px]:[&_p]:leading-[1.7] max-[601px]:[&_p]:max-w-full
                        max-[601px]:[&_p]:mb-5"
                >
                    <div
                        class="flex items-center gap-1.75 text-muted text-[13px] mb-4.5 [&_[data-ui=sun-icon]]:text-[#be761f]
                            [&_[data-ui=sun-icon]]:w-4.25 [&_[data-ui=sun-icon]]:h-4.25 max-[601px]:text-xs max-[601px]:mb-3.5
                            min-[601px]:text-sm"
                    ><Sun data-ui="sun-icon"
                          class="" aria-hidden="true" />Halo, {{ firstName }}. Senang bertemu lagi!</div>
                    <h2>Setiap masukan,<br /><span>membantu kita tumbuh.</span></h2>
                    <p v-if="evaluation.remaining">Masih ada <strong>{{ evaluation.remaining }} anggota</strong> yang bisa kamu nilai. Luangkan sedikit waktu untuk mengapresiasi dan membantu rekanmu berkembang.</p>
                    <p v-else-if="evaluation.total">Terima kasih. Kamu sudah memberikan masukan untuk seluruh anggota dalam daftar.</p>
                    <p v-else>Daftar penilaian mengikuti role dan penempatan akunmu. Hubungi Admin jika informasi akun belum sesuai.</p>
                    <div
                        data-ui="welcome-actions"
                        class="flex items-center gap-3.75 max-[1191px]:gap-2.5 max-[801px]:[&>[data-ui=text-action]]:hidden
                            max-[601px]:[&_[data-ui=btn]]:text-[11px]"
                    >
                        <Link
                            v-if="nextTarget"
                            :href="'/penilaian/create/' + encodeURIComponent(nextTarget.nim)"
                            data-ui="btn"
                            class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                                rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                                [&_svg]:w-4 bg-accent text-[#102744] shadow-[0_4px_10px_#ce6a1410] hover:bg-[#ff963f] max-[601px]:py-3
                                max-[601px]:px-3.5 max-[601px]:text-[11px] min-[601px]:text-[13px]"
                        >Mulai penilaian berikutnya<ArrowRight aria-hidden="true" /></Link>
                        <Link
                            v-else-if="canEvaluate"
                            href="/penilaian"
                            data-ui="btn"
                            class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                                rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                                [&_svg]:w-4 bg-accent text-[#102744] shadow-[0_4px_10px_#ce6a1410] hover:bg-[#ff963f] max-[601px]:py-3
                                max-[601px]:px-3.5 max-[601px]:text-[11px] min-[601px]:text-[13px]"
                        >{{ evaluation.total ? 'Lihat penilaian selesai' : 'Buka daftar penilaian' }}<ArrowRight aria-hidden="true" /></Link>
                        <Link
                            v-else
                            href="/profil"
                            data-ui="btn"
                            class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                                rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                                [&_svg]:w-4 bg-accent text-[#102744] shadow-[0_4px_10px_#ce6a1410] hover:bg-[#ff963f] max-[601px]:py-3
                                max-[601px]:px-3.5 max-[601px]:text-[11px] min-[601px]:text-[13px]"
                        >Periksa profil<ArrowRight aria-hidden="true" /></Link>
                        <Link
                            href="/panduan"
                            data-ui="text-action"
                            class="text-xs text-[#67758c] inline-flex gap-1.5 items-center [&_svg]:h-3.5 [&_svg]:w-3.5
                                max-[1191px]:text-[11px]"
                        >Lihat panduan<ChevronRight aria-hidden="true" /></Link>
                    </div>
                </div>
                <div
                    class="bg-[#edf2fa] py-8.5 px-7.5 flex flex-col justify-center relative [&:before]:hidden min-[1600px]:p-10
                        max-[1191px]:py-7.25 max-[1191px]:px-6 max-[801px]:py-6.5 max-[801px]:px-5 max-[601px]:py-5.5
                        max-[601px]:px-6 max-[601px]:block max-[601px]:[&:before]:hidden"
                >
                    <div
                        class="flex items-center justify-between text-[13px] text-[#50627f] mb-5 [&_[data-ui=pill]]:text-[11px]
                            [&_[data-ui=pill]]:bg-white max-[601px]:mb-1.25"
                    >
                        <span>Langkahmu sejauh ini</span>
                        <span
                            data-ui="pill"
                            class="inline-flex items-center gap-1.25 rounded-[5px] py-1 px-2 bg-[#edf2f9] text-[#4b658a] text-[11px]
                                leading-[1.25] whitespace-nowrap [&_.mini-dot]:w-1 [&_.mini-dot]:h-1 [&_.mini-dot]:rounded-full
                                [&_.mini-dot]:bg-current"
                        >Progres pribadi</span>
                    </div>
                    <div
                        class="font-display flex items-baseline gap-1.5 text-brand [&_strong]:text-[45px] [&_strong]:tracking-[-2px]
                            [&_strong]:font-bold [&_span]:text-xl [&_span]:text-[#5d6f87] max-[801px]:[&_strong]:text-[38px]
                            max-[601px]:inline-flex max-[601px]:[&_strong]:text-[33px] max-[601px]:[&_strong]:tracking-[-1px]
                            max-[601px]:[&_span]:text-[17px]"
                    >
                        <strong>{{ evaluation.completed }}</strong>
                        <span>/ {{ evaluation.total }}</span>
                    </div>
                    <p
                        class="text-[13px] text-[#5d6f87] mt-0.75 max-[601px]:inline max-[601px]:ml-3 max-[601px]:text-xs
                            min-[601px]:text-sm"
                    >anggota sudah kamu nilai</p>
                    <template v-if="targets.length">
                        <div
                            class="grid grid-cols-[repeat(var(--segments,8),minmax(0,1fr))] gap-1.25 mt-6 max-[601px]:mt-3.75
                                max-[601px]:h-1.75"
                            :style="{ '--segments': visibleTrack.length }"
                            role="progressbar"
                            aria-label="Progres penilaian anggota"
                            :aria-valuemin="0"
                            :aria-valuemax="evaluation.total"
                            :aria-valuenow="evaluation.completed"
                        >
                            <span
                                v-for="target in visibleTrack"
                                :key="target.id_user"
                                class="h-2.25 bg-[#d6dfed] rounded-[3px] [&.done]:bg-[#3766a6] max-[601px]:h-1.75"
                                :class="{ done: target.sudah_dinilai }"
                                :title="target.nama + ': ' + (target.sudah_dinilai ? 'selesai' : 'belum dinilai')"
                            ></span>
                        </div>
                        <div
                            class="grid grid-cols-[repeat(var(--segments,8),minmax(0,1fr))] gap-1.25 mt-2 text-center text-[9px]
                                text-[#5d6f87] font-display [&_.done]:text-[#345580] [&_.done]:font-bold max-[601px]:mt-1.75"
                            :style="{ '--segments': visibleTrack.length }"
                            aria-hidden="true"
                        >
                            <span v-for="target in visibleTrack" :key="target.id_user" :class="{ done: target.sudah_dinilai }">{{ initials(target.nama) }}</span>
                        </div>
                        <p v-if="targets.length > visibleTrack.length" class="text-xs mt-2.5 text-[#5d6f87]">Menampilkan {{ visibleTrack.length }} dari {{ targets.length }} anggota.</p>
                        <div
                            class="mt-5 flex items-center gap-1.75 text-xs text-[#55708e] [&_svg]:h-3.5 [&_svg]:w-3.5 [&_svg]:text-[#397763]
                                max-[601px]:mt-3.5"
                        ><CircleCheck aria-hidden="true" />{{ evaluation.remaining ? 'Satu penilaian, satu langkah lebih baik.' : 'Semua selesai. Kontribusimu berarti.' }}</div>
                    </template>
                    <p v-else class="mt-5 leading-[1.7] text-sm text-[#5d6f87]">Belum ada target yang tersedia. Periksa role dan penempatanmu bersama Admin.</p>
                </div>
            </section>
            <div
                class="grid grid-cols-[minmax(0,1fr)_290px] gap-6.75 max-[1191px]:grid-cols-[minmax(0,1fr)_260px]
                    max-[1191px]:gap-5 max-[1001px]:grid-cols-[minmax(0,1fr)_260px] max-[801px]:grid-cols-1"
            >
                <section>
                    <div
                        class="flex justify-between items-center gap-4 mb-4.25 [&_h2]:flex [&_h2]:items-center [&_h2]:gap-2.25
                            [&_h2_[data-ui=pill]]:font-sans [&_h2_[data-ui=pill]]:tracking-[0] [&>a]:text-[#335b8c] [&>a]:text-xs
                            [&>a]:font-semibold [&>a]:flex [&>a]:items-center [&>a]:gap-1.25 [&>a_svg]:w-3.5 [&>a_svg]:h-3.5
                            max-[601px]:mb-3.75 max-[601px]:[&_h2]:text-[17px] max-[601px]:[&>a]:text-[11px]"
                    >
                        <h2>Selanjutnya untukmu<span
                                data-ui="pill"
                                class="inline-flex items-center gap-1.25 rounded-[5px] py-1 px-2 bg-[#edf2f9] text-[#4b658a] text-[11px]
                                    leading-[1.25] whitespace-nowrap [&_.mini-dot]:w-1 [&_.mini-dot]:h-1 [&_.mini-dot]:rounded-full
                                    [&_.mini-dot]:bg-current"
                            >{{ evaluation.remaining }} tersisa</span></h2>
                        <Link v-if="canEvaluate" href="/penilaian">Lihat semua<ArrowRight aria-hidden="true" /></Link>
                    </div>
                    <div class="bg-white border border-line rounded-xl overflow-hidden">
                        <MemberRow v-for="target in pending.slice(0, 4)" :key="target.id_user" :target="target" />
                        <div
                            v-if="!pending.length"
                            class="text-center py-13.75 px-5 text-[#70819b] [&_svg]:h-8.75 [&_svg]:w-8.75 [&_svg]:mb-3.5 [&_h3]:mb-2
                                [&_h3]:text-[#3e5475] [&_p]:text-sm"
                        >
                            <CircleCheck v-if="evaluation.total" aria-hidden="true" />
                            <Users v-else aria-hidden="true" />
                            <h3>{{ evaluation.total ? 'Semua sudah mendapat masukanmu.' : 'Belum ada anggota yang dapat dinilai.' }}</h3>
                            <p>{{ evaluation.total ? 'Terima kasih sudah berkontribusi untuk tim.' : 'Hubungi Admin untuk memeriksa penempatan akunmu.' }}</p>
                        </div>
                    </div>
                </section>
                <EvaluationGuide />
            </div>
        </template>
    </DashboardLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Sun, ArrowRight, ChevronRight, CircleCheck, Users, ClipboardList, ShieldCheck } from 'lucide-vue-next';
import DashboardLayout from '@/Pages/Layouts/LayoutDashboard.vue';
import PageHeading from '@/Components/PageHeading.vue';
import MemberRow from '@/Components/MemberRow.vue';
import EvaluationGuide from '@/Components/EvaluationGuide.vue';
import ResultTable from '@/Components/ResultTable.vue';
import { initials } from '@/lib/workspace';
const props = defineProps({ targets: { type: Array, default: () => [] }, evaluation: { type: Object, default: () => ({ total: 0, completed: 0, remaining: 0 }) }, overview: { type: Object, default: () => ({ members: 0, assessed: 0, raters: 0, criteria: 0, unassigned: 0 }) }, reportPreview: { type: Array, default: () => [] }, kriterias: { type: Array, default: () => [] } });
const page = usePage();
const user = computed(() => page.props.auth?.user);
const firstName = computed(() => user.value?.nama?.trim().split(/\s+/u)[0] || 'rekan');
const isAdmin = computed(() => user.value?.role?.nama_role === 'Admin');
const canEvaluate = computed(() => ['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff'].includes(user.value?.role?.nama_role));
const pending = computed(() => props.targets.filter(target => !target.sudah_dinilai));
const nextTarget = computed(() => pending.value[0]);
const visibleTrack = computed(() => props.targets.slice(0, 12));
</script>
