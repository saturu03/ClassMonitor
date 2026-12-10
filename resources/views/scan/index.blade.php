@extends('layouts.scan')

@section('content')
    <div class="space-y-4">
        <div class="rounded-xl border border-slate-800 bg-slate-900 p-4">
            <div class="mb-3 flex items-center justify-between">
                <div>
                    <h1 class="text-base font-semibold text-slate-100">Scan QR Tamu</h1>
                    <p class="text-sm text-slate-400">Arahkan kamera ke QR code pada bukti transaksi tamu.</p>
                </div>
                <span id="scan-status" class="inline-flex items-center rounded-full bg-slate-800 px-2.5 py-1 text-xs font-medium text-slate-200">Siap</span>
            </div>
            <div id="reader" class="overflow-hidden rounded-lg border border-slate-800 bg-slate-950"></div>
            <p class="mt-3 text-xs text-slate-500">Jika kamera tidak muncul, pastikan izin kamera diberikan dan halaman dibuka lewat HTTPS.</p>
        </div>

        <div id="result-card" class="hidden rounded-xl border p-4"></div>

        <div class="rounded-xl border border-slate-800 bg-slate-900 p-4">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-100">Riwayat Scan Terakhir</h2>
                <button type="button" id="clear-history" class="text-xs font-medium text-slate-400 hover:text-white">Bersihkan</button>
            </div>
            <ul id="history-list" class="space-y-2">
                <li id="history-empty" class="text-sm text-slate-500">Belum ada riwayat scan.</li>
            </ul>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    (function () {
        const resultCard = document.getElementById('result-card');
        const historyList = document.getElementById('history-list');
        const historyEmpty = document.getElementById('history-empty');
        const clearHistoryBtn = document.getElementById('clear-history');
        const scanStatus = document.getElementById('scan-status');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const checkInUrl = @json(route('checkin'));
        let isProcessing = false;
        let recentScans = [];
        let lastToken = null;
        let lastTokenAt = 0;

        function setStatus(text) {
            scanStatus.textContent = text;
        }

        function showResult(type, title, message, guest) {
            resultCard.classList.remove('hidden', 'border-slate-800', 'bg-slate-900', 'text-slate-100', 'border-red-900', 'bg-red-950/60', 'text-red-200', 'border-amber-900', 'bg-amber-950/60', 'text-amber-200', 'border-emerald-900', 'bg-emerald-950/60', 'text-emerald-200');
            let icon = 'info';
            let classes = ['border-slate-800', 'bg-slate-900', 'text-slate-100'];
            if (type === 'error') { classes = ['border-red-900', 'bg-red-950/60', 'text-red-200']; icon = 'x-circle'; }
            if (type === 'warning') { classes = ['border-amber-900', 'bg-amber-950/60', 'text-amber-200']; icon = 'alert-triangle'; }
            if (type === 'success') { classes = ['border-emerald-900', 'bg-emerald-950/60', 'text-emerald-200']; icon = 'check-circle-2'; }
            resultCard.classList.add(...classes);

            let guestHtml = '';
            if (guest) {
                guestHtml = `
                    <div class="mt-3 rounded-lg border border-slate-700 bg-slate-950/60 p-3">
                        <p class="text-sm font-semibold">${escapeHtml(guest.name || '-')}</p>
                        <p class="text-sm">Kategori: ${escapeHtml(guest.category || '-')}</p>
                        ${guest.checked_in_at ? `<p class="text-sm">Waktu: ${escapeHtml(guest.checked_in_at)}</p>` : ''}
                    </div>`;
            }

            resultCard.innerHTML = `
                <div class="flex items-start gap-3">
                    <i data-lucide="${icon}" class="mt-0.5 h-5 w-5"></i>
                    <div class="flex-1">
                        <p class="font-semibold">${escapeHtml(title)}</p>
                        <p class="text-sm">${escapeHtml(message)}</p>
                        ${guestHtml}
                    </div>
                </div>`;
            lucide.createIcons();
        }

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, function (m) {
                return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'})[m];
            });
        }

        function addHistory(item) {
            recentScans.unshift(item);
            recentScans = recentScans.slice(0, 5);
            renderHistory();
        }

        function renderHistory() {
            historyList.innerHTML = '';
            if (recentScans.length === 0) {
                const li = document.createElement('li');
                li.className = 'text-sm text-slate-500';
                li.textContent = 'Belum ada riwayat scan.';
                historyList.appendChild(li);
                return;
            }
            recentScans.forEach((item) => {
                const li = document.createElement('li');
                const color = item.status === 'success' ? 'border-emerald-900 bg-emerald-950/50' : (item.status === 'warning' ? 'border-amber-900 bg-amber-950/50' : 'border-red-900 bg-red-950/50');
                const badge = item.status === 'success' ? 'bg-emerald-900/60 text-emerald-200' : (item.status === 'warning' ? 'bg-amber-900/60 text-amber-200' : 'bg-red-900/60 text-red-200');
                li.className = `rounded-lg border ${color} p-3`;
                li.innerHTML = `
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-medium text-slate-100">${escapeHtml(item.name)}</p>
                            <p class="text-xs text-slate-400">${escapeHtml(item.detail)}</p>
                        </div>
                        <span class="inline-flex rounded-full ${badge} px-2 py-0.5 text-xs font-medium">${escapeHtml(item.time)}</span>
                    </div>`;
                historyList.appendChild(li);
            });
        }

        clearHistoryBtn.addEventListener('click', function () {
            recentScans = [];
            renderHistory();
        });

        async function handleScan(decodedText) {
            const now = Date.now();
            if (isProcessing) return;
            if (decodedText === lastToken && (now - lastTokenAt) < 3000) return;
            isProcessing = true;
            lastToken = decodedText;
            lastTokenAt = now;
            setStatus('Memproses...');

            try {
                const response = await fetch(checkInUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ qr_token: decodedText })
                });
                const data = await response.json();
                const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

                if (data.status === 'success') {
                    showResult('success', 'Check-in Berhasil', `Tamu ${data.guest.name} (${data.guest.category}) berhasil check-in.`, data.guest);
                    addHistory({ status: 'success', name: data.guest.name, detail: `Kategori: ${data.guest.category} · Berhasil check-in`, time });
                } else if (data.status === 'warning') {
                    showResult('warning', 'Sudah Check-In', data.message, data.guest);
                    addHistory({ status: 'warning', name: data.guest?.name || 'Tamu', detail: data.message, time });
                } else {
                    showResult('error', 'QR Tidak Valid', data.message || 'QR Code tidak valid', null);
                    addHistory({ status: 'error', name: 'QR Tidak Valid', detail: data.message || 'QR Code tidak valid', time });
                }
            } catch (e) {
                showResult('error', 'Terjadi Kesalahan', 'Gagal memproses check-in. Periksa koneksi dan coba lagi.', null);
                addHistory({ status: 'error', name: 'Kesalahan', detail: 'Gagal memproses check-in.', time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) });
            } finally {
                setTimeout(() => { isProcessing = false; setStatus('Siap'); }, 1500);
            }
        }

        function onScanFailure(error) {
            // ignore scan frame errors
        }

        document.addEventListener('DOMContentLoaded', function () {
            if (!window.isSecureContext) {
                showResult('error', 'Kamera Tidak Aktif', 'Akses kamera hanya diizinkan lewat HTTPS. Buka ' + window.location.href.replace(/^http:/, 'https:') + ' lalu coba lagi.', null);
                return;
            }

            if (typeof Html5Qrcode === 'undefined') {
                showResult('error', 'Library Gagal Dimuat', 'Script pemindai QR gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.', null);
                return;
            }

            const html5QrCode = new Html5Qrcode("reader");
            const config = { fps: 10, qrbox: { width: 250, height: 250 }, rememberLastUsedCamera: true };

            Html5Qrcode.getCameras().then(cameras => {
                if (cameras && cameras.length) {
                    const preferred = cameras.find(c => /back|rear|environment/i.test(c.label)) || cameras[cameras.length - 1];
                    html5QrCode.start(preferred.id, config, handleScan, onScanFailure).catch(err => {
                        showResult('error', 'Kamera Gagal', 'Tidak dapat mengakses kamera: ' + err, null);
                    });
                } else {
                    showResult('error', 'Kamera Tidak Ditemukan', 'Perangkat tidak memiliki kamera yang dapat digunakan.', null);
                }
            }).catch(err => {
                showResult('error', 'Izin Kamera Ditolak', 'Tidak dapat mengakses kamera. Izinkan akses kamera di browser.', null);
            });
        });
    })();
</script>
@endpush
