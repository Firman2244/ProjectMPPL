@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-blue-600 mb-6 transition-colors">
            <i data-lucide="arrow-left" class="h-4 w-4 mr-2"></i> KEMBALI KE DASHBOARD
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 pb-6 border-b border-slate-100">
                        <div>
                            <p class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-1">ID Reservasi</p>
                            <h2 class="text-xl font-mono font-bold text-slate-900">{{ $reservation->id }}</h2>
                        </div>
                        <div class="mt-4 md:mt-0">
                            @php
                                $statusText = 'TIDAK DIKETAHUI';
                                $statusColor = 'bg-slate-900 text-white';

                                if($reservation->status == 'awaiting_payment') {
                                    $statusText = 'MENUNGGU PEMBAYARAN';
                                    $statusColor = 'bg-yellow-500 text-white';
                                } elseif($reservation->status == 'pending_approval') {
                                    $statusText = 'PERLU VERIFIKASI ADMIN';
                                    $statusColor = 'bg-blue-600 text-white';
                                } elseif($reservation->status == 'paid') {
                                    $statusText = 'SELESAI / LUNAS';
                                    $statusColor = 'bg-green-600 text-white';
                                } elseif($reservation->status == 'cancelled') {
                                    $statusText = 'DIBATALKAN';
                                    $statusColor = 'bg-red-600 text-white';
                                }
                            @endphp
                            <span class="{{ $statusColor }} text-sm font-bold px-4 py-2 rounded-lg uppercase tracking-widest">
                                {{ $statusText }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between relative px-4">
                        <div class="absolute left-10 right-10 top-1/2 h-0.5 bg-slate-200 -z-10 -translate-y-1/2"></div>

                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold text-sm mb-2 shadow-md">1</div>
                            <span class="text-xs font-bold text-slate-900 uppercase tracking-wider text-center">Pesanan<br>Dibuat</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full {{ ($reservation->status != 'awaiting_payment') ? 'bg-slate-900 text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center font-bold text-sm mb-2">2</div>
                            <span class="text-xs font-bold {{ ($reservation->status != 'awaiting_payment') ? 'text-slate-900' : 'text-slate-400' }} uppercase tracking-wider text-center">Verifikasi<br>Pembayaran</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full {{ $reservation->status == 'paid' ? 'bg-slate-900 text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center font-bold text-sm mb-2">3</div>
                            <span class="text-xs font-bold {{ $reservation->status == 'paid' ? 'text-slate-900' : 'text-slate-400' }} uppercase tracking-wider text-center">Reservasi<br>Selesai</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <h3 class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-6">Detail Reservasi & Menu Pesanan</h3>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8 border-b border-slate-100 pb-6">
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Tanggal</p>
                            <p class="font-bold text-slate-900">{{ \Carbon\Carbon::parse($reservation->date)->translatedFormat('d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Waktu & Durasi</p>
                            <p class="font-bold text-slate-900">{{ $reservation->time }} ({{ $reservation->duration }} Jam)</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Lantai / Posisi</p>
                            <p class="font-bold text-slate-900 uppercase">{{ $reservation->floor }} {{ $reservation->seating ? '- ' . $reservation->seating : '' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Total Tagihan</p>
                            <p class="font-bold text-blue-600 text-lg">Rp {{ number_format($reservation->total, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach($reservation->items as $item)
                        <div class="flex justify-between items-center bg-slate-50 p-3 rounded-xl border border-slate-100">
                            <div class="flex items-center">
                                <div class="font-semibold text-slate-900">{{ $item->menuItem->name ?? 'Menu' }}</div>
                                <div class="text-xs text-slate-400 ml-3">x{{ $item->quantity }}</div>
                            </div>
                            <div class="font-medium text-slate-700">Rp {{ number_format(($item->menuItem->price ?? 0) * $item->quantity, 0, ',', '.') }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <h3 class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-4">Bukti Pembayaran Pelanggan</h3>
                    @if($reservation->payment_receipt)
                        <div class="border border-slate-200 rounded-xl overflow-hidden shadow-sm inline-block max-w-sm">
                            <a href="{{ asset('uploads/receipts/' . $reservation->payment_receipt) }}" target="_blank" title="Klik untuk memperbesar">
                                <img src="{{ asset('uploads/receipts/' . $reservation->payment_receipt) }}" alt="Payment Receipt" class="w-full h-auto object-cover hover:opacity-90 transition-opacity">
                            </a>
                        </div>
                        <p class="text-xs text-slate-400 mt-2"><i data-lucide="info" class="h-3 w-3 inline mr-1"></i>Klik gambar untuk melihat ukuran penuh</p>
                    @else
                        <div class="bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl p-8 text-center text-slate-500 flex flex-col items-center">
                            <i data-lucide="image-off" class="h-10 w-10 mb-2 opacity-50"></i>
                            <p class="text-sm font-medium">Pelanggan belum mengunggah bukti pembayaran</p>
                        </div>
                    @endif
                </div>

            </div>

            <div class="lg:col-span-1">
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm sticky top-28">

                    <div class="mb-8 pb-6 border-b border-slate-100">
                        <h3 class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-4 flex items-center">
                            <i data-lucide="user-check" class="h-4 w-4 mr-2 text-blue-600"></i> Data Pemesan
                        </h3>
                        <div class="space-y-4 text-sm">
                            <div>
                                <p class="text-xs text-slate-400 mb-0.5">Nama Akun</p>
                                <p class="font-bold text-slate-900">{{ $reservation->user->name ?? 'Tidak diketahui' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 mb-0.5">Email</p>
                                <p class="font-medium text-slate-700">{{ $reservation->user->email ?? '-' }}</p>
                            </div>
                            @if($reservation->special_requests)
                            <div class="bg-yellow-50 p-3 rounded-lg border border-yellow-100">
                                <p class="text-xs font-bold text-yellow-800 mb-1 uppercase tracking-wider">Catatan Khusus</p>
                                <p class="text-yellow-900 italic">"{{ $reservation->special_requests }}"</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div>
                        <h3 class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-4 flex items-center">
                            <i data-lucide="shield" class="h-4 w-4 mr-2 text-red-600"></i> Otoritas Admin
                        </h3>

                        @if($reservation->status == 'pending_approval')
                            <p class="text-xs text-slate-500 mb-4 leading-relaxed">Silakan periksa bukti transfer di sebelah kiri. Jika nominal sesuai, klik Setujui.</p>

                            <form action="{{ route('admin.reservation.update_status', $reservation->id) }}" method="POST" class="mb-3">
                                @csrf
                                <input type="hidden" name="status" value="paid">
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl transition-colors flex items-center justify-center shadow-md shadow-green-600/20 text-sm tracking-wide">
                                    <i data-lucide="check-circle" class="h-5 w-5 mr-2"></i> SETUJUI RESERVASI
                                </button>
                            </form>

                            <form action="{{ route('admin.reservation.update_status', $reservation->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menolak reservasi ini? Dana pelanggan harus diretur jika sudah transfer.');" class="w-full bg-white border-2 border-red-200 hover:border-red-600 hover:bg-red-50 text-red-600 font-bold py-2.5 rounded-xl transition-colors flex items-center justify-center text-sm tracking-wide">
                                    <i data-lucide="x-circle" class="h-5 w-5 mr-2"></i> TOLAK & BATALKAN
                                </button>
                            </form>
                        @elseif($reservation->status == 'paid')
                            <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center mb-4">
                                <i data-lucide="check-circle" class="h-8 w-8 text-green-500 mx-auto mb-2"></i>
                                <p class="text-sm font-bold text-green-800">Reservasi Disetujui</p>
                                <p class="text-xs text-green-600 mt-1">Pelanggan telah dinotifikasi.</p>
                            </div>

                            @php
                                $phone = $reservation->user->phone ?? '';
                                if(str_starts_with($phone, '0')) {
                                    $phone = '62' . substr($phone, 1);
                                }
                            @endphp

                            @if($phone)
                            <a href="https://wa.me/{{ $phone }}?text=Halo%20kak%20{{ urlencode($reservation->user->name) }},%20reservasi%20meja%20Anda%20di%20Lugo%20Cafe%20telah%20kami%20konfirmasi.%20Ditunggu%20kedatangannya!" target="_blank" class="w-full bg-[#25D366] hover:bg-green-600 text-white font-bold py-3 rounded-xl transition-colors flex items-center justify-center shadow-md shadow-green-500/20 text-sm tracking-wide">
                                <i data-lucide="message-circle" class="h-5 w-5 mr-2"></i> HUBUNGI VIA WHATSAPP
                            </a>
                            @else
                            <div class="text-center text-xs text-slate-500 italic">Pelanggan tidak mencantumkan nomor HP</div>
                            @endif
                        @elseif($reservation->status == 'cancelled')
                            <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-center">
                                <i data-lucide="x-circle" class="h-8 w-8 text-red-500 mx-auto mb-2"></i>
                                <p class="text-sm font-bold text-red-800">Reservasi Dibatalkan</p>
                                <p class="text-xs text-red-600 mt-1">Aksi final telah diambil.</p>
                            </div>
                        @else
                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-center">
                                <i data-lucide="clock" class="h-8 w-8 text-yellow-500 mx-auto mb-2"></i>
                                <p class="text-sm font-bold text-yellow-800">Menunggu Pelanggan</p>
                                <p class="text-xs text-yellow-700 mt-1">Belum ada bukti yang diunggah.</p>
                            </div>
                        @endif

                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
