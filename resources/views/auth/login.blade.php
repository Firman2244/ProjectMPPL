@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="bg-slate-900 p-8 text-center relative">
            <a href="{{ route('home') }}" class="inline-flex items-center space-x-2 text-blue-500 mb-4">
                <i data-lucide="coffee" class="h-8 w-8"></i>
            </a>
            <h1 class="text-2xl font-serif text-white mb-2">Selamat Datang Kembali</h1>
            <p class="text-slate-400 text-sm">Masuk untuk melanjutkan reservasi Anda</p>
        </div>

        <div class="p-8">
            <div class="bg-blue-50 border border-blue-100 p-3 rounded-lg mb-6 flex items-start">
                <i data-lucide="shield-alert" class="h-5 w-5 text-blue-600 mr-2 mt-0.5 shrink-0"></i>
                <p class="text-xs text-blue-800">
                    <strong>Tip Demo:</strong> Gunakan email dengan kata <b>admin</b> (cth: admin@lugo.com) saat mendaftar/masuk untuk menjadi Admin.
                </p>
            </div>

            @if($errors->any())
                <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-6 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Email</label>
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full pl-11 pr-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="email@contoh.com" />
                        <i data-lucide="mail" class="absolute left-4 top-3.5 h-5 w-5 text-slate-400"></i>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="block text-sm font-medium text-slate-700">Kata Sandi</label>
                        <a href="#" class="text-xs text-blue-600 hover:text-blue-700">Lupa sandi?</a>
                    </div>
                    <div class="relative">
                        <input type="password" name="password" required class="w-full pl-11 pr-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="••••••••" />
                        <i data-lucide="lock" class="absolute left-4 top-3.5 h-5 w-5 text-slate-400"></i>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-lg transition-colors flex justify-center items-center">
                    Masuk
                </button>
            </form>

            <div class="mt-8 text-center text-sm text-slate-600">
                Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:text-blue-700">Daftar Sekarang</a>
            </div>
        </div>
    </div>
</div>
@endsection
