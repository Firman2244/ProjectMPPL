@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-500 tracking-wider uppercase mb-1">Panel Kendali</p>
                <h1 class="text-3xl font-bold text-slate-900">Dashboard Admin</h1>
            </div>
        </div>

        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm">
            <i data-lucide="check-circle" class="h-5 w-5 mr-2"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h2 class="font-bold text-slate-800">Daftar Antrean Reservasi</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-xs font-bold text-slate-400 tracking-widest uppercase border-b border-slate-100 bg-white">
                            <th class="p-4 pl-6">ID & Pelanggan</th>
                            <th class="p-4">Jadwal Meja</th>
                            <th class="p-4">Tagihan</th>
                            <th class="p-4 text-center">Bukti Transfer</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 pr-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($reservations as $res)
                        <tr class="border-b border-slate-50 hover:bg-slate-50 transition-colors">

                            <td class="p-4 pl-6">
                                <p class="font-mono text-xs text-slate-500 mb-1">{{ $res->id }}</p>
                                <p class="font-bold text-slate-900">{{ $res->customer_name }}</p>
                            </td>

                            <td class="p-4">
                                <p class="text-slate-900 font-medium">{{ \Carbon\Carbon::parse($res->date)->translatedFormat('d M Y') }}</p>
                                <p class="text-xs text-slate-500">{{ $res->time }} ({{ $res->duration }} Jam)</p>
                            </td>

                            <td class="p-4 font-semibold text-slate-900">
                                Rp {{ number_format($res->total, 0, ',', '.') }}
                            </td>

                            <td class="p-4 text-center">
                                @if($res->payment_receipt)
                                    <a href="{{ asset('uploads/receipts/' . $res->payment_receipt) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold border border-blue-200 hover:bg-blue-100 transition-colors">
                                        <i data-lucide="image" class="h-3 w-3 mr-1.5"></i> LIHAT
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400 italic">Belum ada</span>
                                @endif
                            </td>

                            <td class="p-4">
                                @php
                                    $statusText = 'TIDAK DIKETAHUI';
                                    $statusColor = 'bg-slate-200 text-slate-800';

                                    if($res->status == 'awaiting_payment') {
                                        $statusText = 'MENUNGGU BAYAR';
                                        $statusColor = 'bg-yellow-100 text-yellow-700';
                                    } elseif($res->status == 'pending_approval') {
                                        $statusText = 'PERLU VERIFIKASI';
                                        $statusColor = 'bg-blue-100 text-blue-700';
                                    } elseif($res->status == 'paid') {
                                        $statusText = 'DISETUJUI';
                                        $statusColor = 'bg-green-100 text-green-700';
                                    } elseif($res->status == 'cancelled') {
                                        $statusText = 'DIBATALKAN';
                                        $statusColor = 'bg-red-100 text-red-700';
                                    }
                                @endphp
                                <span class="{{ $statusColor }} text-[10px] font-bold px-3 py-1.5 rounded-md uppercase tracking-wider">
                                    {{ $statusText }}
                                </span>
                            </td>

                            <td class="p-4 pr-6 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    @php
                                        $phone = $res->user->phone ?? '';
                                        if(str_starts_with($phone, '0')) {
                                            $phone = '62' . substr($phone, 1);
                                        }

                                        if($res->status == 'pending_approval') {
                                            $whatsappMsg = "Halo kak " . $res->customer_name . ", pembayaran transaksi " . $res->id . " sedang kami verifikasi ya. Mohon ditunggu.";
                                        } elseif($res->status == 'paid') {
                                            $whatsappMsg = "Halo kak " . $res->customer_name . ", reservasi meja Anda " . $res->id . " di Lugo Cafe telah kami konfirmasi. Ditunggu kedatangannya!";
                                        } elseif($res->status == 'awaiting_payment') {
                                            $whatsappMsg = "Halo kak " . $res->customer_name . ", jangan lupa selesaikan pembayaran untuk reservasi meja Anda " . $res->id . " sebelum batas waktu habis ya.";
                                        } else {
                                            $whatsappMsg = "Halo kak " . $res->customer_name . ", terkait reservasi Anda dengan ID " . $res->id . ".";
                                        }
                                    @endphp

                                    @if($phone)
                                        <a href="https://wa.me/{{ $phone }}?text={{ urlencode($whatsappMsg) }}" target="_blank" class="bg-emerald-500 hover:bg-emerald-600 text-white p-2 rounded-lg transition-colors shadow-sm" title="Chat WhatsApp">
                                            <i data-lucide="message-circle" class="h-4 w-4"></i>
                                        </a>
                                    @endif

                                    <a href="{{ route('admin.reservation.show', $res->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg transition-colors shadow-sm text-xs font-bold tracking-wide flex items-center">
                                        <i data-lucide="eye" class="h-4 w-4 mr-1.5"></i> DETAIL
                                    </a>

                                    @if($res->status == 'pending_approval')
                                        <form action="{{ route('admin.reservation.update_status', $res->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="paid">
                                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white p-2 rounded-lg transition-colors shadow-sm" title="Setujui Reservasi">
                                                <i data-lucide="check" class="h-4 w-4"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.reservation.update_status', $res->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-lg transition-colors shadow-sm" title="Tolak / Batal" onclick="return confirm('Tolak pesanan dan kembalikan dana pelanggan ini?');">
                                                <i data-lucide="x" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500">
                                Belum ada antrean reservasi masuk.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100 bg-slate-50 flex items-center justify-between text-sm text-slate-500">
                <span>Total: {{ $reservations->count() }} data reservasi</span>
            </div>
        </div>

    </div>
</div>
@endsection
