<template>
    <Teleport to="body">
        <dialog
            ref="dialog"
            class="w-[min(680px,calc(100vw_-_48px))] max-w-none max-h-[calc(100dvh_-_48px)] m-auto p-0 border border-line
                rounded-2xl bg-white text-ink shadow-[0_20px_65px_#011b5433] overflow-hidden open:flex open:flex-col
                open:animate-[member-dialog-enter_180ms_ease-out] backdrop:bg-[#00183f80]
                [&.is-discarding]:w-[min(470px,calc(100vw_-_32px))] max-[601px]:w-full max-[601px]:h-dvh
                max-[601px]:max-h-dvh max-[601px]:max-w-full max-[601px]:m-0 max-[601px]:border-0 max-[601px]:rounded-none
                max-[601px]:[&.is-discarding]:w-full max-[601px]:[&.is-discarding]:h-dvh max-[601px]:[&.is-discarding]:m-0"
            :class="{ 'is-discarding': confirmingClose }"
            :role="confirmingClose ? 'alertdialog' : 'dialog'"
            :aria-labelledby="confirmingClose ? 'discard-member-title' : 'create-member-title'"
            :aria-describedby="confirmingClose ? 'discard-member-description' : 'create-member-description'"
            :aria-busy="form.processing"
            @cancel.prevent="onEscape"
            @click="onBackdropClick"
            @keydown="onKeydown"
        >
            <template v-if="confirmingClose">
                <section
                    class="p-7 [&_h2]:text-[21px] [&_p]:mt-3 [&_p]:text-base [&_p]:text-muted [&_p]:leading-[1.6] max-[601px]:my-auto
                        max-[601px]:mx-0 max-[601px]:py-6.5 max-[601px]:px-5.5"
                >
                    <h2 id="discard-member-title">Buang isian anggota?</h2>
                    <p id="discard-member-description">Data yang sudah diisi belum disimpan. Kamu bisa melanjutkan pengisian atau membuangnya.</p>
                    <div
                        class="flex justify-end gap-3 flex-wrap mt-6.5 max-[601px]:[&_[data-ui=btn]]:flex-1
                            max-[601px]:[&_[data-ui=btn]]:whitespace-normal"
                    >
                        <button
                            ref="continueButton"
                            type="button"
                            data-ui="btn"
                            class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                                rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                                [&_svg]:w-4 border border-[#dce3ee] bg-white text-[#3d4c65] max-[601px]:py-3 max-[601px]:px-3.5
                                max-[601px]:text-[11px] min-[601px]:text-[13px]"
                            @click="continueEditing"
                        >Lanjut mengisi</button>
                        <button
                            type="button"
                            data-ui="btn"
                            class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                                rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                                [&_svg]:w-4 max-[601px]:py-3 max-[601px]:px-3.5 max-[601px]:text-[11px] min-[601px]:text-[13px]
                                bg-[#b42332] text-white hover:bg-[#941d29]"
                            @click="discard"
                        >Buang isian</button>
                    </div>
                </section>
            </template>
            <div v-show="!confirmingClose" class="flex flex-col min-h-0 flex-1">
                <header
                    class="flex items-start justify-between gap-5 pt-6.25 pr-7 pb-5.25 pl-7 border-b border-b-line shrink-0
                        [&_h2]:text-[21px] [&_p]:text-muted [&_p]:text-[15px] [&_p]:mt-1.75 [&_p]:leading-[1.6]
                        [&_[data-ui=icon-button]]:shrink-0 [&_[data-ui=icon-button]]:-mt-1.5 [&_[data-ui=icon-button]]:-mr-2
                        [&_[data-ui=icon-button]]:mb-0 [&_[data-ui=icon-button]]:ml-0
                        max-[601px]:pt-[calc(20px_+_env(safe-area-inset-top,0px))] max-[601px]:px-5 max-[601px]:pb-4.5
                        max-[601px]:[&_h2]:text-xl max-[601px]:[&_p]:text-sm"
                >
                    <div>
                        <h2 id="create-member-title">{{ user ? 'Ubah anggota' : 'Tambah anggota' }}</h2>
                        <p id="create-member-description">{{ user ? 'Perbarui akun ' + user.nama + ' dan penempatannya.' : 'Siapkan akun dan penempatan anggota organisasi.' }}</p>
                    </div>
                    <button
                        type="button"
                        data-ui="icon-button"
                        class="w-9.5 h-10.5 bg-transparent grid place-items-center text-[#536179] rounded-lg hover:bg-[#f0f3f9]"
                        :aria-label="user ? 'Tutup ubah anggota' : 'Tutup tambah anggota'"
                        :disabled="form.processing"
                        @click="requestClose"
                    >
                        <X aria-hidden="true" />
                    </button>
                </header>
                <form class="flex flex-col min-h-0 flex-1" novalidate :aria-busy="form.processing" @submit.prevent="submit">
                    <div
                        class="flex-1 py-6.25 px-7 overflow-y-auto overscroll-contain min-h-0 [scrollbar-color:#aabbd4_#f1f4f9]
                            [scrollbar-width:thin] max-[601px]:py-5.5 max-[601px]:px-5"
                    >
                        <ErrorSummary :errors="form.errors" />
                        <UserFields :key="formSession" ref="userFields" :form="form" :roles="roles" :jabatans="jabatans" :editing="Boolean(user)" id-prefix="new-user" />
                        <p v-if="user" class="text-sm text-muted mt-2.25 leading-[1.6]">Kosongkan password jika tidak ingin menggantinya.</p>
                    </div>
                    <footer
                        class="flex justify-end gap-3 py-4.75 px-7 border-t border-t-line bg-white shrink-0 max-[601px]:pt-4
                            max-[601px]:pr-5 max-[601px]:pb-[calc(16px_+_env(safe-area-inset-bottom,0px))] max-[601px]:pl-5
                            max-[601px]:[&_[data-ui=btn]]:flex-1"
                    >
                        <button
                            type="button"
                            data-ui="btn"
                            class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                                rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                                [&_svg]:w-4 border border-[#dce3ee] bg-white text-[#3d4c65] max-[601px]:py-3 max-[601px]:px-3.5
                                max-[601px]:text-[11px] min-[601px]:text-[13px]"
                            :disabled="form.processing"
                            @click="requestClose"
                        >Batal</button>
                        <button
                            type="submit"
                            data-ui="btn"
                            class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                                rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                                [&_svg]:w-4 bg-brand text-white hover:bg-[#173c7d] max-[601px]:py-3 max-[601px]:px-3.5
                                max-[601px]:text-[11px] min-[601px]:text-[13px]"
                            :disabled="form.processing"
                        >{{ form.processing ? 'Menyimpan…' : user ? 'Simpan perubahan' : 'Simpan anggota' }}</button>
                    </footer>
                </form>
            </div>
        </dialog>
    </Teleport>
</template>

<script setup>
import { nextTick, onBeforeUnmount, ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { X } from 'lucide-vue-next';
import ErrorSummary from '@/Components/ErrorSummary.vue';
import UserFields from '@/Components/UserFields.vue';

const props = defineProps({
    show: Boolean,
    user: { type: Object, default: null },
    roles: { type: Array, default: () => [] },
    jabatans: { type: Array, default: () => [] },
    context: { type: Object, default: () => ({}) },
});
const emit = defineEmits(['close', 'saved']);
const dialog = ref(null), confirmingClose = ref(false), continueButton = ref(null);
const form = useForm({ nama: '', nim: '', password: '', role_id: '', id_jabatan: null });
const userFields = ref(null);
const formSession = ref(0);
let returnFocus, previousOverflow = '', scrollLocked = false;

function restorePage() {
    if (!scrollLocked) return;
    document.body.style.overflow = previousOverflow;
    scrollLocked = false;
}
function focusName() {
    dialog.value?.querySelector('#new-user-nama')?.focus({ preventScroll: true });
}
watch(() => props.show, async show => {
    if (show) {
        returnFocus = document.activeElement;
        formSession.value++;
        form.defaults({
            nama: props.user?.nama ?? '', nim: props.user?.nim ?? '', password: '',
            role_id: props.user?.role_id ?? '', id_jabatan: props.user?.id_jabatan ?? null,
        });
        form.reset();
        form.clearErrors();
        confirmingClose.value = false;
        await nextTick();
        if (!props.show || !dialog.value) return;
        previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        scrollLocked = true;
        dialog.value.showModal();
        focusName();
    } else if (scrollLocked || dialog.value?.open) {
        dialog.value?.close();
        restorePage();
        form.reset();
        form.clearErrors();
        confirmingClose.value = false;
        await nextTick();
        const target = returnFocus?.isConnected && returnFocus !== document.body
            ? returnFocus : document.getElementById('add-member-button');
        target?.focus({ preventScroll: true });
    }
}, { immediate: true });

async function requestClose() {
    if (form.processing) return;
    if (!form.isDirty) { emit('close'); return; }
    confirmingClose.value = true;
    await nextTick();
    continueButton.value?.focus();
}
async function continueEditing() {
    confirmingClose.value = false;
    await nextTick();
    focusName();
}
function discard() { form.reset(); form.clearErrors(); emit('close'); }
function onEscape() {
    if (form.processing) return;
    if (confirmingClose.value) continueEditing();
    else requestClose();
}
function onBackdropClick(event) {
    if (event.target !== dialog.value) return;
    const rect = dialog.value.getBoundingClientRect();
    if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) requestClose();
}
function onKeydown(event) {
    if (event.key !== 'Tab') return;
    const controls = [...dialog.value.querySelectorAll('button:not([disabled]), input:not([disabled]), select:not([disabled]), [href]')]
        .filter(element => element.getClientRects().length);
    if (!controls.length) { event.preventDefault(); dialog.value.focus(); return; }
    if (event.shiftKey && document.activeElement === controls[0]) {
        event.preventDefault();
        controls.at(-1).focus();
    } else if (!event.shiftKey && document.activeElement === controls.at(-1)) {
        event.preventDefault();
        controls[0].focus();
    }
}
function submit() {
    if (form.processing || !userFields.value?.validatePlacement()) return;
    form.transform(data => ({ ...data, return_context: props.context })).submit(
        props.user ? 'put' : 'post', props.user ? '/usercontrol/' + props.user.id_user : '/usercontrol', {
            preserveState: true,
            preserveScroll: true,
            errorBag: props.user ? 'editUser' : 'createUser',
            onSuccess: () => { form.reset(); form.clearErrors(); emit('saved'); },
        });
}
onBeforeUnmount(() => { dialog.value?.close(); restorePage(); });
</script>
