<template>
    <div
        class="grid grid-cols-2 gap-5.5 [&>[data-ui=wide]]:col-span-full max-[601px]:grid-cols-1
            max-[601px]:[&>[data-ui=wide]]:col-[auto]"
    >
        <div v-for="field in fields" :key="field.name">
            <label :for="idPrefix + '-' + field.name" class="block mb-2 text-sm font-semibold text-[#45607e]">{{ field.label }}</label>
            <input
                :id="idPrefix + '-' + field.name"
                v-model="form[field.name]"
                :name="field.name"
                :type="field.type"
                :autocomplete="field.autocomplete"
                :required="field.required"
                :maxlength="field.maxlength"
                :minlength="field.minlength"
                :disabled="form.processing"
                class="block w-full max-w-full min-h-11.5 py-2.75 px-3.25 border border-[#d5dfec] rounded-lg bg-white text-base
                    text-[#213954] aria-invalid:border-[#b42332]"
                :aria-invalid="Boolean(form.errors[field.name])"
                :aria-describedby="form.errors[field.name] ? idPrefix + '-' + field.name + '-error' : undefined"
             />
            <p v-if="form.errors[field.name]" :id="idPrefix + '-' + field.name + '-error'" class="mt-1.75 text-[#a52532] text-sm">{{ form.errors[field.name] }}</p>
        </div>
        <div>
            <label :for="idPrefix + '-role'" class="block mb-2 text-sm font-semibold text-[#45607e]">Role</label>
            <select
                :id="idPrefix + '-role'"
                v-model="form.role_id"
                name="role_id"
                class="block w-full max-w-full min-h-11.5 py-2.75 px-3.25 border border-[#d5dfec] rounded-lg bg-white text-base
                    text-[#213954] aria-invalid:border-[#b42332]"
                required
                :disabled="form.processing"
                :aria-invalid="Boolean(form.errors.role_id)"
                :aria-describedby="form.errors.role_id ? idPrefix + '-role-error' : undefined"
            >
                <option value="" disabled>Pilih role</option>
                <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.nama_role }}</option>
            </select>
            <p v-if="form.errors.role_id" :id="idPrefix + '-role-error'" class="mt-1.75 text-[#a52532] text-sm">{{ form.errors.role_id }}</p>
        </div>
        <div data-ui="wide"
             class="">
            <label :for="idPrefix + '-jabatan'" class="block mb-2 text-sm font-semibold text-[#45607e]">Jabatan dan penempatan</label>
            <select
                :id="idPrefix + '-jabatan'"
                v-model="form.id_jabatan"
                name="id_jabatan"
                class="block w-full max-w-full min-h-11.5 py-2.75 px-3.25 border border-[#d5dfec] rounded-lg bg-white text-base
                    text-[#213954] aria-invalid:border-[#b42332]"
                :disabled="form.processing"
                :aria-invalid="Boolean(form.errors.id_jabatan)"
                :aria-describedby="idPrefix + '-jabatan-hint' + (form.errors.id_jabatan ? ' ' + idPrefix + '-jabatan-error' : '')"
            >
                <option :value="null">Belum ditetapkan</option>
                <option v-for="jabatan in jabatans" :key="jabatan.id_jabatan" :value="jabatan.id_jabatan">{{ placementLabel(jabatan) }}</option>
            </select>
            <p :id="idPrefix + '-jabatan-hint'" class="text-sm text-muted mt-2.25 leading-[1.6]">Pilih penempatan yang sesuai. Hak menilai mengikuti role, bidang, dan divisi pengguna.</p>
            <p v-if="form.errors.id_jabatan" :id="idPrefix + '-jabatan-error'" class="mt-1.75 text-[#a52532] text-sm">{{ form.errors.id_jabatan }}</p>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    form: { type: Object, required: true },
    roles: { type: Array, default: () => [] },
    jabatans: { type: Array, default: () => [] },
    editing: Boolean,
    idPrefix: { type: String, default: 'user' },
});
const fields = computed(() => [
    { name: 'nama', label: 'Nama', type: 'text', autocomplete: 'name', required: true, maxlength: 100 },
    { name: 'nim', label: 'NIM', type: 'text', autocomplete: 'off', required: true, maxlength: 20 },
    { name: 'password', label: props.editing ? 'Password baru (opsional)' : 'Password', type: 'password', autocomplete: 'new-password', required: !props.editing, minlength: 6, maxlength: 255 },
]);
const placementLabel = jabatan => [jabatan.nama_jabatan, jabatan.bidang, jabatan.divisi].filter(Boolean).join(' / ');
</script>
