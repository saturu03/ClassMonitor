import type { ReactNode } from 'react';

import { cn } from '@/lib/utils';

export function PageHeader({
    title,
    description,
    actions,
    className,
}: {
    title: string;
    description?: string;
    actions?: ReactNode;
    className?: string;
}) {
    return (
        <div
            className={cn(
                'flex flex-wrap items-end justify-between gap-4',
                className,
            )}
        >
            <div className="min-w-0">
                <h1 className="text-xl font-semibold tracking-tight text-zinc-900">
                    {title}
                </h1>
                {description ? (
                    <p className="mt-1 max-w-2xl text-sm text-zinc-500">
                        {description}
                    </p>
                ) : null}
            </div>
            {actions ? (
                <div className="flex flex-wrap items-center gap-2">{actions}</div>
            ) : null}
        </div>
    );
}
