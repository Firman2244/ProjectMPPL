@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-10 mt-8">
            <h1 class="text-3xl md:text-4xl font-serif text-slate-900 mb-3">Selesaikan Pembayaran</h1>
            <p class="text-slate-500">Reservasi Anda telah disetujui. Selesaikan pembayaran untuk mengonfirmasi meja Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <div class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-slate-100">
                <h3 class="text-xl font-semibold text-slate-900 mb-6 flex items-center">
                    <i data-lucide="wallet" class="h-5 w-5 mr-2 text-blue-600"></i> Metode Pembayaran
                </h3>

                <form action="{{ route('reservation.process_payment', $reservation->id) }}" method="POST" id="paymentForm">
                    @csrf
                    <div class="space-y-4">
                        <label class="flex items-center p-4 border rounded-xl cursor-pointer transition-all border-blue-500 bg-blue-50/50">
                            <input type="radio" name="payment" value="qris" checked class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300" />
                            <div class="ml-4 flex items-center">
                                <i data-lucide="smartphone" class="h-6 w-6 text-slate-600 mr-3"></i>
                                <div>
                                    <div class="font-semibold text-slate-900">QRIS / E-Wallet</div>
                                    <div class="text-xs text-slate-500">Gopay, OVO, Dana, ShopeePay</div>
                                </div>
                            </div>
                        </label>

                        <label class="flex items-center p-4 border rounded-xl cursor-pointer transition-all border-slate-200 hover:border-slate-300">
                            <input type="radio" name="payment" value="transfer" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300" />
                            <div class="ml-4 flex items-center">
                                <i data-lucide="credit-card" class="h-6 w-6 text-slate-600 mr-3"></i>
                                <div>
                                    <div class="font-semibold text-slate-900">Virtual Account Bank</div>
                                    <div class="text-xs text-slate-500">BCA, Mandiri, BNI, BRI</div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div class="mt-8 bg-red-50 p-4 rounded-xl border border-red-100 flex items-start">
                        <i data-lucide="shield-alert" class="h-5 w-5 text-red-600 mt-0.5 mr-3 shrink-0"></i>
                        <p class="text-sm text-red-800 leading-relaxed">
                            <strong>Penting:</strong> Setelah pembayaran selesai, dana <b>TIDAK DAPAT DIKEMBALIKAN (NO REFUND)</b> dalam kondisi apapun. Harap pastikan jadwal Anda sudah sesuai.
                        </p>
                    </div>
                </form>
            </div>

            <div class="bg-slate-900 text-white rounded-2xl p-6 md:p-8 shadow-xl h-fit sticky top-28">
                <h3 class="text-xl font-serif mb-6 border-b border-slate-800 pb-4">Ringkasan Reservasi ({{ $reservation->id }})</h3>

                <div class="space-y-4 mb-8 text-sm">
                    <div class="flex justify-between text-slate-300">
                        <span>Tanggal</span>
                        <span class="text-white font-medium">{{ \Carbon\Carbon::parse($reservation->date)->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-300">
                        <span>Waktu</span>
                        <span class="text-white font-medium">{{ $reservation->time }}</span>
                    </div>
                    <div class="flex justify-between text-slate-300">
                        <span>Tamu</span>
                        <span class="text-white font-medium">{{ $reservation->guests }} Orang</span>
                    </div>
                    <div class="flex justify-between text-slate-300">
                        <span>Status</span>
                        <span class="text-yellow-400 font-medium">Menunggu Pembayaran</span>
                    </div>
                </div>

                <div class="border-t border-slate-800 pt-6 mb-8">
                    <div class="flex justify-between items-end">
                        <span class="text-slate-400">Total Tagihan</span>
                        <span class="text-3xl font-bold text-blue-400">Rp {{ number_format($reservation->total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button onclick="document.getElementById('paymentForm').submit()" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-medium py-4 rounded-xl transition-all flex justify-center items-center shadow-lg shadow-blue-600/20">
                    Bayar & Konfirmasi Sekarang
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    // Simple script to toggle visual active state on payment methods
    document.querySelectorAll('input[name="payment"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('label').forEach(label => {
                if(label.querySelector('input[name="payment"]')) {
                    label.classList.remove('border-blue-500', 'bg-blue-50/50');
                    label.classList.add('border-slate-200');
                }
            });
            this.closest('label').classList.remove('border-slate-200');
            this.closest('label').classList.add('border-blue-500', 'bg-blue-50/50');
        });
    });
</script>
@endsection
