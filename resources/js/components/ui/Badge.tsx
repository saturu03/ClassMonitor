import type { ReactNode } from 'react';

import { cn } from '@/lib/utils';

type Tone = 'neutral' | 'success' | 'warning' | 'danger' | 'info';

const tones: Record<Tone, string> = {
    neutral: 'bg-zinc-100 text-zinc-700 ring-zinc-200',
    success: 'bg-emerald-50 text-emerald-700 ring-emerald-200',
    warning: 'bg-amber-50 text-amber-800 ring-amber-200',
    danger: 'bg-red-50 text-red-700 ring-red-200',
    info: 'bg-navy-50 text-navy-800 ring-navy-200',
};

export function Badge({
    tone = 'neutral',
    children,
    className,
    dot = false,
}: {
    tone?: Tone;
    children: ReactNode;
    className?: string;
    dot?: boolean;
}) {
    return (
        <span
            className={cn(
                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset',
                tones[tone],
                className,
            )}
        >
            {dot ? (
                <span
                    aria-hidden="true"
                    className="size-1.5 rounded-full bg-current"
                />
            ) : null}
            {children}
        </span>
    );
}
