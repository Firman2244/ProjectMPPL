@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-serif text-slate-900 mb-4">Menu Kami</h1>
            <p class="text-slate-500 max-w-2xl mx-auto text-lg">
                Eksplorasi hidangan istimewa dan racikan kopi terbaik dari dapur & meja bar Lugo Cafe.
            </p>
        </div>

        <div class="flex flex-wrap justify-center gap-3 mb-16" id="category-filters">
            <button onclick="filterMenu('Semua', this)" class="category-btn px-6 py-2.5 rounded-full text-sm font-medium transition-all duration-300 bg-blue-600 text-white shadow-md shadow-blue-600/30">Semua</button>
            <button onclick="filterMenu('Kopi', this)" class="category-btn px-6 py-2.5 rounded-full text-sm font-medium transition-all duration-300 bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">Kopi</button>
            <button onclick="filterMenu('Non Kopi', this)" class="category-btn px-6 py-2.5 rounded-full text-sm font-medium transition-all duration-300 bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">Non Kopi</button>
            <button onclick="filterMenu('Kue & Roti', this)" class="category-btn px-6 py-2.5 rounded-full text-sm font-medium transition-all duration-300 bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">Kue & Roti</button>
            <button onclick="filterMenu('Hidangan Utama', this)" class="category-btn px-6 py-2.5 rounded-full text-sm font-medium transition-all duration-300 bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">Hidangan Utama</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10" id="menu-container">
            @foreach($menus as $item)
            <div class="menu-card bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-100 group flex flex-col hover:shadow-md transition-shadow" data-category="{{ $item->category }}">
                <a href="{{ route('menu.show', $item->id) }}" class="relative h-64 overflow-hidden block">
                    <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-full h-full object-cover transform transition-transform duration-700 group-hover:scale-105" />
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur py-1 px-3 rounded-full text-xs font-bold text-slate-800 tracking-wider uppercase">
                        {{ $item->category }}
                    </div>
                </a>

                <div class="p-8 flex flex-col grow">
                    <div class="flex justify-between items-start mb-3">
                        <a href="{{ route('menu.show', $item->id) }}" class="text-xl font-serif font-semibold text-slate-900 group-hover:text-blue-600 transition-colors">
                            {{ $item->name }}
                        </a>
                        <span class="text-lg font-bold text-blue-700 whitespace-nowrap ml-4">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex items-center mb-4">
                        <i data-lucide="star" class="h-4 w-4 text-blue-400 fill-blue-400"></i>
                        <span class="text-sm font-medium text-slate-600 ml-1.5">{{ $item->rating }}</span>
                    </div>

                    <p class="text-slate-500 text-sm leading-relaxed mb-6">
                        {{ $item->short_desc }}
                    </p>

                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <a href="{{ route('menu.show', $item->id) }}" class="inline-flex items-center text-sm font-medium text-slate-900 group-hover:text-blue-600 transition-colors">
                            Lihat Detail
                            <i data-lucide="arrow-right" class="ml-2 h-4 w-4 transform group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>

<script>
    function filterMenu(category, btn) {
        // Update active state of buttons
        document.querySelectorAll('.category-btn').forEach(el => {
            el.className = "category-btn px-6 py-2.5 rounded-full text-sm font-medium transition-all duration-300 bg-white text-slate-600 hover:bg-slate-100 border border-slate-200";
        });
        btn.className = "category-btn px-6 py-2.5 rounded-full text-sm font-medium transition-all duration-300 bg-blue-600 text-white shadow-md shadow-blue-600/30";

        // Filter cards
        const cards = document.querySelectorAll('.menu-card');
        cards.forEach(card => {
            if (category === 'Semua' || card.dataset.category === category) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>
@endsection
