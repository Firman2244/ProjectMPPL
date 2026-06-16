@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @php
            $totalReviews = $reviews->count();
            $averageRating = $totalReviews > 0 ? number_format($reviews->avg('rating'), 1) : '0.0';
        @endphp

        <div class="text-center mb-16">
            <h1 class="text-4xl font-serif font-bold text-slate-900 mb-6">Ulasan Pelanggan</h1>
            <div class="inline-flex flex-col items-center justify-center bg-white py-6 px-12 rounded-3xl shadow-sm border border-slate-100">
                <div class="flex items-center space-x-2 mb-2">
                    @for($i = 1; $i <= 5; $i++)
                        <i data-lucide="star" class="h-8 w-8 {{ $i <= round($averageRating) ? 'fill-blue-500 text-blue-500' : 'fill-slate-200 text-slate-200' }}"></i>
                    @endfor
                </div>
                <div class="flex items-baseline space-x-2 mb-1">
                    <span class="text-5xl font-bold text-slate-900">{{ $averageRating }}</span>
                    <span class="text-lg text-slate-400 font-medium">/ 5.0</span>
                </div>
                <p class="text-sm text-slate-500">Berdasarkan {{ $totalReviews }} ulasan terverifikasi</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($reviews as $review)
                <div class="bg-white rounded-3xl p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300 relative border border-slate-100 flex flex-col justify-between">
                    <i data-lucide="quote" class="absolute top-8 right-8 h-10 w-10 text-slate-100 opacity-50"></i>

                    <div>
                        <div class="flex space-x-1 mb-6">
                            @for($i = 1; $i <= 5; $i++)
                                <i data-lucide="star" class="h-5 w-5 {{ $i <= $review->rating ? 'fill-blue-500 text-blue-500' : 'fill-slate-200 text-slate-200' }}"></i>
                            @endfor
                        </div>
                        <p class="text-slate-600 leading-relaxed mb-8 relative z-10">"{{ $review->comment }}"</p>
                    </div>

                    <div class="pt-6 border-t border-slate-100 flex justify-between items-end">
                        <div>
                            <p class="font-bold text-slate-900">{{ $review->user->name ?? 'Pelanggan' }}</p>
                            <p class="text-xs text-slate-400 mt-1">Pelanggan Terverifikasi</p>
                        </div>
                        <span class="text-xs text-slate-400 bg-slate-50 px-3 py-1.5 rounded-full">{{ $review->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            @empty
                <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-20">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 text-slate-400 mb-4">
                        <i data-lucide="message-square" class="h-8 w-8"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Belum ada ulasan</h3>
                    <p class="text-slate-500">Jadilah yang pertama memberikan ulasan setelah menyelesaikan reservasi.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection
