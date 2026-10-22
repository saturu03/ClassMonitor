import { router } from '@inertiajs/react';
import {
    AlertTriangle,
    MonitorSmartphone,
    RefreshCw,
    School,
    ScreenShare,
    Wifi,
    WifiOff,
} from 'lucide-react';
import { useState, type ReactNode } from 'react';

import { AppShell } from '@/components/layout/AppShell';
import { Badge } from '@/components/ui/Badge';
import { Button } from '@/components/ui/Button';
import { Card, CardBody, CardHeader } from '@/components/ui/Card';
import { EmptyState } from '@/components/ui/State';
import { PageHeader } from '@/components/ui/PageHeader';
import { cn } from '@/lib/utils';
import { formatNumber, formatRelative } from '@/lib/format';
import type { ClassroomSummary, DashboardStats, DeviceSummary } from '@/types';

interface DashboardProps {
    stats: DashboardStats;
    classrooms: ClassroomSummary[];
    devices: DeviceSummary[];
}

function StatCard({
    label,
    value,
    icon,
    accent,
    hint,
}: {
    label: string;
    value: number;
    icon: ReactNode;
    accent: 'navy' | 'emerald' | 'zinc' | 'amber';
    hint?: string;
}) {
    const accents = {
        navy: 'bg-navy-50 text-navy-700 ring-navy-100',
        emerald: 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        zinc: 'bg-zinc-100 text-zinc-600 ring-zinc-200',
        amber: 'bg-amber-50 text-amber-700 ring-amber-100',
    } as const;

    return (
        <Card>
            <CardBody className="flex items-start justify-between gap-4">
                <div className="min-w-0">
                    <p className="text-xs font-medium text-zinc-500">{label}</p>
                    <p className="mt-1 text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums">
                        {formatNumber(value)}
                    </p>
                    {hint ? (
                        <p className="mt-1 text-[11px] text-zinc-500">{hint}</p>
                    ) : null}
                </div>
                <span
                    aria-hidden="true"
                    className={cn(
                        'flex size-10 shrink-0 items-center justify-center rounded-lg ring-1 ring-inset',
                        accents[accent],
                    )}
                >
                    {icon}
                </span>
            </CardBody>
        </Card>
    );
}

function DeviceTile({ device }: { device: DeviceSummary }) {
    return (
        <li
            className={cn(
                'flex flex-col gap-3 rounded-xl border bg-white p-4 shadow-sm transition-colors',
                device.isOnline ? 'border-emerald-200' : 'border-zinc-200',
            )}
        >
            <div className="flex items-start justify-between gap-3">
                <div className="flex min-w-0 items-start gap-3">
                    <span
                        aria-hidden="true"
                        className={cn(
                            'flex size-9 shrink-0 items-center justify-center rounded-lg',
                            device.isOnline
                                ? 'bg-emerald-50 text-emerald-700'
                                : 'bg-zinc-100 text-zinc-500',
                        )}
                    >
                        <MonitorSmartphone className="size-4.5" />
                    </span>
                    <div className="min-w-0">
                        <p className="truncate text-sm font-semibold text-zinc-900">
                            {device.name}
                        </p>
                        <p className="truncate text-[11px] text-zinc-500">
                            {device.classroomName ?? 'Belum ditugaskan'}
                        </p>
                    </div>
                </div>

                <Badge
                    tone={device.isOnline ? 'success' : 'neutral'}
                    dot
                    className="shrink-0"
                >
                    {device.isOnline ? 'Online' : 'Offline'}
                </Badge>
            </div>

            <div className="flex items-center justify-between gap-2 border-t border-zinc-100 pt-3 text-[11px] text-zinc-500">
                <span className="truncate" title={device.hostname ?? undefined}>
                    {device.hostname ?? 'Hostname belum dilaporkan'}
                </span>
                <span className="shrink-0">
                    {device.isOnline
                        ? 'Aktif'
                        : formatRelative(device.lastSeenAt)}
                </span>
            </div>
        </li>
    );
}

export default function Dashboard({
    stats,
    classrooms,
    devices,
}: DashboardProps) {
    const [refreshing, setRefreshing] = useState(false);

    const refresh = () => {
        router.reload({
            only: ['stats', 'classrooms', 'devices'],
            onStart: () => setRefreshing(true),
            onFinish: () => setRefreshing(false),
        });
    };

    return (
        <AppShell title="Dasbor">
            <PageHeader
                title="Dasbor"
                description="Ringkasan komputer laboratorium, status kehadiran, dan sesi pemantauan yang sedang berjalan."
                actions={
                    <Button
                        variant="secondary"
                        size="sm"
                        onClick={refresh}
                        disabled={refreshing}
                    >
                        <RefreshCw
                            className={cn(
                                'size-4',
                                refreshing && 'animate-spin',
                            )}
                            aria-hidden="true"
                        />
                        {refreshing ? 'Menyegarkan…' : 'Segarkan'}
                    </Button>
                }
            />

            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <StatCard
                    label="Total Komputer"
                    value={stats.totalComputers}
                    icon={<MonitorSmartphone className="size-5" />}
                    accent="navy"
                    hint={`${formatNumber(stats.totalClassrooms)} kelas aktif`}
                />
                <StatCard
                    label="Online"
                    value={stats.onlineComputers}
                    icon={<Wifi className="size-5" />}
                    accent="emerald"
                    hint="Heartbeat dalam 60 detik terakhir"
                />
                <StatCard
                    label="Offline"
                    value={stats.offlineComputers}
                    icon={<WifiOff className="size-5" />}
                    accent="zinc"
                    hint="Tidak ada heartbeat terbaru"
                />
                <StatCard
                    label="Sesi Pemantauan"
                    value={stats.activeSessions}
                    icon={<ScreenShare className="size-5" />}
                    accent="amber"
                    hint="Sedang berlangsung"
                />
            </div>

            {stats.pendingDevices > 0 ? (
                <div
                    role="status"
                    className="flex flex-wrap items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3"
                >
                    <AlertTriangle
                        className="mt-0.5 size-4.5 shrink-0 text-amber-700"
                        aria-hidden="true"
                    />
                    <div className="min-w-0 flex-1">
                        <p className="text-sm font-semibold text-amber-900">
                            {formatNumber(stats.pendingDevices)} perangkat
                            menunggu persetujuan
                        </p>
                        <p className="mt-0.5 text-xs text-amber-800">
                            Setujui perangkat di menu Komputer sebelum dapat
                            dipantau. Persetujuan tersedia pada tahap
                            berikutnya.
                        </p>
                    </div>
                </div>
            ) : null}

            <div className="grid grid-cols-1 gap-6 xl:grid-cols-3">
                <Card className="xl:col-span-2">
                    <CardHeader
                        title="Komputer Terpantau"
                        description={`Menampilkan ${formatNumber(devices.length)} perangkat yang sudah disetujui.`}
                        action={
                            <Badge tone="info" dot>
                                {formatNumber(stats.onlineComputers)} online
                            </Badge>
                        }
                    />
                    {devices.length === 0 ? (
                        <EmptyState
                            icon={<MonitorSmartphone className="size-5" />}
                            title="Belum ada komputer terdaftar"
                            description="Instal agen ClassMonitor pada komputer laboratorium lalu setujui perangkat yang muncul."
                        />
                    ) : (
                        <CardBody>
                            <ul className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                {devices.map((device) => (
                                    <DeviceTile
                                        key={device.id}
                                        device={device}
                                    />
                                ))}
                            </ul>
                        </CardBody>
                    )}
                </Card>

                <Card>
                    <CardHeader
                        title="Kelas Anda"
                        description="Ringkasan perangkat per kelas."
                        action={<School className="size-4 text-zinc-400" aria-hidden="true" />}
                    />
                    {classrooms.length === 0 ? (
                        <EmptyState
                            icon={<School className="size-5" />}
                            title="Belum ada kelas"
                            description="Buat kelas untuk mengelompokkan komputer laboratorium."
                        />
                    ) : (
                        <ul className="divide-y divide-zinc-100">
                            {classrooms.map((classroom) => {
                                const ratio =
                                    classroom.deviceCount === 0
                                        ? 0
                                        : Math.round(
                                              (classroom.onlineCount /
                                                  classroom.deviceCount) *
                                                  100,
                                          );

                                return (
                                    <li
                                        key={classroom.id}
                                        className="px-5 py-3.5"
                                    >
                                        <div className="flex items-start justify-between gap-3">
                                            <div className="min-w-0">
                                                <p className="truncate text-sm font-medium text-zinc-900">
                                                    {classroom.name}
                                                </p>
                                                <p className="truncate text-[11px] text-zinc-500">
                                                    {classroom.code}
                                                    {classroom.location
                                                        ? ` · ${classroom.location}`
                                                        : ''}
                                                </p>
                                            </div>
                                            <span className="shrink-0 text-xs text-zinc-500 tabular-nums">
                                                {formatNumber(
                                                    classroom.onlineCount,
                                                )}
                                                /
                                                {formatNumber(
                                                    classroom.deviceCount,
                                                )}
                                            </span>
                                        </div>
                                        <div
                                            className="mt-2 h-1.5 overflow-hidden rounded-full bg-zinc-100"
                                            role="progressbar"
                                            aria-valuenow={ratio}
                                            aria-valuemin={0}
                                            aria-valuemax={100}
                                            aria-label={`${classroom.name}: ${ratio}% komputer online`}
                                        >
                                            <div
                                                className={cn(
                                                    'h-full rounded-full transition-[width]',
                                                    ratio === 100
                                                        ? 'bg-emerald-500'
                                                        : 'bg-navy-600',
                                                )}
                                                style={{ width: `${ratio}%` }}
                                            />
                                        </div>
                                    </li>
                                );
                            })}
                        </ul>
                    )}
                </Card>
            </div>
        </AppShell>
    );
}
