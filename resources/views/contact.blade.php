@extends('layouts.app')

@section('content')
<div class="bg-white min-h-screen py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-serif text-slate-900 mb-4">Hubungi Kami</h1>
            <p class="text-slate-500 max-w-2xl mx-auto text-lg">
                Temukan lokasi kami atau hubungi kami secara langsung untuk pertanyaan lebih lanjut.
            </p>
        </div>

        <div class="bg-slate-50 p-8 md:p-12 rounded-3xl border border-slate-100 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center md:text-left">

                <div class="flex flex-col items-center md:items-start">
                    <div class="bg-blue-100 p-4 rounded-full text-blue-600 mb-6">
                        <i data-lucide="map-pin" class="h-8 w-8"></i>
                    </div>
                    <h3 class="font-semibold text-slate-900 text-xl mb-2">Lokasi Kami</h3>
                    <p class="text-slate-600 text-center md:text-left">
                        WVHP+P9H, Tertek<br/>Kec. Tulungagung, Kabupaten Tulungagung<br/>Jawa Timur 66216
                    </p>
                </div>

                <div class="flex flex-col items-center md:items-start">
                    <div class="bg-blue-100 p-4 rounded-full text-blue-600 mb-6">
                        <i data-lucide="phone" class="h-8 w-8"></i>
                    </div>
                    <h3 class="font-semibold text-slate-900 text-xl mb-2">Telepon & WhatsApp</h3>
                    <p class="text-slate-600 text-center md:text-left">
                        +62 813-3425-3334
                    </p>
                </div>

                <div class="flex flex-col items-center md:items-start">
                    <div class="bg-blue-100 p-4 rounded-full text-blue-600 mb-6">
                        <i data-lucide="mail" class="h-8 w-8"></i>
                    </div>
                    <h3 class="font-semibold text-slate-900 text-xl mb-2">Email</h3>
                    <p class="text-slate-600 text-center md:text-left">
                        hello@lugocafe.com<br/>partnership@lugocafe.com
                    </p>
                </div>

            </div>

            <a href="https://www.google.com/maps/search/?api=1&query=WVHP%2BP9H%2C+Tertek%2C+Tulungagung" target="_blank" class="mt-16 rounded-2xl h-80 flex items-center justify-center border border-slate-200 overflow-hidden relative hover:opacity-90 transition-opacity group">
                <div class="absolute inset-0 opacity-80 bg-[url('https://images.unsplash.com/photo-1524661135-423995f22d0b?w=800&q=80')] bg-cover bg-center transition-transform duration-700 group-hover:scale-105"></div>
                <div class="absolute inset-0 bg-blue-900/10 group-hover:bg-blue-900/20 transition-colors"></div>
                <div class="relative z-10 bg-white/95 backdrop-blur-sm px-8 py-5 rounded-xl shadow-lg font-medium text-slate-800 flex flex-col items-center text-lg transform transition-transform group-hover:-translate-y-1">
                    <div class="flex items-center mb-1">
                        <i data-lucide="map-pin" class="h-6 w-6 text-blue-600 mr-3"></i>
                        <span class="font-bold text-slate-900">Angkringan Lugo</span>
                    </div>
                    <span class="text-xs text-blue-600 font-bold tracking-widest uppercase mt-2 bg-blue-50 px-3 py-1 rounded-full border border-blue-100">
                        <i data-lucide="external-link" class="h-3 w-3 inline mr-1"></i>Buka di Google Maps
                    </span>
                </div>
            </a>
        </div>

    </div>
</div>
@endsection
