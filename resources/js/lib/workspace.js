export const scoreDescriptions = ['Sangat buruk', 'Buruk', 'Cukup', 'Baik', 'Sangat baik'];

export function placementsForRole(jabatans, role, retainedId = null) {
    const names = {
        Kahim: ['kahim', 'ketua'], Wakahim: ['wakahim', 'wakil ketua'],
        Kabid: ['kabid', 'kepala bidang'], Kadiv: ['kadiv', 'kepala divisi'],
        Staff: ['staff', 'staf'], Admin: ['admin'],
    };
    return jabatans.filter(item => names[role]?.includes(item.nama_jabatan?.trim().toLowerCase())
        || (retainedId != null && String(item.id_jabatan) === String(retainedId)));
}

// Never merge placements by display labels: both original organizational values affect targets.
export function resolvePlacement(candidates, retainedId = null) {
    const retained = candidates.find(item => retainedId != null && String(item.id_jabatan) === String(retainedId));
    if (retained) return retained.id_jabatan;
    const first = candidates[0];
    return first && candidates.every(item => item.bidang === first.bidang && item.divisi === first.divisi)
        ? first.id_jabatan : null;
}

export function initials(name = '') {
    return name.trim().split(/\s+/u).filter(Boolean).slice(0, 2).map(part => Array.from(part)[0]).join('').toLocaleUpperCase('id-ID') || '?';
}

export function avatarTone(value = '') {
    const hash = Array.from(String(value)).reduce((sum, char) => sum + char.codePointAt(0), 0);
    return ['blue', 'purple', 'orange', 'green', 'rose'][hash % 5];
}

export function scoreLabel(value) {
    return typeof value === 'number' && Number.isFinite(value)
        ? new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(value) : '—';
}

export function dateLabel(value) {
    if (!value || value === '-') return '—';
    const date = new Date(String(value).slice(0, 10) + 'T00:00:00');
    return Number.isNaN(date.getTime()) ? '—' : new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }).format(date);
}

export function hasCompleteScores(criteria, scores) {
    return criteria.length > 0 && criteria.every(criterion => Number.isInteger(scores[criterion.id_kriteria]) && scores[criterion.id_kriteria] >= 1 && scores[criterion.id_kriteria] <= 5);
}

export async function createExcelBuffer(rows) {
    const { default: ExcelJS } = await import('exceljs');
    const workbook = new ExcelJS.Workbook();
    const sheet = workbook.addWorksheet('Hasil penilaian', {
        views: [{ state: 'frozen', ySplit: 1 }],
    });
    const columnCount = rows[0].length;
    const identityWidths = [36, 22, 20, 24, 24];
    sheet.columns = rows[0].map((_, index) => ({
        width: identityWidths[index] ?? (index === columnCount - 3 ? 24 : index === columnCount - 1 ? 22 : 18),
    }));
    rows.forEach((values, index) => {
        const row = sheet.addRow(values.map(value => value == null ? null
            : typeof value === 'number' ? (Number.isFinite(value) ? value : null) : String(value)));
        row.font = { name: 'Calibri', size: 11 };
        row.alignment = { vertical: 'middle', wrapText: true };
        row.height = Math.max(index === 0 ? 42 : 30, ...values.map((value, column) => {
            const width = sheet.getColumn(column + 1).width - 2;
            const lines = String(value ?? '').split(/\r\n|\r|\n/u)
                .reduce((total, line) => total + Math.max(1, Math.ceil(line.length / width)), 0);
            return lines * 16 + 10;
        }));
        row.eachCell({ includeEmpty: true }, (cell, column) => {
            if (index === 0) {
                cell.font = { name: 'Calibri', size: 11, bold: true, color: { argb: 'FFFFFFFF' } };
                cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF011B54' } };
            } else {
                cell.numFmt = column <= 5 || column === columnCount ? '@' : column === columnCount - 1 ? '0' : '0.00';
                if (index % 2 === 0) cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFF4F7FC' } };
            }
        });
    });
    sheet.autoFilter = { from: { row: 1, column: 1 }, to: { row: sheet.rowCount, column: columnCount } };
    return workbook.xlsx.writeBuffer();
}

export async function downloadExcel(rows, filename) {
    const buffer = await createExcelBuffer(rows);
    const url = URL.createObjectURL(new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' }));
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    try {
        link.click();
    } finally {
        link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }
}
