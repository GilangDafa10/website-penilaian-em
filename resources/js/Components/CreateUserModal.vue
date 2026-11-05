<template>
    <Teleport to="body">
        <dialog
            ref="dialog"
            class="member-create-dialog"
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
                <section class="member-discard">
                    <h2 id="discard-member-title">Buang isian anggota?</h2>
                    <p id="discard-member-description">Data yang sudah diisi belum disimpan. Kamu bisa melanjutkan pengisian atau membuangnya.</p>
                    <div class="member-discard-actions">
                        <button ref="continueButton" type="button" class="btn secondary" @click="continueEditing">Lanjut mengisi</button>
                        <button type="button" class="btn danger" @click="discard">Buang isian</button>
                    </div>
                </section>
            </template>
            <template v-else>
                <header class="member-modal-header">
                    <div>
                        <h2 id="create-member-title">Tambah anggota</h2>
                        <p id="create-member-description">Siapkan akun dan penempatan anggota organisasi.</p>
                    </div>
                    <button type="button" class="icon-button" aria-label="Tutup tambah anggota" :disabled="form.processing" @click="requestClose">
                        <X aria-hidden="true" />
                    </button>
                </header>
                <form class="member-modal-form" novalidate :aria-busy="form.processing" @submit.prevent="submit">
                    <div class="member-modal-body">
                        <ErrorSummary :errors="form.errors" />
                        <UserFields :form="form" :roles="roles" :jabatans="jabatans" id-prefix="new-user" />
                    </div>
                    <footer class="member-modal-footer">
                        <button type="button" class="btn secondary" :disabled="form.processing" @click="requestClose">Batal</button>
                        <button type="submit" class="btn primary" :disabled="form.processing">{{ form.processing ? 'Menyimpan…' : 'Simpan anggota' }}</button>
                    </footer>
                </form>
            </template>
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
    roles: { type: Array, default: () => [] },
    jabatans: { type: Array, default: () => [] },
    context: { type: Object, default: () => ({}) },
});
const emit = defineEmits(['close', 'saved']);
const dialog = ref(null), confirmingClose = ref(false), continueButton = ref(null);
const form = useForm({ nama: '', nim: '', password: '', role_id: '', id_jabatan: null });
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
    if (form.processing) return;
    form.transform(data => ({ ...data, return_context: props.context })).post('/usercontrol', {
        preserveState: true,
        preserveScroll: true,
        errorBag: 'createUser',
        onSuccess: () => { form.reset(); form.clearErrors(); emit('saved'); },
    });
}
onBeforeUnmount(() => { dialog.value?.close(); restorePage(); });
</script>
