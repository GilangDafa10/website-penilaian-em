import './bootstrap';
import { createApp, Fragment, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import ToastNotification from './Components/ToastNotification.vue';

const pages = import.meta.glob('./Pages/**/*.vue');
createInertiaApp({
    title: title => title && title !== 'E-Mailkomp' ? `${title} — E-Mailkomp` : 'E-Mailkomp',
    resolve: name => {
        const page = pages[`./Pages/${name}.vue`];
        if (!page) throw new Error(`Halaman tidak ditemukan: ${name}`);
        return page();
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(Fragment, [h(App, props), h(ToastNotification)]) }).use(plugin).mount(el);
    },
});
