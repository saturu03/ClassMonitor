<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PaymentReceiptMail;
use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $guests = Guest::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.guests.index', [
            'guests' => $guests,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.guests.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
        ]);

        $guest = Guest::create($validated);

        if (! $request->boolean('send_email')) {
            return redirect()->route('admin.guests.index')->with('success', 'Tamu berhasil ditambahkan.');
        }

        if ($this->sendReceipt($guest)) {
            return redirect()->route('admin.guests.index')->with(
                'success',
                'Tamu berhasil ditambahkan dan bukti transaksi dikirim ke '.$guest->email.'.'
            );
        }

        return redirect()->route('admin.guests.index')->with(
            'error',
            'Tamu berhasil ditambahkan, tetapi email gagal dikirim. Periksa konfigurasi mail.'
        );
    }

    public function edit(Guest $guest): View
    {
        return view('admin.guests.edit', [
            'guest' => $guest,
        ]);
    }

    public function update(Request $request, Guest $guest): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
        ]);

        $guest->update($validated);

        return redirect()->route('admin.guests.index')->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        $guest->delete();

        return redirect()->route('admin.guests.index')->with('success', 'Tamu berhasil dihapus.');
    }

    public function sendEmail(Guest $guest): RedirectResponse
    {
        if ($this->sendReceipt($guest)) {
            return back()->with('success', 'Bukti transaksi & QR code berhasil dikirim ke '.$guest->email.'.');
        }

        return back()->with('error', 'Gagal mengirim email ke '.$guest->email.'. Periksa konfigurasi mail.');
    }

    public function sendBulkEmail(Request $request): RedirectResponse
    {
        $onlyUnsent = $request->boolean('only_unsent');

        $guests = Guest::query()
            ->when($onlyUnsent, fn ($query) => $query->whereNull('email_sent_at'))
            ->get();

        if ($guests->isEmpty()) {
            return back()->with('success', $onlyUnsent
                ? 'Semua tamu sudah menerima bukti transaksi.'
                : 'Belum ada tamu yang bisa dikirimi email.');
        }

        $sent = 0;
        $failed = 0;

        foreach ($guests as $guest) {
            $this->sendReceipt($guest) ? $sent++ : $failed++;
        }

        $message = "Bukti transaksi terkirim: {$sent} tamu.";
        if ($failed > 0) {
            $message .= " Gagal: {$failed} tamu.";
        }

        return back()->with($failed > 0 ? 'error' : 'success', $message);
    }

    private function sendReceipt(Guest $guest): bool
    {
        try {
            Mail::to($guest->email)->send(new PaymentReceiptMail($guest));
            $guest->update(['email_sent_at' => now()]);

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
