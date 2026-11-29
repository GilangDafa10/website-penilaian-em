import test from 'node:test';
import assert from 'node:assert/strict';
import ExcelJS from 'exceljs';
import { readFile } from 'node:fs/promises';
import { parse, compileScript } from '@vue/compiler-sfc';
import { reactive } from 'vue';
import { createExcelBuffer, downloadExcel, hasCompleteScores, initials, placementsForRole, resolvePlacement } from '../../resources/js/lib/workspace.js';

test('role choices map existing job names and retain legacy assignments without rewriting organizational values', () => {
    const jobs = [
        { id_jabatan: 1, nama_jabatan: 'Ketua', bidang: 'Kahim', divisi: 'Kahim' },
        { id_jabatan: 2, nama_jabatan: 'Wakil Ketua', bidang: 'Wakahim', divisi: 'Wakahim' },
        { id_jabatan: 3, nama_jabatan: 'Kepala Bidang', bidang: 'Litbang', divisi: 'Litbang' },
        { id_jabatan: 4, nama_jabatan: 'Kepala Divisi', bidang: 'Litbang', divisi: 'Medinfo' },
        { id_jabatan: 5, nama_jabatan: 'Staff', bidang: 'Litbang', divisi: 'Medinfo' },
        { id_jabatan: 6, nama_jabatan: 'Penempatan lama', bidang: ' Litbang ', divisi: null },
    ];
    for (const [role, id] of [['Kahim', 1], ['Wakahim', 2], ['Kabid', 3], ['Kadiv', 4], ['Staff', 5]]) {
        assert.deepEqual(placementsForRole(jobs, role), [jobs[id - 1]]);
    }
    assert.deepEqual(placementsForRole(jobs, 'Admin'), []);
    const legacy = placementsForRole(jobs, 'Staff', '6');
    assert.equal(resolvePlacement(legacy, '6'), 6);
    assert.equal(legacy.at(-1).bidang, ' Litbang ');
    assert.equal(legacy.at(-1).divisi, null);
    assert.equal(resolvePlacement([]), null);
});

test('duplicate labels cannot silently select a different organizational placement', () => {
    const first = { id_jabatan: 8, bidang: 'Jaringan', divisi: 'Sosial Masyarakat' };
    const duplicate = { ...first, id_jabatan: 42 };
    assert.equal(resolvePlacement([first, duplicate], '42'), 42);
    assert.equal(resolvePlacement([first, duplicate]), 8);
    assert.equal(resolvePlacement([first, { ...duplicate, bidang: 'Litbang' }]), null);
    assert.equal(resolvePlacement([first, { ...duplicate, divisi: 'Jaringan' }]), null);
    assert.equal(resolvePlacement([first, { ...duplicate, bidang: ' Jaringan ' }]), null);
    assert.equal(resolvePlacement([first, { ...duplicate, divisi: null }]), null);
});

test('member form preserves saved IDs, guides dependent choices and blocks incomplete placement', async () => {
    const source = await readFile(new URL('../../resources/js/Components/UserFields.vue', import.meta.url), 'utf8');
    const script = compileScript(parse(source).descriptor, { id: 'user-fields-test' }).content
        .replaceAll("from 'vue'", `from '${import.meta.resolve('vue')}'`)
        .replace("from 'lucide-vue-next'", `from '${import.meta.resolve('lucide-vue-next')}'`)
        .replace("from '@/lib/workspace'", `from '${new URL('../../resources/js/lib/workspace.js', import.meta.url).href}'`);
    const { default: component } = await import('data:text/javascript;base64,' + Buffer.from(script).toString('base64'));
    const roles = ['Admin', 'Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff'].map((nama_role, id) => ({ id: id + 1, nama_role }));
    const jabatans = [
        { id_jabatan: 1, nama_jabatan: 'Ketua', bidang: 'Kahim', divisi: 'Kahim' },
        { id_jabatan: 3, nama_jabatan: 'Kepala Bidang', bidang: 'Litbang', divisi: 'Litbang' },
        { id_jabatan: 4, nama_jabatan: 'Kepala Divisi', bidang: 'Litbang', divisi: 'Medinfo' },
        { id_jabatan: 5, nama_jabatan: 'Staff', bidang: 'Litbang', divisi: 'Medinfo' },
        { id_jabatan: 6, nama_jabatan: 'Staff', bidang: 'Litbang', divisi: 'Riset' },
        { id_jabatan: 42, nama_jabatan: 'Kepala Divisi', bidang: 'Litbang', divisi: 'Medinfo' },
        { id_jabatan: 70, nama_jabatan: 'Penempatan lama', bidang: null, divisi: 'Lama' },
    ];
    function formFor(role, id) {
        const form = reactive({ role_id: roles.find(item => item.nama_role === role).id, id_jabatan: id, errors: {},
            clearErrors(key) { delete this.errors[key]; }, setError(key, message) { this.errors[key] = message; } });
        const state = component.setup(reactive({ form, roles, jabatans, editing: true, idPrefix: 'user' }), { expose() {} });
        return { form, state };
    }
    for (const [role, id] of [['Admin', 70], ['Kahim', 1], ['Kadiv', 42], ['Staff', 70], ['Staff', null]]) {
        const { form, state } = formFor(role, id);
        assert.equal(form.id_jabatan, id, 'opening the editor must retain the exact saved ID');
        assert.equal(state.validatePlacement(), true);
        if (role === 'Staff' && id === 70) {
            assert.deepEqual(state.matchingPlacements.value.map(item => item.id_jabatan), [70]);
            assert.equal(state.selectedDivisi.value, 'Lama');
            assert.deepEqual(state.divisiOptions.value, ['Lama'], 'legacy division stays visible when its bidang is null');
        }
    }
    const { form, state } = formFor('Staff', null);
    assert.equal(state.needsDivisi.value, true);
    state.changePlacement('Litbang', '');
    assert.equal(form.id_jabatan, null);
    assert.equal(state.selectedBidang.value, 'Litbang');
    assert.equal(state.validatePlacement(), false);
    assert.match(form.errors.id_jabatan, /Pilih divisi/);
    assert.deepEqual(state.divisiOptions.value, ['Medinfo', 'Riset']);
    state.changePlacement('Litbang', 'Medinfo');
    assert.equal(form.id_jabatan, 5);
    assert.equal(state.validatePlacement(), true);
    assert.equal(form.errors.id_jabatan, undefined);
    state.changePlacement('', '');
    assert.equal(form.id_jabatan, null);
    assert.equal(state.validatePlacement(), true, 'explicitly unassigned users remain supported');
    form.role_id = 4;
    state.changeRole();
    assert.equal(state.needsDivisi.value, false);
    state.changePlacement('Litbang', '');
    assert.equal(form.id_jabatan, 3);
    assert.equal(jabatans.find(item => item.id_jabatan === form.id_jabatan).divisi, 'Litbang');
    form.role_id = 2;
    state.changeRole();
    assert.equal(form.id_jabatan, 1);
    assert.equal(state.validatePlacement(), true);
    form.role_id = 1;
    state.changeRole();
    assert.equal(form.id_jabatan, null);
});

test('review requires explicit valid answers for every current criterion', () => {
    const criteria = [{ id_kriteria: 2 }, { id_kriteria: 7 }];
    for (const scores of [{}, { 2: null, 7: null }, { 2: 4 }, { 2: 4, 7: '5' }, { 2: true, 7: 3 }, { 2: 0, 7: 3 }, { 2: 6, 7: 3 }]) {
        assert.equal(hasCompleteScores(criteria, scores), false);
    }
    assert.equal(hasCompleteScores(criteria, { 2: 1, 7: 5 }), true);
    assert.equal(hasCompleteScores([], {}), false);
});

test('Excel download uses the native workbook MIME type and removes its temporary link', async (t) => {
    const previousDocument = globalThis.document;
    let blob, appended = false, clicked = false, removed = false;
    const link = { click() { clicked = true; }, remove() { removed = true; } };
    globalThis.document = {
        createElement(tag) { assert.equal(tag, 'a'); return link; },
        body: { appendChild(element) { assert.equal(element, link); appended = true; } },
    };
    t.mock.method(URL, 'createObjectURL', value => { blob = value; return 'blob:excel-test'; });
    const revoke = t.mock.method(URL, 'revokeObjectURL', () => {});
    try {
        await downloadExcel([['Nama', 'NIM', 'Role', 'Bidang', 'Divisi', 'Rata-rata keseluruhan', 'Jumlah penilai', 'Terakhir dinilai']], 'hasil-penilaian.xlsx');
        assert.equal(blob.type, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        assert.equal(link.download, 'hasil-penilaian.xlsx');
        assert.equal(link.href, 'blob:excel-test');
        assert.ok(appended && clicked && removed);
        const workbook = new ExcelJS.Workbook();
        await workbook.xlsx.load(await blob.arrayBuffer());
        assert.equal(workbook.worksheets[0].getCell('B1').value, 'NIM');
        await new Promise(resolve => setTimeout(resolve, 1100));
        assert.deepEqual(revoke.mock.calls[0].arguments, ['blob:excel-test']);
    } finally {
        if (previousDocument === undefined) delete globalThis.document;
        else globalThis.document = previousDocument;
    }
});

test('Excel export preserves separate columns, identity text, numeric scores and worksheet formatting after reopening', async () => {
    const rows = [
        ['Nama', 'NIM', 'Role', 'Bidang', 'Divisi', 'Komunikasi', 'Kerja sama', 'Rata-rata keseluruhan', 'Jumlah penilai', 'Terakhir dinilai'],
        ['Nadía, "Putri"\nBaris dua', '00123456789012345678', 'Staff', '=1+1', ' @SUM(A1)', 4.25, null, 4.25, 2, '2026-11-25'],
        ['Nama kedua', 'V3423001', 'Kadiv', null, 'Medinfo', 3, 4, 3.5, 1, ''],
    ];
    const buffer = await createExcelBuffer(rows);
    assert.equal(buffer[0], 0x50);
    assert.equal(buffer[1], 0x4b);
    const workbook = new ExcelJS.Workbook();
    await workbook.xlsx.load(buffer);
    const sheet = workbook.getWorksheet('Hasil penilaian');
    assert.equal(sheet.columnCount, 10);
    assert.equal(sheet.rowCount, 3);
    assert.deepEqual(sheet.getRow(1).values.slice(1), rows[0]);
    assert.equal(sheet.getCell('A2').value, rows[1][0]);
    assert.equal(sheet.getCell('B2').value, rows[1][1]);
    assert.equal(sheet.getCell('B2').type, ExcelJS.ValueType.String);
    assert.equal(sheet.getCell('B2').numFmt, '@');
    assert.equal(sheet.getCell('D2').value, '=1+1');
    assert.equal(sheet.getCell('E2').value, ' @SUM(A1)');
    assert.equal(sheet.getCell('D2').type, ExcelJS.ValueType.String);
    assert.equal(sheet.getCell('E2').type, ExcelJS.ValueType.String);
    assert.equal(sheet.getCell('F2').value, 4.25);
    assert.equal(sheet.getCell('F2').type, ExcelJS.ValueType.Number);
    assert.equal(sheet.getCell('F2').numFmt, '0.00');
    assert.equal(sheet.getCell('G2').value, null);
    assert.equal(sheet.getCell('I2').numFmt, '0');
    assert.equal(sheet.getCell('J2').value, '2026-11-25');
    assert.equal(sheet.getCell('A3').value, 'Nama kedua');
    assert.equal(sheet.getCell('F3').value, 3);
    assert.equal(sheet.autoFilter, 'A1:J3');
    assert.equal(sheet.views[0].state, 'frozen');
    assert.equal(sheet.views[0].ySplit, 1);
    assert.equal(sheet.getCell('A1').font.bold, true);
    assert.ok(sheet.getColumn(1).width >= 30);
    assert.equal(sheet.getCell('A2').alignment.wrapText, true);
    assert.ok(sheet.getRow(2).height >= 42);
    assert.equal(initials('  Éva   Putri  '), 'ÉP');
});
