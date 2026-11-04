<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff } from 'lucide-vue-next';
import logoEM from '../../images/logo-em.png';
import ErrorSummary from '@/Components/ErrorSummary.vue';

const form = useForm({ nim: '', password: '', remember: false });
const showPassword = ref(false);
const submit = () => {
    if (form.processing) return;
    form.post('/login', { onFinish: () => form.reset('password') });
};
</script>

<template>
    <Head title="Masuk" />
    <main class="login-background min-h-screen flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md rounded-2xl bg-gray-100 p-6 shadow-lg sm:p-8">
            <img :src="logoEM" alt="Eksekutif Mahasiswa Ilmu Komputer" class="mx-auto mb-6 h-24 w-auto" />
            <h1 class="text-center text-2xl font-semibold text-gray-900">Masuk ke E-Mailkomp</h1>
            <p class="mt-2 mb-6 text-center text-sm text-gray-600">Gunakan NIM dan password akun Anda.</p>
            <ErrorSummary :errors="form.errors" />
            <form @submit.prevent="submit" class="space-y-5" :aria-busy="form.processing">
                <div>
                    <label for="login-nim" class="field-label">NIM</label>
                    <input id="login-nim" v-model="form.nim" name="nim" type="text" autocomplete="username" class="field-control" maxlength="20" required autofocus :aria-invalid="Boolean(form.errors.nim)" :aria-describedby="form.errors.nim ? 'login-nim-error' : undefined" />
                    <p v-if="form.errors.nim" id="login-nim-error" class="field-error">{{ form.errors.nim }}</p>
                </div>
                <div>
                    <label for="login-password" class="field-label">Password</label>
                    <div class="relative">
                        <input id="login-password" v-model="form.password" name="password" :type="showPassword ? 'text' : 'password'" autocomplete="current-password" class="field-control pr-14" required :aria-invalid="Boolean(form.errors.password)" :aria-describedby="form.errors.password ? 'login-password-error' : undefined" />
                        <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 flex min-w-12 items-center justify-center rounded-md text-gray-600 hover:text-indigo-800" :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'" :aria-pressed="showPassword">
                            <component :is="showPassword ? EyeOff : Eye" class="h-5 w-5" aria-hidden="true" />
                        </button>
                    </div>
                    <p v-if="form.errors.password" id="login-password-error" class="field-error">{{ form.errors.password }}</p>
                </div>
                <label for="remember" class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-gray-700">
                    <input id="remember" v-model="form.remember" name="remember" type="checkbox" class="h-5 w-5 accent-indigo-700" />
                    Ingat saya di perangkat ini
                </label>
                <button type="submit" class="action-button w-full bg-indigo-700 text-white hover:bg-indigo-800" :disabled="form.processing">
                    {{ form.processing ? 'Sedang masuk…' : 'Masuk' }}
                </button>
            </form>
        </div>
    </main>
</template>
<style scoped>
.login-background { background: #011b54; background: radial-gradient(circle at top, #9b460f, #011b54); }
</style>
