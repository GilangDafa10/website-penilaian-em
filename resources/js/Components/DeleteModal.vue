<template>
    <Teleport to="body">
        <div v-if="show" class="modal-backdrop" @click.self="close">
            <section ref="dialog" role="dialog" aria-modal="true" aria-labelledby="delete-dialog-title" aria-describedby="delete-dialog-description" :aria-busy="processing" tabindex="-1" class="modal" @keydown="onKeydown">
                <div class="modal-head"><h2 id="delete-dialog-title">{{ title }}</h2></div>
                <p id="delete-dialog-description">{{ message }}</p>
                <p v-if="error" role="alert" class="field-error">{{ error }}</p>
                <div class="modal-actions">
                    <button ref="cancelButton" type="button" @click="close" :disabled="processing" class="btn secondary">Batal</button>
                    <button type="button" @click="confirm" :disabled="processing" class="btn danger">{{ processing ? 'Menghapus…' : confirmText }}</button>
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
