export const scoreDescriptions = ['Sangat buruk', 'Buruk', 'Cukup', 'Baik', 'Sangat baik'];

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

export function toCsv(rows) {
    return '\ufeff' + rows.map(row => row.map(value => {
        let text = String(value ?? '');
        if (/^[\s]*[=+@-]/u.test(text) || /^[\t\r\n]/u.test(text)) text = "'" + text;
        return '"' + text.replaceAll('"', '""') + '"';
    }).join(',')).join('\r\n');
}

export function downloadCsv(rows, filename) {
    const url = URL.createObjectURL(new Blob([toCsv(rows)], { type: 'text/csv;charset=utf-8' }));
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    link.click();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
}
