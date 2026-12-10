<?php

use App\Mail\PaymentReceiptMail;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

function makeGuest(array $attributes = []): Guest
{
    return Guest::create(array_merge([
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'category' => 'VIP',
    ], $attributes));
}

test('admin dashboard shows the required statistics', function () {
    $admin = User::factory()->admin()->create();
    $first = makeGuest(['email' => 'a@example.com']);
    makeGuest(['email' => 'b@example.com']);
    $first->update(['email_sent_at' => now(), 'checked_in_at' => now()]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Total Pelanggan/Tamu')
        ->assertSee('Email Bukti Transaksi Terkirim')
        ->assertSee('Sudah Check-In');
});

test('admin can send a payment receipt and the timestamp is saved', function () {
    Mail::fake();

    $admin = User::factory()->admin()->create();
    $guest = makeGuest();

    $this->actingAs($admin)
        ->post(route('admin.guests.send-email', $guest))
        ->assertRedirect();

    Mail::assertSent(PaymentReceiptMail::class, fn (PaymentReceiptMail $mail) => $mail->guest->is($guest));
    expect($guest->fresh()->email_sent_at)->not->toBeNull();
});

test('payment receipt embeds the qr code inline and shows lunas status', function () {
    $guest = makeGuest();

    $html = (new PaymentReceiptMail($guest))->render();

    expect($html)
        ->toContain('LUNAS / TERVERIFIKASI')
        ->toContain('No. Referensi')
        ->toContain('data:image/png;base64');
});

test('scan page is available to admin and petugas and requires auth', function () {
    $petugas = User::factory()->create();
    $admin = User::factory()->admin()->create();

    $this->get(route('scan.index'))->assertRedirect(route('login'));
    $this->actingAs($petugas)->get(route('scan.index'))->assertOk();
    $this->actingAs($admin)->get(route('scan.index'))->assertOk();

    $this->actingAs($petugas)
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('scan.index'));
});

test('check-in endpoint handles invalid, success, and duplicate scans', function () {
    $petugas = User::factory()->create();
    $guest = makeGuest();

    $this->actingAs($petugas)
        ->postJson(route('checkin'), ['qr_token' => 'token-tidak-ada'])
        ->assertNotFound()
        ->assertJson(['status' => 'error']);

    $this->actingAs($petugas)
        ->postJson(route('checkin'), ['qr_token' => $guest->qr_token])
        ->assertOk()
        ->assertJson(['status' => 'success', 'guest' => ['name' => 'Budi Santoso']]);

    expect($guest->fresh()->checked_in_at)->not->toBeNull();

    $this->actingAs($petugas)
        ->postJson(route('checkin'), ['qr_token' => $guest->qr_token])
        ->assertStatus(409)
        ->assertJson(['status' => 'warning']);
});

test('admin can create and search guests', function () {
    $admin = User::factory()->admin()->create();
    Mail::fake();

    $this->actingAs($admin)
        ->post(route('admin.guests.store'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'category' => 'Reguler',
            'send_email' => true,
        ])
        ->assertRedirect(route('admin.guests.index'));

    $guest = Guest::where('email', 'siti@example.com')->first();
    expect($guest)->not->toBeNull()
        ->and($guest->qr_token)->not->toBeEmpty()
        ->and($guest->fresh()->email_sent_at)->not->toBeNull();

    Mail::assertSent(PaymentReceiptMail::class, fn (PaymentReceiptMail $mail) => $mail->guest->is($guest));

    $this->actingAs($admin)
        ->get(route('admin.guests.index', ['search' => 'Siti']))
        ->assertOk()
        ->assertSee('Siti Aminah')
        ->assertSee('LUNAS / TERVERIFIKASI');
});

test('admin can create a guest without sending email when the checkbox is unchecked', function () {
    $admin = User::factory()->admin()->create();
    Mail::fake();

    $this->actingAs($admin)
        ->post(route('admin.guests.store'), [
            'name' => 'Tanpa Email',
            'email' => 'tanpa@example.com',
            'category' => 'Reguler',
        ])
        ->assertRedirect(route('admin.guests.index'));

    $guest = Guest::where('email', 'tanpa@example.com')->first();
    expect($guest->fresh()->email_sent_at)->toBeNull();

    Mail::assertNothingSent();
});

test('bulk email targets every guest by default and optionally only unsent guests', function () {
    $admin = User::factory()->admin()->create();
    $unsent = makeGuest(['email' => 'unsent@example.com']);
    $alreadySent = makeGuest(['email' => 'sent@example.com']);
    $alreadySent->update(['email_sent_at' => now()]);

    Mail::fake();

    $this->actingAs($admin)
        ->post(route('admin.guests.send-bulk-email'))
        ->assertRedirect()
        ->assertSessionHas('success', 'Bukti transaksi terkirim: 2 tamu.');

    Mail::assertSent(PaymentReceiptMail::class, 2);
    expect($unsent->fresh()->email_sent_at)->not->toBeNull();

    $unsent->update(['email_sent_at' => null]);
    Mail::fake();

    $this->actingAs($admin)
        ->post(route('admin.guests.send-bulk-email'), ['only_unsent' => true])
        ->assertRedirect()
        ->assertSessionHas('success', 'Bukti transaksi terkirim: 1 tamu.');

    Mail::assertSent(PaymentReceiptMail::class, 1);
});
