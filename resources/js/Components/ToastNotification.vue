<template>
    <section ref="viewport" class="toast-viewport" aria-label="Notifikasi">
        <TransitionGroup name="toast-notice" tag="ol" class="toast-list">
            <li
                v-for="item in notifications"
                :key="item.id"
                class="toast-notice"
                :class="{ 'toast-notice-error': item.tone === 'error' }"
                @pointerenter="toastQueue.pause(item.id, 'hover')"
                @pointerleave="toastQueue.resume(item.id, 'hover')"
                @focusin="toastQueue.pause(item.id, 'focus')"
                @focusout="resumeAfterFocus(item.id, $event)"
            >
                <component :is="item.tone === 'error' ? CircleAlert : CircleCheck" class="toast-symbol" aria-hidden="true" />
                <div :role="item.tone === 'error' ? 'alert' : 'status'" aria-atomic="true" class="toast-copy">
                    <strong>{{ item.tone === 'error' ? 'Belum berhasil' : 'Berhasil' }}</strong>
                    <p>{{ item.message }}</p>
                </div>
                <button type="button" class="toast-close" :aria-label="'Tutup notifikasi: ' + item.message" @click="close(item.id)">
                    <X aria-hidden="true" />
                </button>
            </li>
        </TransitionGroup>
    </section>
</template>

<script setup>
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { CircleAlert, CircleCheck, X } from 'lucide-vue-next';
import { toastQueue } from '@/lib/toasts';

const page = usePage();
const viewport = ref(null), notifications = ref([]);
const unsubscribe = toastQueue.subscribe(items => { notifications.value = items; });

// The host lives beside Inertia's App so its queue survives page component changes.
watch(() => page.props.auth?.user?.id_user, () => toastQueue.clear(), { flush: 'sync' });
watch(() => page.props.flash?.toast, value => {
    if (value?.id && value?.message) toastQueue.show(value.message, { id: value.id, tone: value.tone });
}, { immediate: true, flush: 'post' });

function visibilityChanged() {
    if (document.hidden) toastQueue.pauseAll('background');
    else toastQueue.resumeAll('background');
}
function resumeAfterFocus(id, event) {
    if (!event.currentTarget.contains(event.relatedTarget)) toastQueue.resume(id, 'focus');
}
async function close(id) {
    const hadFocus = viewport.value?.contains(document.activeElement);
    toastQueue.dismiss(id);
    if (hadFocus) {
        await nextTick();
        const target = viewport.value?.querySelector('.toast-notice:not(.toast-notice-leave-active) .toast-close')
            || document.getElementById('main-content') || document.getElementById('login-nim');
        target?.focus({ preventScroll: true });
    }
}
onMounted(() => {
    visibilityChanged();
    document.addEventListener('visibilitychange', visibilityChanged);
});
onUnmounted(() => {
    unsubscribe();
    toastQueue.clear();
    toastQueue.resumeAll('background');
    document.removeEventListener('visibilitychange', visibilityChanged);
});
</script>
