<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 z-[70] flex items-center justify-center overflow-y-auto bg-black/50 p-4" @click.self="close">
            <section ref="dialog" role="dialog" aria-modal="true" aria-labelledby="delete-dialog-title" aria-describedby="delete-dialog-description" :aria-busy="processing" tabindex="-1" class="w-full max-w-lg rounded-lg bg-white p-6 shadow-xl" @keydown="onKeydown">
                <h2 id="delete-dialog-title" class="text-xl font-semibold text-gray-900">{{ title }}</h2>
                <p id="delete-dialog-description" class="mt-3 text-gray-700">{{ message }}</p>
                <p v-if="error" role="alert" class="mt-3 text-sm text-red-800">{{ error }}</p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button ref="cancelButton" type="button" @click="close" :disabled="processing" class="action-button border border-gray-300 text-gray-800 hover:bg-gray-100">Batal</button>
                    <button type="button" @click="confirm" :disabled="processing" class="action-button bg-red-700 text-white hover:bg-red-800">{{ processing ? 'Menghapus…' : confirmText }}</button>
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
