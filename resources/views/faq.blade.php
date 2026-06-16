@extends('layouts.app')

@section('content')
@php
$faqs = [
    [
      "question" => "Apakah saya perlu melakukan reservasi sebelum datang?",
      "answer" => "Untuk kedatangan di hari kerja, walk-in biasanya dipersilakan. Namun, kami sangat menyarankan reservasi terlebih dahulu untuk akhir pekan, hari libur, atau kunjungan dengan kelompok lebih dari 4 orang."
    ],
    [
      "question" => "Apakah Lugo Cafe memiliki area untuk merokok?",
      "answer" => "Ya, kami memiliki area yang diizinkan untuk merokok. Sementara area Indoor sepenuhnya bebas asap rokok untuk kenyamanan bersama."
    ],
    [
      "question" => "Apakah tersedia koneksi Wi-Fi dan colokan listrik?",
      "answer" => "Tentu saja! Kami menyediakan koneksi Wi-Fi berkecepatan tinggi gratis untuk pelanggan, dan hampir setiap meja di area indoor dilengkapi dengan colokan listrik."
    ],
    [
      "question" => "Bagaimana kebijakan pembatalan reservasi?",
      "answer" => "Kami memohon agar pembatalan dilakukan minimal 2 jam sebelum waktu reservasi Anda. Meja yang direservasi akan kami tahan hingga 15 menit dari jadwal kedatangan Anda."
    ],
    [
      "question" => "Apakah menu vegetarian atau vegan tersedia?",
      "answer" => "Ya, kami menyediakan beberapa pilihan menu vegetarian dan vegan. Anda juga bisa meminta barista kami untuk mengganti susu sapi dengan susu gandum (oat) atau almond untuk minuman Anda."
    ]
];
@endphp

<div class="bg-white min-h-screen py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-serif text-slate-900 mb-4">FAQ</h1>
            <p class="text-slate-500 text-lg">
                Pertanyaan yang sering diajukan seputar Lugo Cafe.
            </p>
        </div>

        <div class="space-y-4">
            @foreach($faqs as $index => $faq)
            <div class="faq-item border rounded-xl transition-all duration-200 {{ $index === 0 ? 'border-blue-500 bg-blue-50/30' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                <button class="w-full px-6 py-5 flex items-center justify-between text-left focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-medium text-slate-900 text-lg">{{ $faq['question'] }}</span>
                    <i data-lucide="chevron-down" class="faq-icon h-5 w-5 shrink-0 ml-4 transition-transform duration-300 {{ $index === 0 ? 'rotate-180 text-blue-600' : 'text-slate-400' }}"></i>
                </button>

                <div class="faq-content overflow-hidden transition-all duration-300 {{ $index === 0 ? 'max-h-96 opacity-100' : 'max-h-0 opacity-0' }}">
                    <div class="px-6 pb-5 pt-0 text-slate-600 leading-relaxed border-t border-transparent">
                        {{ $faq['answer'] }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-16 text-center bg-slate-50 p-8 rounded-2xl border border-slate-100">
            <h3 class="text-xl font-serif text-slate-900 mb-2">Masih punya pertanyaan lain?</h3>
            <p class="text-slate-600 mb-6">Jangan ragu untuk menghubungi tim kami secara langsung.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                Hubungi Kami
            </a>
        </div>

    </div>
</div>

<script>
    function toggleFaq(btn) {
        const item = btn.closest('.faq-item');
        const content = item.querySelector('.faq-content');
        const icon = item.querySelector('.faq-icon');

        const isOpen = content.classList.contains('max-h-96');

        // Reset all
        document.querySelectorAll('.faq-content').forEach(el => {
            el.classList.remove('max-h-96', 'opacity-100');
            el.classList.add('max-h-0', 'opacity-0');
        });
        document.querySelectorAll('.faq-item').forEach(el => {
            el.classList.remove('border-blue-500', 'bg-blue-50/30');
            el.classList.add('border-slate-200', 'bg-white');
        });
        document.querySelectorAll('.faq-icon').forEach(el => {
            el.classList.remove('rotate-180', 'text-blue-600');
            el.classList.add('text-slate-400');
        });

        // Open clicked if it was closed
        if (!isOpen) {
            content.classList.remove('max-h-0', 'opacity-0');
            content.classList.add('max-h-96', 'opacity-100');
            item.classList.remove('border-slate-200', 'bg-white');
            item.classList.add('border-blue-500', 'bg-blue-50/30');
            icon.classList.remove('text-slate-400');
            icon.classList.add('rotate-180', 'text-blue-600');
        }
    }
</script>
@endsection
