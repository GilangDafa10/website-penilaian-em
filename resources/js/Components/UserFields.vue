<template>
    <div
        class="grid grid-cols-2 gap-5.5 [&_select]:appearance-none [&_select]:pr-10 [&>[data-ui=wide]]:col-span-full max-[601px]:grid-cols-1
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
            <label :for="idPrefix + '-role'" class="block mb-2 text-sm font-semibold text-[#45607e]">Peran / jabatan</label>
            <div class="relative">
            <select
                :id="idPrefix + '-role'"
                v-model="form.role_id"
                @change="changeRole"
                name="role_id"
                class="block w-full max-w-full min-h-11.5 py-2.75 px-3.25 border border-[#d5dfec] rounded-lg bg-white text-base
                    text-[#213954] aria-invalid:border-[#b42332]"
                required
                :disabled="form.processing"
                :aria-invalid="Boolean(form.errors.role_id)"
                :aria-describedby="form.errors.role_id ? idPrefix + '-role-error' : undefined"
            >
                <option value="" disabled>Pilih peran</option>
                <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.nama_role }}</option>
            </select>
                <ChevronDown aria-hidden="true" class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 size-4 text-muted" />
            </div>
            <p v-if="form.errors.role_id" :id="idPrefix + '-role-error'" class="mt-1.75 text-[#a52532] text-sm">{{ form.errors.role_id }}</p>
        </div>
        <div v-if="needsBidang">
            <label :for="idPrefix + '-bidang'" class="block mb-2 text-sm font-semibold text-[#45607e]">Bidang</label>
            <div class="relative">
            <select
                :id="idPrefix + '-bidang'" :value="selectedBidang" :disabled="form.processing"
                class="block w-full min-h-11.5 py-2.75 px-3.25 border border-[#d5dfec] rounded-lg bg-white text-base text-[#213954]"
                :aria-describedby="idPrefix + '-jabatan-hint'" @change="changePlacement($event.target.value, '')"
            >
                <option value="">Belum ditetapkan</option>
                <option v-for="bidang in bidangOptions" :key="bidang" :value="bidang">{{ bidang }}</option>
            </select>
                <ChevronDown aria-hidden="true" class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 size-4 text-muted" />
            </div>
        </div>
        <div v-if="needsDivisi">
            <label :for="idPrefix + '-divisi'" class="block mb-2 text-sm font-semibold text-[#45607e]">Divisi</label>
            <div class="relative">
            <select
                :id="idPrefix + '-divisi'" :value="selectedDivisi" :disabled="form.processing || !selectedBidang"
                class="block w-full min-h-11.5 py-2.75 px-3.25 border border-[#d5dfec] rounded-lg bg-white text-base text-[#213954] disabled:bg-slate-50 disabled:text-muted aria-invalid:border-[#b42332]"
                :aria-invalid="Boolean(form.errors.id_jabatan)" :aria-describedby="placementDescription"
                @change="changePlacement(selectedBidang, $event.target.value)"
            >
                <option value="">{{ selectedBidang ? 'Pilih divisi' : 'Pilih bidang terlebih dahulu' }}</option>
                <option v-for="divisi in divisiOptions" :key="divisi" :value="divisi">{{ divisi }}</option>
            </select>
                <ChevronDown aria-hidden="true" class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 size-4 text-muted" />
            </div>
        </div>
        <div v-if="showRecordChoice" data-ui="wide">
            <label :for="idPrefix + '-jabatan'" class="block mb-2 text-sm font-semibold text-[#45607e]">Penempatan tersimpan</label>
            <div class="relative">
            <select
                :id="idPrefix + '-jabatan'"
                v-model="form.id_jabatan"
                name="id_jabatan"
                class="block w-full max-w-full min-h-11.5 py-2.75 px-3.25 border border-[#d5dfec] rounded-lg bg-white text-base
                    text-[#213954] aria-invalid:border-[#b42332]"
                :disabled="form.processing"
                :aria-invalid="Boolean(form.errors.id_jabatan)"
                :aria-describedby="placementDescription"
            >
                <option :value="null">Pilih penempatan</option>
                <option v-for="jabatan in matchingPlacements" :key="jabatan.id_jabatan" :value="jabatan.id_jabatan">{{ placementLabel(jabatan) }} (ID {{ jabatan.id_jabatan }})</option>
            </select>
                <ChevronDown aria-hidden="true" class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 size-4 text-muted" />
            </div>
        </div>
        <div data-ui="wide" aria-live="polite">
            <p :id="idPrefix + '-jabatan-hint'" class="text-sm text-muted leading-[1.6]">{{ placementHint }}</p>
            <p v-if="form.errors.id_jabatan" :id="idPrefix + '-jabatan-error'" class="mt-1.75 text-[#a52532] text-sm">{{ form.errors.id_jabatan }}</p>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { ChevronDown } from 'lucide-vue-next';
import { placementsForRole, resolvePlacement } from '@/lib/workspace';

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
const selectedBidang = ref(''), selectedDivisi = ref(''), retainedId = ref(props.form.id_jabatan);
const roleName = computed(() => props.roles.find(role => String(role.id) === String(props.form.role_id))?.nama_role);
const needsBidang = computed(() => ['Kabid', 'Kadiv', 'Staff'].includes(roleName.value));
const needsDivisi = computed(() => ['Kadiv', 'Staff'].includes(roleName.value));
const placements = computed(() => placementsForRole(props.jabatans, roleName.value, retainedId.value));
const bidangOptions = computed(() => [...new Set(placements.value.map(item => item.bidang).filter(Boolean))]);
const divisiOptions = computed(() => [...new Set(placements.value.filter(item => (item.bidang ?? '') === selectedBidang.value).map(item => item.divisi).filter(Boolean))]);
const matchingPlacements = computed(() => placements.value.filter(item => !needsBidang.value
    || ((item.bidang ?? '') === selectedBidang.value && (!needsDivisi.value || (item.divisi ?? '') === selectedDivisi.value))));
const showRecordChoice = computed(() => (matchingPlacements.value.length > 0 && resolvePlacement(matchingPlacements.value) == null)
    || (props.form.id_jabatan != null && needsBidang.value && !selectedBidang.value));
const placementDescription = computed(() => props.idPrefix + '-jabatan-hint' + (props.form.errors.id_jabatan ? ' ' + props.idPrefix + '-jabatan-error' : ''));
const placementHint = computed(() => {
    if (!roleName.value) return 'Pilih peran untuk menampilkan penempatan yang sesuai.';
    if (!needsBidang.value) return 'Peran ini tidak memerlukan pilihan bidang atau divisi.';
    if (!bidangOptions.value.length) return 'Belum ada penempatan untuk peran ini. Anggota dapat disimpan tanpa penempatan.';
    if (showRecordChoice.value) return 'Ada data penempatan yang berbeda. Pilih data yang sesuai agar penempatannya tepat.';
    return needsDivisi.value ? 'Pilih bidang, lalu divisi di dalam bidang tersebut. Penempatan mengikuti data organisasi yang tersedia.'
        : 'Pilih bidang yang dipimpin. Penempatan mengikuti data Kepala Bidang yang tersedia.';
});
watch(() => props.form.id_jabatan, id => {
    const selected = props.jabatans.find(item => id != null && String(item.id_jabatan) === String(id));
    selectedBidang.value = selected?.bidang ?? '';
    selectedDivisi.value = selected?.divisi ?? '';
    if (id != null) retainedId.value = id;
    else if (!props.form.role_id) retainedId.value = null;
}, { immediate: true, flush: 'sync' });
function changePlacement(bidang, divisi) {
    const matches = placements.value.filter(item => item.bidang === bidang && (!needsDivisi.value || item.divisi === divisi));
    props.form.id_jabatan = bidang ? resolvePlacement(matches, props.form.id_jabatan) : null;
    selectedBidang.value = bidang;
    selectedDivisi.value = divisi;
    props.form.clearErrors('id_jabatan');
}
function changeRole() {
    retainedId.value = null;
    props.form.id_jabatan = !needsBidang.value ? resolvePlacement(placements.value) : null;
    selectedBidang.value = '';
    selectedDivisi.value = '';
    props.form.clearErrors('id_jabatan');
}
function validatePlacement() {
    if ((selectedBidang.value || showRecordChoice.value) && props.form.id_jabatan == null) {
        props.form.setError('id_jabatan', needsDivisi.value && !selectedDivisi.value ? 'Pilih divisi untuk bidang yang sudah dipilih, atau kosongkan bidang.' : 'Pilih penempatan yang sesuai.');
        return false;
    }
    return true;
}
defineExpose({ validatePlacement });
</script>
