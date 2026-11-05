<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 bg-[#00183f70] z-60 flex items-center justify-center p-5.5" @click.self="close">
            <section
                ref="dialog"
                role="dialog"
                aria-modal="true"
                aria-labelledby="delete-dialog-title"
                aria-describedby="delete-dialog-description"
                :aria-busy="processing"
                tabindex="-1"
                class="bg-white p-7.5 rounded-2xl w-full max-w-117.5 shadow-[0_20px_80px_#001c5440] max-h-[90vh] overflow-auto
                    [&_h2]:text-xl [&_p]:text-sm [&_p]:text-[#6c7f99] [&_[data-ui=form-field]]:my-4.5
                    [&_[data-ui=form-field]]:mx-0 max-[601px]:p-6.25 max-[601px]:[&_h2]:text-[19px]"
                @keydown="onKeydown"
            >
                <div class="flex items-center justify-between gap-4 mb-4">
                    <h2 id="delete-dialog-title">{{ title }}</h2>
                </div>
                <p id="delete-dialog-description">{{ message }}</p>
                <p v-if="error" role="alert" class="mt-1.75 text-[#a52532] text-sm">{{ error }}</p>
                <div class="mt-6 flex justify-end gap-2.5">
                    <button
                        ref="cancelButton"
                        type="button"
                        @click="close"
                        :disabled="processing"
                        data-ui="btn"
                        class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                            rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                            [&_svg]:w-4 border border-[#dce3ee] bg-white text-[#3d4c65] max-[601px]:py-3 max-[601px]:px-3.5
                            max-[601px]:text-[11px] min-[601px]:text-[13px]"
                    >Batal</button>
                    <button
                        type="button"
                        @click="confirm"
                        :disabled="processing"
                        data-ui="btn"
                        class="font-display inline-flex items-center justify-center gap-2.25 text-xs font-[650] py-3.25 px-4.5 min-h-11
                            rounded-lg whitespace-nowrap transition-[background_.15s,translate_.15s] hover:-translate-y-px [&_svg]:h-4
                            [&_svg]:w-4 max-[601px]:py-3 max-[601px]:px-3.5 max-[601px]:text-[11px] min-[601px]:text-[13px]
                            bg-[#b42332] text-white hover:bg-[#941d29]"
                    >{{ processing ? 'Menghapus…' : confirmText }}</button>
                </div>
            </section>
        </div>
    </Teleport>
</template>

<script setup>
import { nextTick, onUnmounted, ref, watch } from 'vue';
const props = defineProps({ show: Boolean, processing: Boolean, error: String, title: { type: String, default: 'Konfirmasi' }, message: { type: String, default: 'Apakah Anda yakin?' }, confirmText: { type: String, default: 'Hapus' } });
const emit = defineEmits(['close', 'confirm']);
const dialog = ref(null), cancelButton = ref(null);
let returnFocus, previousOverflow = '', backgroundNodes = [];
function restoreBackground() {
    backgroundNodes.forEach(([element, wasInert]) => { element.inert = wasInert; });
    backgroundNodes = [];
    document.body.style.overflow = previousOverflow;
}
watch(() => props.show, async show => {
    if (show) {
        returnFocus = document.activeElement;
        previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        backgroundNodes = [...document.body.children].filter(el => el.id === 'app').map(el => [el, el.inert]);
        backgroundNodes.forEach(([el]) => { el.inert = true; });
        await nextTick();
        cancelButton.value?.focus();
    } else {
        restoreBackground();
        await nextTick();
        if (returnFocus?.isConnected) returnFocus.focus();
        else document.getElementById('main-content')?.focus();
    }
});
watch(() => props.processing, async processing => {
    if (!props.show) return;
    await nextTick();
    if (processing) dialog.value?.focus();
    else cancelButton.value?.focus();
});
onUnmounted(() => { if (props.show) restoreBackground(); });
function close() { if (!props.processing) emit('close'); }
function confirm() { if (!props.processing) emit('confirm'); }
function onKeydown(event) {
    if (event.key === 'Escape') { event.preventDefault(); close(); }
    if (event.key !== 'Tab') return;
    const controls = [...dialog.value.querySelectorAll('button:not([disabled]), [href], input:not([disabled])')];
    if (!controls.length) { event.preventDefault(); dialog.value.focus(); return; }
    if (event.shiftKey && document.activeElement === controls[0]) { event.preventDefault(); controls.at(-1).focus(); }
    else if (!event.shiftKey && document.activeElement === controls.at(-1)) { event.preventDefault(); controls[0].focus(); }
}
</script>
