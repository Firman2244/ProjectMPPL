@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white pb-20">
    <div class="bg-slate-50 border-b border-slate-100 py-4 sticky top-20 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('menu.index') }}" class="inline-flex items-center text-slate-500 hover:text-blue-600 transition-colors text-sm font-medium">
                <i data-lucide="arrow-left" class="h-4 w-4 mr-2"></i>
                Kembali ke Menu
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
        <div class="flex flex-col lg:flex-row gap-12 lg:gap-20">

            <div class="lg:w-1/2">
                <div class="rounded-3xl overflow-hidden bg-slate-100 aspect-square sm:aspect-4/3 lg:aspect-square sticky top-40">
                    <img src="{{ $menu->image }}" alt="{{ $menu->name }}" class="w-full h-full object-cover" />
                </div>
            </div>

            <div class="lg:w-1/2 pt-4">
                <div class="flex items-center space-x-2 mb-4">
                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                        {{ $menu->category }}
                    </span>
                    <div class="flex items-center bg-slate-100 text-slate-700 text-xs font-bold px-3 py-1 rounded-full">
                        <i data-lucide="star" class="h-3 w-3 text-blue-500 fill-blue-500 mr-1"></i>
                        {{ $menu->rating }}
                    </div>
                </div>

                <h1 class="text-4xl md:text-5xl font-serif text-slate-900 mb-4 leading-tight">
                    {{ $menu->name }}
                </h1>

                <div class="text-3xl font-bold text-blue-700 mb-8">
                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                </div>

                <div class="space-y-6 mb-10">
                    <p class="text-lg text-slate-600 leading-relaxed">
                        {{ $menu->long_desc }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 py-8 border-y border-slate-100 mb-10">
                    <div>
                        <div class="flex items-center mb-3">
                            <i data-lucide="utensils" class="h-5 w-5 text-slate-400 mr-2"></i>
                            <h3 class="font-semibold text-slate-900">Komposisi Utama</h3>
                        </div>
                        <ul class="space-y-2">
                            @foreach($menu->ingredients as $ingredient)
                                <li class="flex items-start text-slate-600 text-sm">
                                    <div class="h-1.5 w-1.5 rounded-full bg-blue-400 mt-1.5 mr-2 shrink-0"></div>
                                    {{ $ingredient }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div>
                        <div class="flex items-center mb-3">
                            <i data-lucide="flame" class="h-5 w-5 text-slate-400 mr-2"></i>
                            <h3 class="font-semibold text-slate-900">Informasi Nutrisi</h3>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <div class="text-sm text-slate-500 mb-1">Perkiraan Kalori</div>
                            <div class="text-xl font-bold text-slate-800">{{ $menu->calories ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-900 rounded-2xl p-8 text-center sm:text-left sm:flex sm:items-center sm:justify-between">
                    <div>
                        <h4 class="text-white font-semibold text-lg mb-1">Ingin menikmati hidangan ini?</h4>
                        <p class="text-slate-400 text-sm">Pesan meja sekarang dan nikmati suasana terbaik.</p>
                    </div>
                    <a href="{{ route('reservation.create') }}" class="mt-6 sm:mt-0 inline-block w-full sm:w-auto bg-blue-600 hover:bg-blue-500 text-white px-8 py-3.5 rounded-xl font-medium transition-colors shadow-lg shadow-blue-900/50 text-center">
                        Pesan Meja
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
