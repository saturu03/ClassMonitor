import { Link } from '@inertiajs/react';
import type { ComponentProps, ReactNode } from 'react';

import { cn } from '@/lib/utils';

type Variant = 'primary' | 'secondary' | 'ghost' | 'danger';
type Size = 'sm' | 'md';

const variants: Record<Variant, string> = {
    primary:
        'bg-navy-800 text-white shadow-sm hover:bg-navy-700 focus-visible:outline-navy-800 disabled:bg-navy-400',
    secondary:
        'border border-zinc-300 bg-white text-zinc-800 shadow-sm hover:bg-zinc-50 focus-visible:outline-navy-700 disabled:text-zinc-400',
    ghost: 'text-zinc-700 hover:bg-zinc-100 focus-visible:outline-navy-700',
    danger:
        'bg-red-600 text-white shadow-sm hover:bg-red-700 focus-visible:outline-red-600 disabled:bg-red-300',
};

const sizes: Record<Size, string> = {
    sm: 'h-8 gap-1.5 px-3 text-xs',
    md: 'h-10 gap-2 px-4 text-sm',
};

const base =
    'inline-flex cursor-pointer items-center justify-center rounded-lg font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-70';

interface ButtonProps extends ComponentProps<'button'> {
    variant?: Variant;
    size?: Size;
}

export function Button({
    className,
    variant = 'primary',
    size = 'md',
    type = 'button',
    ...props
}: ButtonProps) {
    return (
        <button
            type={type}
            className={cn(base, variants[variant], sizes[size], className)}
            {...props}
        />
    );
}

interface ButtonLinkProps extends Omit<ComponentProps<typeof Link>, 'size'> {
    variant?: Variant;
    size?: Size;
    children: ReactNode;
}

export function ButtonLink({
    className,
    variant = 'primary',
    size = 'md',
    children,
    ...props
}: ButtonLinkProps) {
    return (
        <Link
            className={cn(base, variants[variant], sizes[size], className)}
            {...props}
        >
            {children}
        </Link>
    );
}
