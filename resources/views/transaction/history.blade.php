@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-8">
            <p class="text-sm font-semibold text-slate-500 tracking-wider uppercase mb-1">Seluruh Catatan Transaksi</p>
            <h1 class="text-3xl font-bold text-slate-900">Riwayat Reservasi</h1>
        </div>

        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center">
            <i data-lucide="check-circle" class="h-5 w-5 mr-2"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        @endif

        <div class="flex space-x-6 border-b border-slate-200 mb-6">
            <button class="pb-3 border-b-2 border-blue-600 text-blue-600 font-semibold text-sm flex items-center">
                <i data-lucide="coffee" class="h-4 w-4 mr-2"></i> RESERVASI CAFE
            </button>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <input type="text" placeholder="Cari ID Reservasi..." class="px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm w-64 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-xs font-bold text-slate-400 tracking-widest uppercase border-b border-slate-100 bg-white">
                            <th class="p-4 pl-6">ID Reservasi</th>
                            <th class="p-4">Tanggal Kedatangan</th>
                            <th class="p-4">Total Tagihan</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Dibuat Pada</th>
                            <th class="p-4 pr-6 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($reservations as $res)
                        <tr class="border-b border-slate-50 hover:bg-slate-50 transition-colors">
                            <td class="p-4 pl-6 font-mono text-slate-600">{{ $res->id }}</td>
                            <td class="p-4 text-slate-900 font-medium">{{ \Carbon\Carbon::parse($res->date)->translatedFormat('d M Y') }}, {{ $res->time }}</td>
                            <td class="p-4 font-semibold text-slate-900">Rp {{ number_format($res->total, 0, ',', '.') }}</td>
                            <td class="p-4">
                                @php
                                    $statusText = 'TIDAK DIKETAHUI';
                                    $statusColor = 'bg-slate-200 text-slate-800';
                                    if($res->status == 'awaiting_payment') {
                                        $statusText = 'MENUNGGU PEMBAYARAN';
                                        $statusColor = 'bg-red-100 text-red-700';
                                    } elseif($res->status == 'pending_approval') {
                                        $statusText = 'MENUNGGU VERIFIKASI';
                                        $statusColor = 'bg-yellow-100 text-yellow-700';
                                    } elseif($res->status == 'paid') {
                                        $statusText = 'SELESAI';
                                        $statusColor = 'bg-black text-white';
                                    }
                                @endphp
                                <span class="{{ $statusColor }} text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                    {{ $statusText }}
                                </span>
                            </td>
                            <td class="p-4 text-slate-500">{{ $res->created_at->format('d/m/Y') }}</td>
                            <td class="p-4 pr-6 text-right">
                                <a href="{{ route('reservation.payment', $res->id) }}" class="text-blue-600 font-bold hover:text-blue-800 text-xs tracking-wider">BUKA</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500">
                                Belum ada riwayat transaksi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100 bg-slate-50 flex items-center justify-between text-sm text-slate-500">
                <span>Menampilkan {{ $reservations->count() }} transaksi</span>
            </div>
        </div>

    </div>
</div>
@endsection
