import { usePage } from '@inertiajs/react';
import { useEffect, useState, type ReactNode } from 'react';

import { Header } from '@/components/layout/Header';
import { Sidebar } from '@/components/layout/Sidebar';
import type { PageProps } from '@/types';

export function AppShell({
    title,
    children,
}: {
    title: string;
    children: ReactNode;
}) {
    const [sidebarOpen, setSidebarOpen] = useState(false);
    const { flash } = usePage<PageProps>().props;

    // Tutup drawer setiap kali halaman berubah.
    useEffect(() => {
        setSidebarOpen(false);
    }, [title]);

    return (
        <div className="flex min-h-screen bg-zinc-100">
            <Sidebar open={sidebarOpen} onClose={() => setSidebarOpen(false)} />

            <div className="flex min-w-0 flex-1 flex-col">
                <Header
                    title={title}
                    onOpenMenu={() => setSidebarOpen(true)}
                />

                <main className="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    <div className="mx-auto w-full max-w-7xl space-y-6">
                        {flash?.success ? (
                            <div
                                role="status"
                                className="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
                            >
                                {flash.success}
                            </div>
                        ) : null}

                        {flash?.error ? (
                            <div
                                role="alert"
                                className="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
                            >
                                {flash.error}
                            </div>
                        ) : null}

                        {children}
                    </div>
                </main>
            </div>
        </div>
    );
}
