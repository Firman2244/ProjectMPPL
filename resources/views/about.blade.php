@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white">
    <div class="bg-slate-900 py-24 text-center">
        <h1 class="text-4xl md:text-5xl font-serif text-white mb-4">Cerita Kami</h1>
        <p class="text-slate-400 max-w-2xl mx-auto text-lg px-4">
            Berawal dari kecintaan terhadap kopi dan menciptakan ruang untuk saling terhubung.
        </p>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <img
                    src="https://images.unsplash.com/photo-1751956066306-c5684cbcf385?w=1080&q=80"
                    alt="Lugo Cafe Interior"
                    class="rounded-2xl shadow-lg w-full"
                />
            </div>
            <div>
                <h2 class="text-3xl font-serif text-slate-900 mb-6">Membawa Kehangatan Melalui Secangkir Kopi</h2>
                <div class="space-y-4 text-slate-600 leading-relaxed text-lg">
                    <p>
                        Didirikan pada tahun 2020, Lugo Cafe lahir dari sebuah visi sederhana: menciptakan ruang di mana kopi berkualitas bertemu dengan komunitas lokal. Nama "Lugo" terinspirasi dari ketenangan dan kehangatan yang ingin kami bagikan kepada setiap tamu.
                    </p>
                    <p>
                        Bagi kami, kedai kopi bukan sekadar tempat singgah, melainkan "rumah ketiga" antara rumah dan tempat kerja. Kami merancang desain interior sedemikian rupa untuk menghadirkan kenyamanan maksimal, baik saat Anda butuh fokus bekerja maupun saat bercengkerama santai bersama rekan.
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-32">
            <h2 class="text-3xl font-serif text-center text-slate-900 mb-16">Nilai-Nilai Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 mb-6">
                        <i data-lucide="coffee" class="h-8 w-8"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 mb-3">Kualitas Terbaik</h3>
                    <p class="text-slate-600">
                        Kami hanya menyajikan biji kopi yang dipanggang dengan sempurna, diseduh oleh barista yang berdedikasi tinggi terhadap seni kopi.
                    </p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 mb-6">
                        <i data-lucide="heart" class="h-8 w-8"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 mb-3">Pelayanan Sepenuh Hati</h3>
                    <p class="text-slate-600">
                        Keramahan adalah inti dari Lugo Cafe. Kami ingin setiap pengunjung merasa diterima layaknya di rumah sendiri.
                    </p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 mb-6">
                        <i data-lucide="leaf" class="h-8 w-8"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 mb-3">Keberlanjutan</h3>
                    <p class="text-slate-600">
                        Berkomitmen pada lingkungan dengan meminimalisir plastik sekali pakai dan mendukung petani lokal secara adil.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
