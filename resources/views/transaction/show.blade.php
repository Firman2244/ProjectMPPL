@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <a href="{{ route('reservation.history') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-blue-600 mb-6 transition-colors">
            <i data-lucide="arrow-left" class="h-4 w-4 mr-2"></i> KEMBALI KE RIWAYAT
        </a>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center">
                <i data-lucide="check-circle" class="h-5 w-5 mr-2"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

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

                                $isExpired = false;
                                if($reservation->status == 'awaiting_payment') {
                                    $expiresAt = $reservation->created_at->addMinutes(60);
                                    $isExpired = now()->greaterThanOrEqualTo($expiresAt);
                                }

                                if($isExpired || $reservation->status == 'cancelled') {
                                    $statusText = 'DIBATALKAN';
                                    $statusColor = 'bg-red-600 text-white';
                                } elseif($reservation->status == 'awaiting_payment') {
                                    $statusText = 'MENUNGGU PEMBAYARAN';
                                    $statusColor = 'bg-yellow-500 text-white';
                                } elseif($reservation->status == 'pending_approval') {
                                    $statusText = 'MENUNGGU VERIFIKASI';
                                    $statusColor = 'bg-blue-600 text-white';
                                } elseif($reservation->status == 'paid') {
                                    $statusText = 'SELESAI / LUNAS';
                                    $statusColor = 'bg-green-600 text-white';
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
                            <div class="w-8 h-8 rounded-full {{ ($reservation->status != 'awaiting_payment' || $isExpired) ? 'bg-slate-900 text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center font-bold text-sm mb-2">2</div>
                            <span class="text-xs font-bold {{ ($reservation->status != 'awaiting_payment' || $isExpired) ? 'text-slate-900' : 'text-slate-400' }} uppercase tracking-wider text-center">Verifikasi<br>Pembayaran</span>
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
                            <p class="text-xs text-slate-500 mb-1">Lantai / Posisi Meja</p>
                            <p class="font-bold text-slate-900" class="uppercase">{{ $reservation->floor }} {{ $reservation->seating ? '- ' . $reservation->seating : '' }}</p>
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

                @if($reservation->payment_receipt)
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <h3 class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-4">Bukti yang Telah Diunggah</h3>
                    <div class="max-w-xs border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                        <img src="{{ asset('uploads/receipts/' . $reservation->payment_receipt) }}" alt="Payment Receipt" class="w-full h-auto object-cover">
                    </div>
                </div>
                @endif

                @if($reservation->status == 'paid')
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <h3 class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-4">Berikan Ulasan Anda</h3>

                    @php
                        $hasReviewed = \App\Models\Review::where('reservation_id', $reservation->id)->exists();
                    @endphp

                    @if($hasReviewed)
                        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl text-sm flex items-center">
                            <i data-lucide="check-circle" class="h-5 w-5 mr-2"></i>
                            Terima kasih, Anda telah memberikan ulasan untuk pesanan ini!
                        </div>
                    @else
                        <form action="{{ route('review.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">

                            <div class="mb-4">
                                <label class="block text-xs font-bold text-slate-700 mb-2">Penilaian (1-5)</label>
                                <select name="rating" required class="w-full border border-slate-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 p-3 text-sm bg-white">
                                    <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                                    <option value="4">⭐⭐⭐⭐ (Puas)</option>
                                    <option value="3">⭐⭐⭐ (Cukup)</option>
                                    <option value="2">⭐⭐ (Kurang)</option>
                                    <option value="1">⭐ (Kecewa)</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-xs font-bold text-slate-700 mb-2">Komentar & Masukan</label>
                                <textarea name="comment" required rows="3" class="w-full border border-slate-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 p-3 text-sm" placeholder="Bagaimana rasa makanan dan pelayanan kami?"></textarea>
                            </div>

                            <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-bold py-3 rounded-xl transition-colors text-sm">
                                KIRIM ULASAN
                            </button>
                        </form>
                    @endif
                </div>
                @endif

            </div>

            <div class="lg:col-span-1">
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm sticky top-28">

                    <div class="mb-6 pb-6 border-b border-slate-100">
                        <h3 class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-3">Informasi Rekening & E-Wallet</h3>
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3 text-sm text-slate-900 font-medium">
                            <div>
                                <p class="text-xs text-slate-400 font-normal uppercase">ShopeePay</p>
                                <p class="text-base font-bold text-slate-900">085812882170</p>
                                <p class="text-xs text-slate-500 font-normal">A.n Lugo Cafe</p>
                            </div>
                            <div class="border-t border-slate-200 pt-3">
                                <p class="text-xs text-slate-400 font-normal uppercase">Bank BCA</p>
                                <p class="text-base font-bold text-slate-900">1234567890</p>
                                <p class="text-xs text-slate-500 font-normal">A.n Lugo Cafe</p>
                            </div>
                            <div class="border-t border-slate-200 pt-3 flex justify-between items-center">
                                <span class="text-xs text-slate-500 font-normal">Total Nominal Transfer:</span>
                                <span class="text-lg font-bold text-blue-600">Rp {{ number_format($reservation->total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    @if($reservation->status == 'awaiting_payment')
                        @if($isExpired)
                            <div class="bg-red-50 border border-red-200 rounded-xl p-6 text-center">
                                <i data-lucide="x-circle" class="h-10 w-10 text-red-500 mx-auto mb-3"></i>
                                <h3 class="text-sm font-bold text-red-800 uppercase tracking-wider mb-1">Waktu Habis</h3>
                                <p class="text-xs text-red-600 leading-relaxed">Pesanan ini telah dibatalkan secara otomatis karena melewati batas waktu pembayaran 1 jam.</p>
                            </div>
                        @else
                            @php
                                $remainingSeconds = now()->lessThan($expiresAt) ? now()->diffInSeconds($expiresAt) : 0;
                            @endphp

                            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 text-center">
                                <p class="text-[10px] font-bold text-red-500 uppercase tracking-widest mb-1">Sisa Waktu Pembayaran</p>
                                <p class="text-3xl font-mono font-bold text-red-600" id="countdown-timer">
                                    {{ sprintf('%02d:%02d', floor($remainingSeconds / 60), floor($remainingSeconds % 60)) }}
                                </p>
                            </div>

                            <div>
                                <h3 class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-2">Form Pengisian Bukti</h3>
                                <p class="text-xs text-slate-500 mb-4 leading-relaxed">Unggah tangkapan layar (screenshot) bukti transaksi transfer di bawah ini.</p>

                                <form action="{{ route('reservation.process_payment', $reservation->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:bg-slate-50 transition-colors cursor-pointer relative group mb-4">
                                        <input type="file" id="payment_receipt" name="payment_receipt" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" required accept="image/*" onchange="updateFileName()">
                                        <div class="space-y-2">
                                            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto group-hover:scale-110 transition-transform">
                                                <i data-lucide="upload-cloud" class="h-5 w-5"></i>
                                            </div>
                                            <p id="file-name-display" class="text-xs font-semibold text-slate-700">Pilih berkas bukti transfer</p>
                                            <p class="text-[10px] text-slate-400">PNG, JPG, JPEG maks 2MB</p>
                                        </div>
                                    </div>

                                    <div id="preview-container" class="hidden mb-4 p-2 bg-slate-50 border border-slate-200 rounded-xl text-center">
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Pratinjau Gambar</p>
                                        <img id="image-preview" src="" alt="Preview" class="max-h-40 mx-auto rounded-lg shadow-sm border border-slate-200">
                                    </div>

                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-colors flex items-center justify-center shadow-md shadow-blue-600/10 text-sm tracking-wide">
                                        <i data-lucide="check-circle" class="h-4 w-4 mr-2"></i>
                                        KIRIM BUKTI PEMBAYARAN
                                    </button>
                                </form>
                            </div>

                            <script>
                                let timeLeft = {{ $remainingSeconds }};
                                if (timeLeft > 0) {
                                    const timerInterval = setInterval(() => {
                                        timeLeft--;
                                        if (timeLeft <= 0) {
                                            clearInterval(timerInterval);
                                            location.reload();
                                        } else {
                                            let m = Math.floor(timeLeft / 60);
                                            let s = Math.floor(timeLeft % 60);
                                            document.getElementById('countdown-timer').innerText =
                                                (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
                                        }
                                    }, 1000);
                                }
                            </script>
                        @endif
                    @elseif($reservation->status == 'cancelled')
                        <div class="bg-red-50 border border-red-200 rounded-xl p-6 text-center">
                            <i data-lucide="x-circle" class="h-10 w-10 text-red-500 mx-auto mb-3"></i>
                            <h3 class="text-sm font-bold text-red-800 uppercase tracking-wider mb-1">Pesanan Dibatalkan</h3>
                            <p class="text-xs text-red-600 leading-relaxed">Pesanan ini telah dibatalkan karena batas waktu pembayaran telah habis atau ditolak oleh Admin.</p>
                        </div>
                    @else
                    <div class="flex items-start bg-blue-50 p-4 rounded-xl border border-blue-100 text-blue-800 text-xs leading-relaxed">
                        <i data-lucide="info" class="h-4 w-4 shrink-0 mr-2 mt-0.5"></i>
                        <span>Bukti transfer telah dikirimkan ke sistem. Harap menunggu proses peninjauan dan konfirmasi manual dari pihak administrator kafe.</span>
                    </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function updateFileName() {
        const fileInput = document.getElementById('payment_receipt');
        const fileNameDisplay = document.getElementById('file-name-display');
        const previewContainer = document.getElementById('preview-container');
        const imagePreview = document.getElementById('image-preview');

        if (fileInput.files && fileInput.files[0]) {
            const file = fileInput.files[0];
            fileNameDisplay.textContent = file.name;
            fileNameDisplay.classList.remove('text-slate-700');
            fileNameDisplay.classList.add('text-blue-600');

            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                previewContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
