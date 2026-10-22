import { Link, usePage } from '@inertiajs/react';
import {
    LayoutDashboard,
    LogOut,
    MonitorSmartphone,
    School,
    ScreenShare,
    ScrollText,
    Settings,
    ShieldCheck,
    X,
} from 'lucide-react';

import { cn } from '@/lib/utils';
import type { PageProps } from '@/types';

interface NavItem {
    label: string;
    href: string;
    icon: typeof LayoutDashboard;
    enabled: boolean;
}

const navigation: NavItem[] = [
    {
        label: 'Dasbor',
        href: '/dashboard',
        icon: LayoutDashboard,
        enabled: true,
    },
    { label: 'Kelas', href: '/classrooms', icon: School, enabled: false },
    {
        label: 'Komputer',
        href: '/devices',
        icon: MonitorSmartphone,
        enabled: false,
    },
    {
        label: 'Pemantauan',
        href: '/monitoring',
        icon: ScreenShare,
        enabled: false,
    },
    { label: 'Log Audit', href: '/audit-logs', icon: ScrollText, enabled: false },
];

export function Sidebar({
    open,
    onClose,
}: {
    open: boolean;
    onClose: () => void;
}) {
    const page = usePage<PageProps>();
    const { auth } = page.props;
    const currentUrl = page.url;

    return (
        <>
            {/* Latar gelap untuk drawer di layar kecil. */}
            {open ? (
                <div
                    className="fixed inset-0 z-30 bg-zinc-950/50 lg:hidden"
                    onClick={onClose}
                    aria-hidden="true"
                />
            ) : null}

            <aside
                className={cn(
                    'fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-navy-900 text-navy-100 transition-transform duration-200 lg:static lg:translate-x-0',
                    open ? 'translate-x-0' : '-translate-x-full',
                )}
                aria-label="Navigasi utama"
            >
                <div className="flex h-16 items-center justify-between gap-2 border-b border-white/10 px-5">
                    <Link
                        href="/dashboard"
                        className="flex items-center gap-2.5 rounded-md focus-visible:outline-white"
                    >
                        <span className="flex size-9 items-center justify-center rounded-lg bg-white/10 text-white">
                            <ShieldCheck className="size-5" aria-hidden="true" />
                        </span>
                        <span className="leading-tight">
                            <span className="block text-sm font-semibold tracking-tight text-white">
                                ClassMonitor
                            </span>
                            <span className="block text-[11px] text-navy-300">
                                Laboratorium Kelas
                            </span>
                        </span>
                    </Link>

                    <button
                        type="button"
                        onClick={onClose}
                        className="rounded-md p-1.5 text-navy-300 hover:bg-white/10 hover:text-white lg:hidden"
                        aria-label="Tutup menu"
                    >
                        <X className="size-5" aria-hidden="true" />
                    </button>
                </div>

                <nav className="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                    <p className="px-3 pb-2 text-[11px] font-semibold tracking-wider text-navy-400 uppercase">
                        Menu
                    </p>
                    {navigation.map((item) => {
                        const Icon = item.icon;
                        const active = currentUrl.startsWith(item.href);

                        if (!item.enabled) {
                            return (
                                <span
                                    key={item.href}
                                    className="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2 text-sm text-navy-400"
                                    aria-disabled="true"
                                    title="Tersedia pada tahap berikutnya"
                                >
                                    <Icon
                                        className="size-4.5 shrink-0"
                                        aria-hidden="true"
                                    />
                                    {item.label}
                                    <span className="ml-auto rounded bg-white/10 px-1.5 py-0.5 text-[10px] font-medium text-navy-200">
                                        Segera
                                    </span>
                                </span>
                            );
                        }

                        return (
                            <Link
                                key={item.href}
                                href={item.href}
                                onClick={onClose}
                                aria-current={active ? 'page' : undefined}
                                className={cn(
                                    'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                                    active
                                        ? 'bg-white/12 text-white'
                                        : 'text-navy-200 hover:bg-white/8 hover:text-white',
                                )}
                            >
                                <Icon
                                    className="size-4.5 shrink-0"
                                    aria-hidden="true"
                                />
                                {item.label}
                            </Link>
                        );
                    })}
                </nav>

                <div className="border-t border-white/10 p-3">
                    <Link
                        href="/settings/profile"
                        className="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-navy-200 transition-colors hover:bg-white/8 hover:text-white"
                    >
                        <Settings className="size-4.5" aria-hidden="true" />
                        Pengaturan
                    </Link>

                    <div className="mt-2 rounded-lg bg-white/5 px-3 py-2.5">
                        <p className="truncate text-xs font-medium text-white">
                            {auth.user?.name}
                        </p>
                        <p className="truncate text-[11px] text-navy-300">
                            {auth.user?.role === 'admin'
                                ? 'Administrator'
                                : 'Guru'}
                        </p>
                    </div>

                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        className="mt-2 flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-navy-200 transition-colors hover:bg-red-500/15 hover:text-red-200"
                    >
                        <LogOut className="size-4.5" aria-hidden="true" />
                        Keluar
                    </Link>
                </div>
            </aside>
        </>
    );
}
