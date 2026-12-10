<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'qr_token' => ['required', 'string'],
        ]);

        $guest = Guest::where('qr_token', $validated['qr_token'])->first();

        if (! $guest) {
            return response()->json([
                'status' => 'error',
                'message' => 'QR Code tidak valid',
            ], 404);
        }

        if ($guest->checked_in_at) {
            return response()->json([
                'status' => 'warning',
                'message' => 'Tamu ' . $guest->name . ' sudah check-in pada ' . $guest->checked_in_at->format('H:i') . '.',
                'guest' => [
                    'name' => $guest->name,
                    'category' => $guest->category,
                    'checked_in_at' => $guest->checked_in_at->format('H:i'),
                ],
            ], 409);
        }

        $guest->update(['checked_in_at' => now()]);
        $guest->refresh();

        return response()->json([
            'status' => 'success',
            'message' => 'Check-in berhasil.',
            'guest' => [
                'name' => $guest->name,
                'category' => $guest->category,
                'checked_in_at' => $guest->checked_in_at->format('H:i'),
            ],
        ]);
    }
}
