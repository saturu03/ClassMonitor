import { clsx, type ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';

/**
 * Menggabungkan kelas Tailwind dengan aman: kelas terakhir menang
 * ketika ada konflik (mis. `px-4` vs `px-6`).
 */
export function cn(...inputs: ClassValue[]): string {
    return twMerge(clsx(inputs));
}
