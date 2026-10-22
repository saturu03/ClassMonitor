import type { ReactNode } from 'react';

import { cn } from '@/lib/utils';

interface CardProps {
    children: ReactNode;
    className?: string;
}

export function Card({ children, className }: CardProps) {
    return (
        <section
            className={cn(
                'rounded-xl border border-zinc-200 bg-white shadow-sm',
                className,
            )}
        >
            {children}
        </section>
    );
}

export function CardHeader({
    title,
    description,
    action,
    className,
}: {
    title: ReactNode;
    description?: ReactNode;
    action?: ReactNode;
    className?: string;
}) {
    return (
        <header
            className={cn(
                'flex flex-wrap items-start justify-between gap-3 border-b border-zinc-200 px-5 py-4',
                className,
            )}
        >
            <div className="min-w-0">
                <h2 className="text-sm font-semibold tracking-tight text-zinc-900">
                    {title}
                </h2>
                {description ? (
                    <p className="mt-0.5 text-xs text-zinc-500">{description}</p>
                ) : null}
            </div>
            {action ? <div className="shrink-0">{action}</div> : null}
        </header>
    );
}

export function CardBody({ children, className }: CardProps) {
    return <div className={cn('p-5', className)}>{children}</div>;
}

export function CardFooter({ children, className }: CardProps) {
    return (
        <footer
            className={cn(
                'flex items-center justify-end gap-2 border-t border-zinc-200 px-5 py-3',
                className,
            )}
        >
            {children}
        </footer>
    );
}
