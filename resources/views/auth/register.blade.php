@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 flex items-center justify-center p-4 py-12">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="bg-slate-900 p-8 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center space-x-2 text-blue-500 mb-4">
                <i data-lucide="coffee" class="h-8 w-8"></i>
            </a>
            <h1 class="text-2xl font-serif text-white mb-2">Daftar Akun Baru</h1>
            <p class="text-slate-400 text-sm">Bergabunglah untuk pengalaman reservasi yang lebih mudah</p>
        </div>

        <div class="p-8">
            @if($errors->any())
                <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-6 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                    <div class="relative">
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full pl-11 pr-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" />
                        <i data-lucide="user" class="absolute left-4 top-3.5 h-5 w-5 text-slate-400"></i>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Nomor Telepon</label>
                    <div class="relative">
                        <input type="tel" name="phone" value="{{ old('phone') }}" required class="w-full pl-11 pr-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" />
                        <i data-lucide="phone" class="absolute left-4 top-3.5 h-5 w-5 text-slate-400"></i>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Email</label>
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full pl-11 pr-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" />
                        <i data-lucide="mail" class="absolute left-4 top-3.5 h-5 w-5 text-slate-400"></i>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" name="password" required minlength="8" class="w-full pl-11 pr-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" />
                        <i data-lucide="lock" class="absolute left-4 top-3.5 h-5 w-5 text-slate-400"></i>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-lg transition-colors flex justify-center items-center mt-4">
                    Daftar
                </button>
            </form>

            <div class="mt-8 text-center text-sm text-slate-600">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600 font-medium hover:text-blue-700">Masuk</a>
            </div>
        </div>
    </div>
</div>
@endsection
