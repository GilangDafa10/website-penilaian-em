<template>
    <section
        ref="viewport"
        class="pointer-events-none fixed top-[calc(24px_+_env(safe-area-inset-top,0px))] right-6 z-80
            w-[min(380px,calc(100vw_-_32px))] max-[601px]:top-[calc(14px_+_env(safe-area-inset-top,0px))]
            max-[601px]:right-4 max-[601px]:left-4 max-[601px]:w-auto"
        aria-label="Notifikasi"
    >
        <TransitionGroup
            name="toast-notice"
            tag="ol"
            class="m-0 grid list-none gap-3 p-0"
            enter-active-class="transition-[opacity,translate] duration-180 ease-out motion-reduce:transition-none"
            enter-from-class="-translate-y-2.5 opacity-0"
            leave-active-class="toast-notice-leave-active absolute w-full transition-[opacity,translate] duration-180 ease-out motion-reduce:transition-none"
            leave-to-class="-translate-y-2.5 opacity-0"
            move-class="transition-transform duration-180 ease-out motion-reduce:transition-none"
        >
            <li
                v-for="item in notifications"
                :key="item.id"
                class="toast-notice pointer-events-auto relative flex items-start gap-3 rounded-xl border bg-white py-4.25 pr-3.5
                    pl-4.25 text-ink shadow-[0_8px_28px_#011b541c]"
                :class="item.tone === 'error' ? 'border-[#efc9cd]' : 'border-[#cfe3d8]'"
                @pointerenter="toastQueue.pause(item.id, 'hover')"
                @pointerleave="toastQueue.resume(item.id, 'hover')"
                @focusin="toastQueue.pause(item.id, 'focus')"
                @focusout="resumeAfterFocus(item.id, $event)"
            >
                <component
                    :is="item.tone === 'error' ? CircleAlert : CircleCheck"
                    class="mt-0.5 size-5.5"
                    :class="item.tone === 'error' ? 'text-[#9f2934]' : 'text-[#236548]'"
                    aria-hidden="true"
                 />
                <div :role="item.tone === 'error' ? 'alert' : 'status'" aria-atomic="true" class="min-w-0 flex-1">
                    <strong
                        class="mb-1.25 block font-display text-[13px] font-bold"
                        :class="item.tone === 'error' ? 'text-[#9f2934]' : 'text-[#236548]'"
                    >{{ item.tone === 'error' ? 'Belum berhasil' : 'Berhasil' }}</strong>
                    <p class="font-sans text-[15px] leading-[1.5] wrap-anywhere text-[#35465f] max-[601px]:text-base">{{ item.message }}</p>
                </div>
                <button
                    type="button"
                    class="toast-close -mt-1.25 -mr-1.25 grid size-9 shrink-0 place-items-center rounded-[7px] bg-transparent
                        text-muted hover:bg-[#edf2f8] hover:text-[#193b75]"
                    :aria-label="'Tutup notifikasi: ' + item.message"
                    @click="close(item.id)"
                >
                    <X class="size-4.5" aria-hidden="true" />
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
