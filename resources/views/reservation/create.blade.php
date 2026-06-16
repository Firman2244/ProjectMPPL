@extends('layouts.app')

@section('content')

@guest
<div class="min-h-screen bg-slate-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 md:p-12 max-w-md w-full text-center">
        <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
            <i data-lucide="lock" class="h-8 w-8"></i>
        </div>
        <h2 class="text-2xl font-serif text-slate-900 mb-4">Akses Terbatas</h2>
        <p class="text-slate-500 mb-8 leading-relaxed text-sm">
            Untuk melakukan reservasi meja dan memastikan layanan terbaik, Anda diwajibkan untuk masuk (Login) ke akun Lugo Cafe terlebih dahulu.
        </p>
        <a href="{{ route('login') }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3.5 rounded-xl transition-colors mb-4 shadow-md shadow-blue-600/20">
            Masuk Sekarang
        </a>
        <p class="text-sm text-slate-500">
            Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:underline">Daftar di sini</a>
        </p>
    </div>
</div>
@endguest

@auth
<div class="min-h-screen bg-slate-50 pb-20">
    <div class="h-[40vh] min-h-75 relative flex items-center justify-center">
        <div class="absolute inset-0 w-full h-full">
            <div class="absolute inset-0 bg-slate-900/75 z-10"></div>
            <img src="https://images.unsplash.com/photo-1635548166842-bf67bacbefaa?w=1080&q=80" alt="Reserved Table" class="w-full h-full object-cover" />
        </div>
        <div class="relative z-20 text-center px-4 mt-10">
            <h1 class="text-4xl md:text-5xl font-serif text-white mb-4">Pesan Meja</h1>
            <p class="text-slate-300 text-lg max-w-xl mx-auto">
                Lengkapi data reservasi Anda, lalu pilih menu wajib untuk konfirmasi.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-30">
        <form action="{{ route('reservation.order') }}" method="POST" id="reservationForm" class="bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden">
            @csrf

            <div id="step-1" class="block">
                <div class="p-8 md:p-10 border-b border-slate-100">
                    <div class="flex items-center mb-6">
                        <div class="bg-blue-100 text-blue-700 p-2 rounded-lg mr-4">
                            <i data-lucide="clock" class="h-6 w-6"></i>
                        </div>
                        <h2 class="text-2xl font-serif text-slate-900">1. Waktu & Kedatangan</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-700">Tanggal</label>
                            <div class="relative">
                                <input type="date" name="date" required min="{{ date('Y-m-d') }}" class="w-full pl-10 pr-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 bg-slate-50" />
                                <i data-lucide="calendar" class="absolute left-3.5 top-3.5 h-5 w-5 text-slate-400 pointer-events-none"></i>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-700">Waktu</label>
                            <div class="relative">
                                <select name="time" required class="w-full pl-10 pr-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 appearance-none bg-slate-50">
                                    <option value="">Pilih Waktu</option>
                                    @for($i = 9; $i <= 21; $i++)
                                        <option value="{{ sprintf('%02d:00', $i) }}">{{ sprintf('%02d:00', $i) }}</option>
                                    @endfor
                                </select>
                                <i data-lucide="clock" class="absolute left-3.5 top-3.5 h-5 w-5 text-slate-400 pointer-events-none"></i>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-700">Jumlah Tamu</label>
                            <div class="relative">
                                <input type="number" name="guests" required min="1" max="20" placeholder="Contoh: 2" class="w-full pl-10 pr-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 bg-slate-50" />
                                <i data-lucide="users" class="absolute left-3.5 top-3.5 h-5 w-5 text-slate-400 pointer-events-none"></i>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-slate-700">Durasi (Perkiraan)</label>
                            <select name="duration" required class="w-full pl-4 pr-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 bg-slate-50">
                                <option value="1">1 Jam</option>
                                <option value="2" selected>2 Jam</option>
                                <option value="3">3 Jam</option>
                                <option value="4+">Lebih dari 3 Jam</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="p-8 md:p-10 border-b border-slate-100 bg-slate-50/50">
                    <div class="flex items-center mb-6">
                        <div class="bg-blue-100 text-blue-700 p-2 rounded-lg mr-4">
                            <i data-lucide="map-pin" class="h-6 w-6"></i>
                        </div>
                        <h2 class="text-2xl font-serif text-slate-900">2. Preferensi Tempat</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-slate-900">Pilih Lantai</label>
                            <div class="space-y-2">
                                <label class="flex items-center p-3 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50">
                                    <input type="radio" name="floor" value="lantai1" checked class="h-4 w-4 text-blue-600 focus:ring-blue-500" />
                                    <span class="ml-3 text-sm text-slate-700">Lantai 1</span>
                                </label>
                                <label class="flex items-center p-3 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50">
                                    <input type="radio" name="floor" value="lantai2" class="h-4 w-4 text-blue-600 focus:ring-blue-500" />
                                    <span class="ml-3 text-sm text-slate-700">Lantai 2</span>
                                </label>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-slate-900">Posisi Meja (Opsional)</label>
                                <input type="text" name="seating" placeholder="Kosongkan jika tidak ada preferensi" class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 bg-white" />
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-slate-900">Tujuan Reservasi (Opsional)</label>
                                <input type="text" name="occasion" placeholder="Contoh: Ulang tahun, Meeting" class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 bg-white" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-8 md:p-10 flex flex-col md:flex-row items-center justify-between">
                    <p class="text-sm text-slate-500 mb-6 md:mb-0 max-w-md leading-relaxed">
                        Lanjut untuk memilih minimum pesanan (1 Minuman & 1 Makanan) sebagai syarat konfirmasi reservasi.
                    </p>
                    <button type="button" onclick="goToStep(2)" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-medium px-10 py-4 rounded-xl flex items-center justify-center space-x-2 transition-all">
                        <span>Lanjut Pilih Menu</span>
                        <i data-lucide="arrow-right" class="h-5 w-5 ml-1"></i>
                    </button>
                </div>
            </div>

            <div id="step-2" class="hidden p-8 md:p-10">
                <button type="button" onclick="goToStep(1)" class="inline-flex items-center text-slate-500 hover:text-blue-600 mb-8 font-medium">
                    <i data-lucide="arrow-left" class="h-4 w-4 mr-2"></i> Kembali ke Data Reservasi
                </button>

                <div class="flex flex-col lg:flex-row gap-10">
                    <div class="lg:w-2/3 space-y-10">
                        <section>
                            <h2 class="text-2xl font-serif text-slate-900 mb-6 flex items-center border-b border-slate-200 pb-3">
                                <i data-lucide="coffee" class="h-6 w-6 mr-3 text-blue-600"></i> Menu Tersedia
                            </h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($menus as $item)
                                <div class="bg-white border border-slate-100 p-4 rounded-xl shadow-sm flex justify-between items-center hover:border-blue-200">
                                    <div class="flex items-center">
                                        <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-16 h-16 rounded-lg object-cover mr-4" />
                                        <div>
                                            <h4 class="font-semibold text-slate-900">{{ $item->name }}</h4>
                                            <div class="text-blue-700 font-medium text-sm">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                                        </div>
                                    </div>
                                    <button type="button" onclick="addToCart({{ $item->id }}, '{{ $item->name }}', {{ $item->price }}, '{{ $item->category }}')" class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white p-2 rounded-lg transition-colors">
                                        <i data-lucide="plus" class="h-5 w-5"></i>
                                    </button>
                                </div>
                                @endforeach
                            </div>
                        </section>
                    </div>

                    <div class="lg:w-1/3">
                        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6 sticky top-28">
                            <h3 class="text-xl font-serif text-slate-900 mb-4 border-b border-slate-100 pb-4">Pesanan Anda</h3>

                            <div id="cart-validation" class="space-y-3 mb-6"></div>

                            <div id="cart-container" class="space-y-4 max-h-60 overflow-y-auto pr-2 mb-6"></div>

                            <div class="border-t border-slate-100 pt-4 mb-6">
                                <div class="flex justify-between items-center text-lg font-bold text-slate-900">
                                    <span>Estimasi Total</span>
                                    <span id="cart-total">Rp 0</span>
                                </div>
                            </div>

                            <div id="hidden-inputs-container"></div>

                            <button type="button" id="submitBtn" onclick="submitReservation()" disabled class="w-full py-4 rounded-xl font-medium flex items-center justify-center space-x-2 bg-slate-200 text-slate-400 cursor-not-allowed transition-all">
                                <span>Ajukan Reservasi</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    let cart = [];

    function goToStep(step) {
        document.getElementById('step-1').classList.toggle('hidden', step !== 1);
        document.getElementById('step-2').classList.toggle('hidden', step !== 2);
        if(step === 2) window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function addToCart(id, name, price, category) {
        let existing = cart.find(c => c.id === id);
        if (existing) {
            existing.quantity++;
        } else {
            cart.push({ id, name, price, category, quantity: 1 });
        }
        renderCart();
    }

    function updateQuantity(id, delta) {
        let item = cart.find(c => c.id === id);
        if (item) {
            item.quantity += delta;
            if (item.quantity <= 0) cart = cart.filter(c => c.id !== id);
        }
        renderCart();
    }

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }

    function renderCart() {
        const container = document.getElementById('cart-container');
        const validation = document.getElementById('cart-validation');
        const totalEl = document.getElementById('cart-total');
        const submitBtn = document.getElementById('submitBtn');
        const inputsContainer = document.getElementById('hidden-inputs-container');

        container.innerHTML = '';
        inputsContainer.innerHTML = '';
        let total = 0;
        let hasDrink = false;
        let hasFood = false;

        if (cart.length === 0) {
            container.innerHTML = `<div class="text-center py-10 bg-slate-50 rounded-xl border border-dashed border-slate-200"><p class="text-slate-500 text-sm">Keranjang Anda masih kosong</p></div>`;
        } else {
            cart.forEach((c, index) => {
                total += (c.price * c.quantity);
                if(c.category === 'Kopi' || c.category === 'Non Kopi') hasDrink = true;
                if(c.category === 'Kue & Roti' || c.category === 'Hidangan Utama') hasFood = true;

                container.innerHTML += `
                    <div class="flex justify-between items-center">
                        <div class="flex-1">
                            <h5 class="text-sm font-semibold text-slate-900">${c.name}</h5>
                            <p class="text-xs text-slate-500">${formatRupiah(c.price)}</p>
                        </div>
                        <div class="flex items-center space-x-3 bg-slate-50 rounded-lg px-2 py-1">
                            <button type="button" onclick="updateQuantity(${c.id}, -1)" class="text-slate-500 hover:text-blue-600">-</button>
                            <span class="text-sm font-medium w-4 text-center">${c.quantity}</span>
                            <button type="button" onclick="updateQuantity(${c.id}, 1)" class="text-slate-500 hover:text-blue-600">+</button>
                        </div>
                    </div>
                `;

                inputsContainer.innerHTML += `
                    <input type="hidden" name="items[${index}][id]" value="${c.id}">
                    <input type="hidden" name="items[${index}][quantity]" value="${c.quantity}">
                `;
            });
        }

        totalEl.innerText = formatRupiah(total);

        validation.innerHTML = `
            <div class="flex items-center text-sm ${hasDrink ? 'text-green-600' : 'text-red-500'}">
                <i data-lucide="check-circle" class="h-4 w-4 mr-2"></i> Minimal 1 Minuman ${hasDrink ? '(Selesai)' : '(Belum)'}
            </div>
            <div class="flex items-center text-sm ${hasFood ? 'text-green-600' : 'text-red-500'}">
                <i data-lucide="check-circle" class="h-4 w-4 mr-2"></i> Minimal 1 Makanan ${hasFood ? '(Selesai)' : '(Belum)'}
            </div>
        `;

        lucide.createIcons();

        if (hasDrink && hasFood) {
            submitBtn.disabled = false;
            submitBtn.className = "w-full py-4 rounded-xl font-medium flex items-center justify-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white shadow-lg transition-all";
        } else {
            submitBtn.disabled = true;
            submitBtn.className = "w-full py-4 rounded-xl font-medium flex items-center justify-center space-x-2 bg-slate-200 text-slate-400 cursor-not-allowed transition-all";
        }
    }

    function submitReservation() {
        const form = document.getElementById('reservationForm');

        if(!form.checkValidity()) {
            goToStep(1);
            form.reportValidity();
            return;
        }
        document.getElementById('submitBtn').innerHTML = `<div class="animate-spin rounded-full h-5 w-5 border-2 border-white/20 border-t-white"></div>`;
        form.submit();
    }

    renderCart();
</script>
@endauth

@endsection
