<template>
    <div class="form-grid">
        <div v-for="field in fields" :key="field.name">
            <label :for="idPrefix + '-' + field.name" class="field-label">{{ field.label }}</label>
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
                class="field-control"
                :aria-invalid="Boolean(form.errors[field.name])"
                :aria-describedby="form.errors[field.name] ? idPrefix + '-' + field.name + '-error' : undefined"
            />
            <p v-if="form.errors[field.name]" :id="idPrefix + '-' + field.name + '-error'" class="field-error">{{ form.errors[field.name] }}</p>
        </div>
        <div>
            <label :for="idPrefix + '-role'" class="field-label">Role</label>
            <select
                :id="idPrefix + '-role'"
                v-model="form.role_id"
                name="role_id"
                class="field-control"
                required
                :disabled="form.processing"
                :aria-invalid="Boolean(form.errors.role_id)"
                :aria-describedby="form.errors.role_id ? idPrefix + '-role-error' : undefined"
            >
                <option value="" disabled>Pilih role</option>
                <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.nama_role }}</option>
            </select>
            <p v-if="form.errors.role_id" :id="idPrefix + '-role-error'" class="field-error">{{ form.errors.role_id }}</p>
        </div>
        <div class="wide">
            <label :for="idPrefix + '-jabatan'" class="field-label">Jabatan dan penempatan</label>
            <select
                :id="idPrefix + '-jabatan'"
                v-model="form.id_jabatan"
                name="id_jabatan"
                class="field-control"
                :disabled="form.processing"
                :aria-invalid="Boolean(form.errors.id_jabatan)"
                :aria-describedby="idPrefix + '-jabatan-hint' + (form.errors.id_jabatan ? ' ' + idPrefix + '-jabatan-error' : '')"
            >
                <option :value="null">Belum ditetapkan</option>
                <option v-for="jabatan in jabatans" :key="jabatan.id_jabatan" :value="jabatan.id_jabatan">{{ placementLabel(jabatan) }}</option>
            </select>
            <p :id="idPrefix + '-jabatan-hint'" class="field-caption">Pilih penempatan yang sesuai. Hak menilai mengikuti role, bidang, dan divisi pengguna.</p>
            <p v-if="form.errors.id_jabatan" :id="idPrefix + '-jabatan-error'" class="field-error">{{ form.errors.id_jabatan }}</p>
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
