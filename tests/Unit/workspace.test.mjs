import test from 'node:test';
import assert from 'node:assert/strict';
import { hasCompleteScores, toCsv, initials } from '../../resources/js/lib/workspace.js';

test('review requires explicit valid answers for every current criterion', () => {
    const criteria = [{ id_kriteria: 2 }, { id_kriteria: 7 }];
    for (const scores of [{}, { 2: null, 7: null }, { 2: 4 }, { 2: 4, 7: '5' }, { 2: true, 7: 3 }, { 2: 0, 7: 3 }, { 2: 6, 7: 3 }]) {
        assert.equal(hasCompleteScores(criteria, scores), false);
    }
    assert.equal(hasCompleteScores(criteria, { 2: 1, 7: 5 }), true);
    assert.equal(hasCompleteScores([], {}), false);
});

test('CSV preserves text, quotes, multiline content and guards spreadsheet formulas', () => {
    const csv = toCsv([['Nama', 'Catatan'], ['Nadía', 'Baris "satu"\nBaris dua'], ['=1+1', ' @SUM(A1)'], [null, 4.25]]);
    assert.ok(csv.startsWith('\ufeff"Nama","Catatan"\r\n'));
    assert.ok(csv.includes('"Nadía","Baris ""satu""\nBaris dua"'));
    assert.ok(csv.includes('"\'=1+1","\' @SUM(A1)"'));
    assert.ok(csv.endsWith('"","4.25"'));
    assert.equal(initials('  Éva   Putri  '), 'ÉP');
});
