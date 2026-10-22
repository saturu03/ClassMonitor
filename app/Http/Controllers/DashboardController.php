<?php

namespace App\Http\Controllers;

use App\Enums\DeviceStatus;
use App\Enums\MonitoringSessionStatus;
use App\Models\Classroom;
use App\Models\Device;
use App\Models\MonitoringSession;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $classroomIds = $user->isAdmin()
            ? null
            : $user->classrooms()->pluck('classrooms.id')->all();

        $classroomsQuery = Classroom::query()
            ->where('is_active', true)
            ->when($classroomIds !== null, fn (Builder $query) => $query->whereIn('id', $classroomIds));

        $devicesQuery = Device::query()
            ->when($classroomIds !== null, fn (Builder $query) => $query->whereIn('classroom_id', $classroomIds));

        $approvedQuery = (clone $devicesQuery)->where('status', DeviceStatus::Approved);

        $totalComputers = (clone $approvedQuery)->count();
        $onlineComputers = (clone $approvedQuery)->online()->count();
        $pendingDevices = (clone $devicesQuery)->where('status', DeviceStatus::Pending)->count();

        $activeSessions = MonitoringSession::query()
            ->where('status', MonitoringSessionStatus::Active)
            ->when($classroomIds !== null, fn (Builder $query) => $query->whereIn('classroom_id', $classroomIds))
            ->count();

        $classrooms = (clone $classroomsQuery)
            ->withCount([
                'devices as device_count' => fn (Builder $query) => $query->where('status', DeviceStatus::Approved),
                'devices as online_count' => fn (Builder $query) => $query->where('status', DeviceStatus::Approved)->online(),
            ])
            ->orderBy('name')
            ->get()
            ->map(fn (Classroom $classroom) => [
                'id' => $classroom->id,
                'name' => $classroom->name,
                'code' => $classroom->code,
                'location' => $classroom->location,
                'deviceCount' => (int) $classroom->device_count,
                'onlineCount' => (int) $classroom->online_count,
            ]);

        $devices = (clone $approvedQuery)
            ->with('classroom:id,name')
            ->orderByDesc('last_seen_at')
            ->orderBy('name')
            ->limit(12)
            ->get()
            ->map(fn (Device $device) => [
                'id' => $device->id,
                'uuid' => $device->uuid,
                'name' => $device->name,
                'hostname' => $device->hostname,
                'classroomId' => $device->classroom_id,
                'classroomName' => $device->classroom?->name,
                'status' => $device->status->value,
                'isOnline' => $device->isOnline(),
                'lastSeenAt' => $device->last_seen_at?->toIso8601String(),
            ]);

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalComputers' => $totalComputers,
                'onlineComputers' => $onlineComputers,
                'offlineComputers' => max($totalComputers - $onlineComputers, 0),
                'activeSessions' => $activeSessions,
                'pendingDevices' => $pendingDevices,
                'totalClassrooms' => (clone $classroomsQuery)->count(),
            ],
            'classrooms' => $classrooms,
            'devices' => $devices,
        ]);
    }
}
