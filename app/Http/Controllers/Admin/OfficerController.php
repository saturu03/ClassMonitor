<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class OfficerController extends Controller
{
    public function index(): View
    {
        $officers = User::query()
            ->where('role', UserRole::Petugas->value)
            ->latest()
            ->paginate(10);

        return view('admin.officers.index', [
            'officers' => $officers,
        ]);
    }

    public function create(): View
    {
        return view('admin.officers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->role = UserRole::Petugas;
        $user->email_verified_at = now();
        $user->save();

        return redirect()->route('admin.officers.index')->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    public function destroy(User $officer): RedirectResponse
    {
        if (($officer->role?->value ?? $officer->role) !== UserRole::Petugas->value) {
            return back()->with('error', 'Hanya akun petugas yang dapat dihapus dari halaman ini.');
        }

        if (auth()->id() === $officer->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $officer->delete();

        return redirect()->route('admin.officers.index')->with('success', 'Akun petugas berhasil dihapus.');
    }
}
