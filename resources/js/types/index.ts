export type UserRole = 'admin' | 'teacher';

export type ClassroomRole = 'owner' | 'teacher' | 'observer';

export type DeviceStatus = 'pending' | 'approved' | 'disabled';

export type MonitoringSessionStatus = 'pending' | 'active' | 'stopped' | 'expired';

export interface AuthUser {
    id: number;
    name: string;
    email: string;
    role: UserRole;
}

export interface FlashMessages {
    success?: string | null;
    error?: string | null;
}

export interface PageProps {
    [key: string]: unknown;
    auth: {
        user: AuthUser | null;
    };
    flash: FlashMessages;
    app: {
        name: string;
        locale: string;
    };
}

export interface DashboardStats {
    totalComputers: number;
    onlineComputers: number;
    offlineComputers: number;
    activeSessions: number;
    pendingDevices: number;
    totalClassrooms: number;
}

export interface ClassroomSummary {
    id: number;
    name: string;
    code: string;
    location: string | null;
    deviceCount: number;
    onlineCount: number;
}

export interface DeviceSummary {
    id: number;
    uuid: string;
    name: string;
    hostname: string | null;
    classroomId: number | null;
    classroomName: string | null;
    status: DeviceStatus;
    isOnline: boolean;
    lastSeenAt: string | null;
}

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface Paginated<T> {
    data: T[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}
