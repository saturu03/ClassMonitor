<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Transaksi</title>
</head>
<body style="margin:0; padding:0; background-color:#f8fafc; font-family:'Segoe UI', Arial, sans-serif; color:#0f172a;">
    @php
        $reference = 'TRX-'.strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', (string) $guest->qr_token), 0, 10));
        $transactionDate = ($guest->created_at ?? now())->translatedFormat('d F Y');
        $qrSource = $message->embedData(
            \App\Support\QrCode::png($guest->qr_token, 220, 1),
            'qrcode.png',
            'image/png'
        );
    @endphp

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background-color:#ffffff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td style="padding:32px 32px 20px 32px; text-align:center; border-bottom:1px solid #e2e8f0;">
                            <p style="margin:0 0 8px 0; font-size:12px; letter-spacing:2px; text-transform:uppercase; color:#64748b; font-weight:600;">Bukti Transaksi</p>
                            <h1 style="margin:0; font-size:24px; line-height:1.3; color:#0f172a; font-weight:600;">Pembayaran Anda Telah Terverifikasi</h1>
                            <p style="margin:8px 0 0 0; font-size:14px; color:#475569;">Simpan email ini sebagai bukti pembayaran dan tiket masuk event.</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:28px 32px;">
                            <p style="margin:0 0 8px 0; font-size:16px; color:#0f172a;">Halo, <strong>{{ $guest->name }}</strong></p>
                            <p style="margin:0 0 20px 0; font-size:15px; line-height:1.7; color:#334155;">
                                Terima kasih, pembayaran Anda sudah kami terima dan verifikasi. Tunjukkan QR code di bawah ini kepada petugas saat check-in di hari acara.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 16px 0; border:1px solid #e2e8f0; border-radius:8px;">
                                <tr>
                                    <td style="padding:14px 16px; border-bottom:1px solid #e2e8f0; font-size:14px; color:#64748b; width:150px;">No. Referensi</td>
                                    <td style="padding:14px 16px; border-bottom:1px solid #e2e8f0; font-size:14px; color:#0f172a; font-weight:600;">{{ $reference }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 16px; border-bottom:1px solid #e2e8f0; font-size:14px; color:#64748b;">Nama Pelanggan</td>
                                    <td style="padding:14px 16px; border-bottom:1px solid #e2e8f0; font-size:14px; color:#0f172a; font-weight:600;">{{ $guest->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 16px; border-bottom:1px solid #e2e8f0; font-size:14px; color:#64748b;">Email</td>
                                    <td style="padding:14px 16px; border-bottom:1px solid #e2e8f0; font-size:14px; color:#0f172a;">{{ $guest->email }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 16px; border-bottom:1px solid #e2e8f0; font-size:14px; color:#64748b;">Kategori</td>
                                    <td style="padding:14px 16px; border-bottom:1px solid #e2e8f0; font-size:14px; color:#0f172a;">
                                        @if(strtolower($guest->category) === 'vip')
                                            <span style="display:inline-block; padding:4px 10px; border-radius:9999px; background-color:#fef3c7; color:#92400e; font-size:12px; font-weight:600;">{{ $guest->category }}</span>
                                        @else
                                            <span style="display:inline-block; padding:4px 10px; border-radius:9999px; background-color:#f1f5f9; color:#334155; font-size:12px; font-weight:600;">{{ $guest->category }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 16px; border-bottom:1px solid #e2e8f0; font-size:14px; color:#64748b;">Tanggal</td>
                                    <td style="padding:14px 16px; border-bottom:1px solid #e2e8f0; font-size:14px; color:#0f172a;">{{ $transactionDate }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 16px; font-size:14px; color:#64748b;">Status</td>
                                    <td style="padding:14px 16px; font-size:14px;">
                                        <span style="display:inline-block; padding:4px 10px; border-radius:9999px; background-color:#d1fae5; color:#065f46; font-size:12px; font-weight:700; letter-spacing:0.5px;">LUNAS / TERVERIFIKASI</span>
                                    </td>
                                </tr>
                            </table>

                            <div style="text-align:center; margin:24px 0 8px 0;">
                                <p style="margin:0 0 12px 0; font-size:14px; color:#475569; font-weight:600;">QR Code Check-In</p>
                                <div style="display:inline-block; padding:12px; border:1px solid #e2e8f0; border-radius:8px; background-color:#ffffff;">
                                    <img src="{{ $qrSource }}" alt="QR Code Check-In" width="220" height="220" style="display:block; width:220px; height:220px;">
                                </div>
                                <p style="margin:12px 0 0 0; font-size:12px; color:#64748b;">Tunjukkan QR code ini kepada petugas saat melakukan check-in.</p>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 32px; background-color:#f8fafc; border-top:1px solid #e2e8f0; text-align:center;">
                            <p style="margin:0; font-size:12px; color:#64748b;">Email ini dikirim secara otomatis. Mohon tidak membalas email ini.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
