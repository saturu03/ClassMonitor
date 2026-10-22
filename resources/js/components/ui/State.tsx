import type { ReactNode } from 'react';

import { cn } from '@/lib/utils';

export function EmptyState({
    icon,
    title,
    description,
    action,
    className,
}: {
    icon?: ReactNode;
    title: string;
    description?: string;
    action?: ReactNode;
    className?: string;
}) {
    return (
        <div
            className={cn(
                'flex flex-col items-center justify-center gap-2 px-6 py-12 text-center',
                className,
            )}
        >
            {icon ? (
                <div className="mb-1 flex size-11 items-center justify-center rounded-full bg-zinc-100 text-zinc-500">
                    {icon}
                </div>
            ) : null}
            <p className="text-sm font-semibold text-zinc-900">{title}</p>
            {description ? (
                <p className="max-w-sm text-xs leading-relaxed text-zinc-500">
                    {description}
                </p>
            ) : null}
            {action ? <div className="mt-3">{action}</div> : null}
        </div>
    );
}

export function ErrorState({
    title = 'Terjadi kesalahan',
    description,
    action,
}: {
    title?: string;
    description?: string;
    action?: ReactNode;
}) {
    return (
        <div
            role="alert"
            className="rounded-xl border border-red-200 bg-red-50 px-5 py-4"
        >
            <p className="text-sm font-semibold text-red-800">{title}</p>
            {description ? (
                <p className="mt-1 text-xs leading-relaxed text-red-700">
                    {description}
                </p>
            ) : null}
            {action ? <div className="mt-3">{action}</div> : null}
        </div>
    );
}

export function LoadingState({ label = 'Memuat data…' }: { label?: string }) {
    return (
        <div
            role="status"
            aria-live="polite"
            className="flex items-center justify-center gap-3 px-6 py-12 text-sm text-zinc-500"
        >
            <span
                aria-hidden="true"
                className="size-4 animate-spin rounded-full border-2 border-zinc-300 border-t-navy-700"
            />
            {label}
        </div>
    );
}
