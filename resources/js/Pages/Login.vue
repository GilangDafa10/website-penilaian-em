<script setup>
import { ref } from "vue";
import { Head, useForm } from "@inertiajs/vue3";
import { Eye, EyeOff } from "lucide-vue-next";
import logoEM from "../../images/logo-em.png";
import { toast, toastQueue } from "@/lib/toasts";

const form = useForm({ nim: "", password: "", remember: false });
const showPassword = ref(false);
let authErrorId = null;
const submit = () => {
    if (form.processing) return;
    form.post("/login", {
        onStart: () => {
            if (authErrorId) toastQueue.dismiss(authErrorId);
            authErrorId = null;
        },
        onError: (errors) => {
            const messages = [
                ...new Set(
                    Object.values(errors)
                        .flat()
                        .filter(
                            (message) =>
                                typeof message === "string" && message.trim(),
                        ),
                ),
            ];
            authErrorId = toast.error(
                messages.join(" ") ||
                    "Belum dapat masuk. Periksa isian Anda lalu coba lagi.",
            );
        },
        onFinish: () => form.reset("password"),
    });
};
</script>

<template>
    <Head title="Masuk" />
    <main
        class="login-background flex min-h-dvh w-full flex-col px-4 py-6 sm:px-6 sm:py-8"
    >
        <div
            class="m-auto w-full min-w-0 max-w-md rounded-2xl bg-gray-100 p-5 shadow-lg sm:p-8"
        >
            <div class="mb-6 flex flex-col items-center gap-2 text-center">
                <img
                    :src="logoEM"
                    alt="Eksekutif Mahasiswa Ilmu Komputer"
                    class="mb-4 h-16 w-auto max-w-full object-contain sm:h-18"
                />
                <h1
                    class="text-xl! leading-7! font-semibold! tracking-normal! text-gray-900 sm:text-2xl! sm:leading-8!"
                >
                    Masuk ke E-Mailkomp
                </h1>
                <p class="text-sm leading-5! text-gray-600">
                    Gunakan NIM dan password akun Anda.
                </p>
            </div>
            <form
                @submit.prevent="submit"
                class="space-y-4"
                :aria-busy="form.processing"
                novalidate
            >
                <div>
                    <label
                        for="login-nim"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >NIM</label>
                    <input
                        id="login-nim"
                        v-model="form.nim"
                        name="nim"
                        type="text"
                        autocomplete="username"
                        class="block min-h-11 w-full min-w-0 rounded-md border border-gray-400 bg-white px-3 py-2.5 text-base text-gray-900 aria-invalid:border-red-700"
                        maxlength="20"
                        required
                        autofocus
                        :aria-invalid="Boolean(form.errors.nim)"
                    />
                </div>
                <div>
                    <label
                        for="login-password"
                        class="mb-2 block text-sm font-medium text-gray-700"
                        >Password</label
                    >
                    <div class="relative">
                        <input
                            id="login-password"
                            v-model="form.password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            autocomplete="current-password"
                            class="block min-h-11 w-full min-w-0 rounded-md border border-gray-400 bg-white px-3 py-2.5 pr-14 text-base text-gray-900 aria-invalid:border-red-700"
                            required
                            :aria-invalid="Boolean(form.errors.password)"
                        />
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-md text-gray-600 hover:text-indigo-800"
                            :aria-label="
                                showPassword
                                    ? 'Sembunyikan password'
                                    : 'Tampilkan password'
                            "
                            :aria-pressed="showPassword"
                        >
                            <component
                                :is="showPassword ? EyeOff : Eye"
                                class="h-5 w-5"
                                aria-hidden="true"
                            />
                        </button>
                    </div>
                </div>
                <label
                    for="remember"
                    class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-gray-700"
                >
                    <input
                        id="remember"
                        v-model="form.remember"
                        name="remember"
                        type="checkbox"
                        class="h-5 w-5 shrink-0 accent-indigo-700"
                    />
                    <span class="min-w-0 leading-5">
                        Ingat saya di perangkat ini
                    </span>
                </label>
                <button
                    type="submit"
                    class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-indigo-700 px-4 py-2.5 text-base font-medium text-white hover:bg-indigo-800"
                    :disabled="form.processing"
                >
                    {{ form.processing ? "Sedang masuk…" : "Masuk" }}
                </button>
            </form>
        </div>
    </main>
</template>
<style scoped>
.login-background {
    background: #011b54;
    background: radial-gradient(circle at top, #9b460f, #011b54);
    font-family:
        ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji",
        "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
    color: #111827;
}
.login-background h1 {
    font-family: inherit;
}
.login-background :focus-visible {
    outline: 3px solid #4338ca;
    outline-offset: 3px;
}
.login-background input {
    caret-color: #3730a3;
}
.login-background button:disabled {
    opacity: 0.6;
}
</style>
