@extends('layouts.app')

@section('content')
@php
$images = [
  "https://images.unsplash.com/photo-1751956066306-c5684cbcf385?w=800&q=80",
  "https://images.unsplash.com/photo-1774529239747-125d7a0bf928?w=800&q=80",
  "https://images.unsplash.com/photo-1737700089128-cbbb2dc71631?w=800&q=80",
  "https://images.unsplash.com/photo-1764798722941-947e314a8448?w=800&q=80",
  "https://images.unsplash.com/photo-1539021897569-06e9fa3c6bb9?w=800&q=80",
  "https://images.unsplash.com/photo-1562051036-e0eea191d42f?w=800&q=80",
  "https://images.unsplash.com/photo-1622801134889-df2c46b581f3?w=800&q=80",
  "https://images.unsplash.com/photo-1760084459386-f389fc684921?w=800&q=80",
  "https://images.unsplash.com/photo-1635548166842-bf67bacbefaa?w=800&q=80"
];
@endphp

<div class="bg-slate-50 min-h-screen py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-serif text-slate-900 mb-4">Galeri Lugo</h1>
            <p class="text-slate-500 max-w-2xl mx-auto text-lg">
                Jelajahi setiap sudut dan momen berharga yang tercipta di Lugo Cafe.
            </p>
        </div>

        <div class="columns-1 sm:columns-2 lg:columns-3 gap-6 space-y-6">
            @foreach($images as $index => $image)
            <div class="break-inside-avoid overflow-hidden rounded-2xl group relative cursor-pointer shadow-sm">
                <div class="absolute inset-0 bg-slate-900/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10"></div>
                <img
                    src="{{ $image }}"
                    class="w-full block transform transition-transform duration-700 group-hover:scale-105"
                    alt="Galeri Lugo Cafe {{ $index + 1 }}"
                />
            </div>
            @endforeach
        </div>

    </div>
</div>
@endsection
