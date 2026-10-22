const dateTimeFormatter = new Intl.DateTimeFormat('id-ID', {
    dateStyle: 'medium',
    timeStyle: 'short',
});

const timeFormatter = new Intl.DateTimeFormat('id-ID', {
    timeStyle: 'short',
});

const relativeFormatter = new Intl.RelativeTimeFormat('id-ID', {
    numeric: 'auto',
});

/** Tanggal + jam dalam format Indonesia, mis. "22 Okt 2026, 14.05". */
export function formatDateTime(value: string | null | undefined): string {
    if (!value) {
        return '—';
    }

    return dateTimeFormatter.format(new Date(value));
}

/** Hanya jam, mis. "14.05". */
export function formatTime(value: string | null | undefined): string {
    if (!value) {
        return '—';
    }

    return timeFormatter.format(new Date(value));
}

/** Jarak waktu relatif, mis. "3 menit yang lalu". */
export function formatRelative(value: string | null | undefined): string {
    if (!value) {
        return 'Belum pernah';
    }

    const target = new Date(value).getTime();
    const diffSeconds = Math.round((target - Date.now()) / 1000);

    const units: Array<[Intl.RelativeTimeFormatUnit, number]> = [
        ['year', 60 * 60 * 24 * 365],
        ['month', 60 * 60 * 24 * 30],
        ['day', 60 * 60 * 24],
        ['hour', 60 * 60],
        ['minute', 60],
        ['second', 1],
    ];

    for (const [unit, seconds] of units) {
        if (Math.abs(diffSeconds) >= seconds || unit === 'second') {
            return relativeFormatter.format(Math.round(diffSeconds / seconds), unit);
        }
    }

    return 'Baru saja';
}

/** Angka dengan pemisah ribuan gaya Indonesia. */
export function formatNumber(value: number): string {
    return new Intl.NumberFormat('id-ID').format(value);
}
