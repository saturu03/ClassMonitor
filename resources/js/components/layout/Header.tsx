import { Link, usePage } from '@inertiajs/react';
import * as DropdownMenu from '@radix-ui/react-dropdown-menu';
import { ChevronDown, LogOut, Menu, Settings, UserRound } from 'lucide-react';

import type { PageProps } from '@/types';

function initials(name: string): string {
    return name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((word) => word[0]?.toUpperCase() ?? '')
        .join('');
}

export function Header({
    title,
    onOpenMenu,
}: {
    title: string;
    onOpenMenu: () => void;
}) {
    const { auth } = usePage<PageProps>().props;
    const user = auth.user;

    return (
        <header className="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-zinc-200 bg-white/95 px-4 backdrop-blur sm:px-6">
            <button
                type="button"
                onClick={onOpenMenu}
                className="rounded-md p-2 text-zinc-600 hover:bg-zinc-100 lg:hidden"
                aria-label="Buka menu navigasi"
            >
                <Menu className="size-5" aria-hidden="true" />
            </button>

            <div className="min-w-0 flex-1">
                <p className="truncate text-sm font-semibold text-zinc-900">
                    {title}
                </p>
                <p className="hidden text-[11px] text-zinc-500 sm:block">
                    Sistem Manajemen Komputer Laboratorium
                </p>
            </div>

            {user ? (
                <DropdownMenu.Root>
                    <DropdownMenu.Trigger className="flex cursor-pointer items-center gap-2 rounded-lg border border-transparent px-1.5 py-1.5 text-left transition-colors hover:border-zinc-200 hover:bg-zinc-50">
                        <span
                            aria-hidden="true"
                            className="flex size-8 items-center justify-center rounded-full bg-navy-800 text-xs font-semibold text-white"
                        >
                            {initials(user.name)}
                        </span>
                        <span className="hidden min-w-0 leading-tight sm:block">
                            <span className="block max-w-40 truncate text-xs font-semibold text-zinc-900">
                                {user.name}
                            </span>
                            <span className="block text-[11px] text-zinc-500">
                                {user.role === 'admin'
                                    ? 'Administrator'
                                    : 'Guru'}
                            </span>
                        </span>
                        <ChevronDown
                            className="size-4 text-zinc-400"
                            aria-hidden="true"
                        />
                    </DropdownMenu.Trigger>

                    <DropdownMenu.Portal>
                        <DropdownMenu.Content
                            align="end"
                            sideOffset={8}
                            className="z-50 w-56 rounded-xl border border-zinc-200 bg-white p-1 shadow-lg"
                        >
                            <div className="px-3 py-2">
                                <p className="truncate text-xs font-semibold text-zinc-900">
                                    {user.name}
                                </p>
                                <p className="truncate text-[11px] text-zinc-500">
                                    {user.email}
                                </p>
                            </div>

                            <DropdownMenu.Separator className="my-1 h-px bg-zinc-200" />

                            <DropdownMenu.Item asChild>
                                <Link
                                    href="/settings/profile"
                                    className="flex cursor-pointer items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-zinc-700 outline-none hover:bg-zinc-100 focus:bg-zinc-100"
                                >
                                    <UserRound
                                        className="size-4"
                                        aria-hidden="true"
                                    />
                                    Profil Saya
                                </Link>
                            </DropdownMenu.Item>

                            <DropdownMenu.Item asChild>
                                <Link
                                    href="/settings/password"
                                    className="flex cursor-pointer items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-zinc-700 outline-none hover:bg-zinc-100 focus:bg-zinc-100"
                                >
                                    <Settings
                                        className="size-4"
                                        aria-hidden="true"
                                    />
                                    Ubah Kata Sandi
                                </Link>
                            </DropdownMenu.Item>

                            <DropdownMenu.Separator className="my-1 h-px bg-zinc-200" />

                            <DropdownMenu.Item asChild>
                                <Link
                                    href="/logout"
                                    method="post"
                                    as="button"
                                    className="flex w-full cursor-pointer items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-red-700 outline-none hover:bg-red-50 focus:bg-red-50"
                                >
                                    <LogOut
                                        className="size-4"
                                        aria-hidden="true"
                                    />
                                    Keluar
                                </Link>
                            </DropdownMenu.Item>
                        </DropdownMenu.Content>
                    </DropdownMenu.Portal>
                </DropdownMenu.Root>
            ) : null}
        </header>
    );
}
