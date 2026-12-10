<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalGuests = Guest::count();
        $emailSent = Guest::whereNotNull('email_sent_at')->count();
        $checkedIn = Guest::whereNotNull('checked_in_at')->count();

        $emailSentPercentage = $totalGuests > 0 ? round(($emailSent / $totalGuests) * 100) : 0;
        $checkedInPercentage = $totalGuests > 0 ? round(($checkedIn / $totalGuests) * 100) : 0;

        return view('admin.dashboard', [
            'totalGuests' => $totalGuests,
            'emailSent' => $emailSent,
            'checkedIn' => $checkedIn,
            'emailSentPercentage' => $emailSentPercentage,
            'checkedInPercentage' => $checkedInPercentage,
        ]);
    }
}
