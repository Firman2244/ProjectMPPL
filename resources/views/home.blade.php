@extends('layouts.app')

@section('content')
<div class="flex flex-col">
    <section class="relative h-[85vh] min-h-150 flex items-center justify-center">
        <div class="absolute inset-0 w-full h-full overflow-hidden">
            <div class="absolute inset-0 bg-black/60 z-10"></div>
            <img
                src="https://images.unsplash.com/photo-1751956066306-c5684cbcf385?w=1080&q=80"
                alt="Interior Lugo Cafe"
                class="w-full h-full object-cover"
            />
        </div>

        <div class="relative z-20 text-center px-4 max-w-4xl mx-auto">
            <h1 class="text-5xl md:text-7xl font-serif text-white mb-6 leading-tight">
                Rasakan Ketenangan di <span class="text-blue-500 italic">Lugo Cafe</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-300 mb-10 max-w-2xl mx-auto font-light leading-relaxed">
                Tempat di mana aroma kopi segar bertemu dengan suasana yang hangat.
                Sempurna untuk bekerja, bersantai, atau berkumpul bersama orang terkasih.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a
                    href="{{ route('reservation.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full text-lg font-medium transition-all duration-300 w-full sm:w-auto"
                >
                    Pesan Meja Sekarang
                </a>
                <a
                    href="{{ route('menu.index') }}"
                    class="bg-transparent border border-white hover:bg-white/10 text-white px-8 py-4 rounded-full text-lg font-medium transition-all duration-300 w-full sm:w-auto"
                >
                    Lihat Menu Kami
                </a>
            </div>
        </div>
    </section>

    <section class="bg-slate-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left divide-y md:divide-y-0 md:divide-x divide-slate-800">
                <div class="flex items-center justify-center md:justify-start space-x-4 pt-4 md:pt-0 pl-0 md:pl-8 first:pl-0">
                    <i data-lucide="clock" class="h-8 w-8 text-blue-400"></i>
                    <div>
                        <h3 class="font-semibold text-lg">Buka Setiap Hari</h3>
                        <p class="text-blue-200/80 text-sm">08:00 - 22:00 WIB</p>
                    </div>
                </div>
                <div class="flex items-center justify-center md:justify-start space-x-4 pt-8 md:pt-0 pl-0 md:pl-8">
                    <i data-lucide="map-pin" class="h-8 w-8 text-blue-400"></i>
                    <div>
                        <h3 class="font-semibold text-lg">Lokasi Kami</h3>
                        <p class="text-blue-200/80 text-sm">WVHP+P9H, Tertek, Kec. Tulungagung, Kabupaten Tulungagung, Jawa Timur 66216</p>
                    </div>
                </div>
                <div class="flex items-center justify-center md:justify-start space-x-4 pt-8 md:pt-0 pl-0 md:pl-8">
                    <i data-lucide="phone" class="h-8 w-8 text-blue-400"></i>
                    <div>
                        <h3 class="font-semibold text-lg">Reservasi</h3>
                        <p class="text-blue-200/80 text-sm">+62 813-3425-3334</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-sm font-bold tracking-widest text-blue-600 uppercase mb-3">Favorit Pelanggan</h2>
                <h3 class="text-3xl md:text-4xl font-serif text-slate-900">Spesial Dari Dapur Kami</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <div class="group rounded-2xl overflow-hidden bg-white shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1774529239747-125d7a0bf928?w=800&q=80" alt="Signature Latte Art" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                    </div>
                    <div class="p-8">
                        <div class="flex justify-between items-start mb-4">
                            <h4 class="text-xl font-semibold text-slate-900 font-serif">Signature Latte Art</h4>
                            <span class="text-blue-600 font-medium">Rp 45.000</span>
                        </div>
                        <p class="text-slate-500 text-sm leading-relaxed">Espresso ganda dengan susu steam lembut, ditaburi seni latte eksklusif Lugo.</p>
                    </div>
                </div>

                <div class="group rounded-2xl overflow-hidden bg-white shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1712723246766-3eaea22e52ff?w=800&q=80" alt="Butter Croissant" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                    </div>
                    <div class="p-8">
                        <div class="flex justify-between items-start mb-4">
                            <h4 class="text-xl font-semibold text-slate-900 font-serif">Butter Croissant</h4>
                            <span class="text-blue-600 font-medium">Rp 28.000</span>
                        </div>
                        <p class="text-slate-500 text-sm leading-relaxed">Panggang segar setiap pagi dengan isian mentega yang kaya dan renyah.</p>
                    </div>
                </div>

                <div class="group rounded-2xl overflow-hidden bg-white shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1563385208-c07972e17703?w=800&q=80" alt="Truffle Mushroom Pasta" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                    </div>
                    <div class="p-8">
                        <div class="flex justify-between items-start mb-4">
                            <h4 class="text-xl font-semibold text-slate-900 font-serif">Truffle Mushroom Pasta</h4>
                            <span class="text-blue-600 font-medium">Rp 75.000</span>
                        </div>
                        <p class="text-slate-500 text-sm leading-relaxed">Pasta al dente dengan saus jamur yang creamy dan sentuhan minyak truffle asli.</p>
                    </div>
                </div>
            </div>

            <div class="mt-16 text-center">
                <a href="{{ route('menu.index') }}" class="inline-flex items-center text-blue-600 font-medium hover:text-blue-700 transition-colors group">
                    Lihat Menu Lengkap
                    <i data-lucide="arrow-right" class="ml-2 h-4 w-4 transform group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="py-24 bg-blue-900 text-center relative overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#60a5fa 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="max-w-3xl mx-auto px-4 relative z-10">
            <h2 class="text-3xl md:text-5xl font-serif text-white mb-6">Jadwalkan Kunjungan Anda</h2>
            <p class="text-blue-100 mb-10 text-lg">
                Hindari antrean panjang dan pastikan tempat favorit Anda tersedia dengan melakukan reservasi secara online.
            </p>
            <a
                href="{{ route('reservation.create') }}"
                class="inline-block bg-white text-blue-900 px-8 py-4 rounded-full text-lg font-bold transition-colors duration-300 shadow-lg hover:bg-blue-50"
            >
                Mulai Reservasi
            </a>
        </div>
    </section>
</div>
@endsection
