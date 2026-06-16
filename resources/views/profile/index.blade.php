@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-8">
            <p class="text-sm font-semibold text-slate-500 tracking-wider uppercase mb-1">Pengaturan Akun</p>
            <h1 class="text-3xl font-bold text-slate-900">Profil Saya</h1>
        </div>

        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center">
            <i data-lucide="check-circle" class="h-5 w-5 mr-2"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 flex items-center">
            <i data-lucide="alert-circle" class="h-5 w-5 mr-2"></i>
            <span class="font-medium">Terdapat kesalahan pengisian data. Silakan periksa kembali.</span>
        </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 mb-6 shadow-sm">
            <h2 class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-6">Informasi Akun (Tidak Dapat Diubah)</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-2">Email</label>
                    <div class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-slate-700 font-medium">
                        {{ auth()->user()->email }}
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-2">Role</label>
                    <div class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-slate-700 font-bold uppercase">
                        {{ auth()->user()->role ?? 'PELANGGAN' }}
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-2">Bergabung Sejak</label>
                    <div class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg text-slate-700 font-medium">
                        {{ auth()->user()->created_at->translatedFormat('d F Y') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 mb-6 shadow-sm">
            <h2 class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-6">Edit Data Diri</h2>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full px-4 py-3 bg-white border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-slate-900 font-medium {{ $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}">
                        @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-2">Nomor WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required class="w-full px-4 py-3 bg-white border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-slate-900 font-medium {{ $errors->has('phone') ? 'border-red-500' : 'border-slate-300' }}">
                        @error('phone') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-100">
                    <button type="submit" class="bg-slate-900 hover:bg-black text-white px-8 py-3 rounded-xl font-bold tracking-wide transition-colors shadow-md">
                        SIMPAN PERUBAHAN
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
            <h2 class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-6">Ubah Kata Sandi</h2>

            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-2">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" required class="w-full px-4 py-3 bg-white border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors {{ $errors->has('current_password') ? 'border-red-500' : 'border-slate-300' }}">
                        @error('current_password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-2">Kata Sandi Baru</label>
                        <input type="password" name="password" required class="w-full px-4 py-3 bg-white border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors {{ $errors->has('password') ? 'border-red-500' : 'border-slate-300' }}">
                        @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-2">Konfirmasi Sandi Baru</label>
                        <input type="password" name="password_confirmation" required class="w-full px-4 py-3 bg-white border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-100">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold tracking-wide transition-colors shadow-md">
                        PERBARUI SANDI
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
