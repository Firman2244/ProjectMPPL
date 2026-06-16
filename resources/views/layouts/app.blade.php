<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lugo Cafe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: ui-sans-serif, system-ui, sans-serif; }
        .font-serif { font-family: ui-serif, Georgia, serif; }
    </style>
</head>
<body class="min-h-screen flex flex-col font-sans bg-slate-50 text-slate-900">

    <nav class="bg-slate-900 text-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-10 rounded-lg object-cover">
                        <span class="font-serif text-xl sm:text-2xl font-bold tracking-wider uppercase">Lugo Cafe</span>
                    </a>
                </div>

                <div class="hidden lg:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-sm font-medium tracking-wide hover:text-blue-500 transition-colors text-slate-300">Beranda</a>
                    <a href="{{ route('menu.index') }}" class="text-sm font-medium tracking-wide hover:text-blue-500 transition-colors text-slate-300">Menu</a>
                    <a href="{{ route('gallery') }}" class="text-sm font-medium tracking-wide hover:text-blue-500 transition-colors text-slate-300">Galeri</a>
                    <a href="{{ route('reviews') }}" class="text-sm font-medium tracking-wide hover:text-blue-500 transition-colors text-slate-300">Ulasan</a>

                    <div class="relative" id="dropdown-container">
                        <button onclick="toggleDropdown('dropdown-menu')" class="flex items-center space-x-1 text-sm font-medium tracking-wide hover:text-blue-500 transition-colors text-slate-300">
                            <span>Eksplor</span>
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </button>
                        <div id="dropdown-menu" class="hidden absolute top-full right-0 mt-4 w-48 bg-white rounded-xl shadow-xl py-2 border border-slate-100 z-50">
                            <a href="{{ route('about') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-colors">Tentang Kami</a>
                            <a href="{{ route('faq') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-colors">FAQ</a>
                            <a href="{{ route('contact') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-colors">Kontak</a>
                        </div>
                    </div>

                    <div class="h-6 w-px bg-slate-700 mx-1"></div>

                    <div class="flex items-center space-x-4">
                        @guest
                            <a href="{{ route('login') }}" class="text-slate-300 hover:text-white text-sm font-medium transition-colors">Masuk</a>
                            <a href="{{ route('reservation.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-full text-sm font-semibold transition-colors shadow-sm">Pesan Meja</a>
                        @endguest

                        @auth
                            <div class="relative mr-4" id="notification-container">
                                <button onclick="toggleDropdown('notification-dropdown')" class="relative p-2 text-slate-300 hover:text-white transition-colors focus:outline-none rounded-full hover:bg-slate-800">
                                    <i data-lucide="bell" class="h-5 w-5"></i>
                                    @php
                                        if(auth()->user()->role === 'admin') {
                                            $notifs = \App\Models\Notification::where('type', 'admin')->latest()->take(5)->get();
                                        } else {
                                            $notifs = \App\Models\Notification::where('user_id', auth()->id())->latest()->take(5)->get();
                                        }
                                    @endphp
                                    @if($notifs->count() > 0)
                                        <span class="absolute top-1 right-1 h-2.5 w-2.5 bg-red-500 rounded-full border-2 border-slate-900"></span>
                                    @endif
                                </button>

                                <div id="notification-dropdown" class="hidden absolute right-0 mt-4 w-80 bg-white border border-slate-100 rounded-2xl shadow-xl z-50 overflow-hidden">
                                    <div class="p-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                                        <span class="font-bold text-slate-800 text-sm">Notifikasi Baru</span>
                                        @if($notifs->count() > 0)
                                            <form action="{{ route('notifications.read_all') }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-xs text-blue-600 hover:text-blue-800 font-semibold">Baca Semua</button>
                                            </form>
                                        @endif
                                    </div>
                                    <div class="max-h-72 overflow-y-auto">
                                        @forelse($notifs as $notif)
                                            <div class="block p-4 border-b border-slate-50 hover:bg-slate-50 transition-colors relative">
                                                <p class="text-xs font-bold text-slate-900 mb-1">{{ $notif->title }}</p>
                                                <p class="text-xs text-slate-600 mb-2 leading-relaxed">{{ $notif->message }}</p>
                                                <div class="flex justify-between items-center">
                                                    <span class="text-[10px] text-slate-400"><i data-lucide="clock" class="h-3 w-3 inline mr-1"></i>{{ $notif->created_at->diffForHumans() }}</span>
                                                    <form action="{{ route('notifications.read', $notif->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-[10px] text-blue-600 hover:underline">Selesai</button>
                                                    </form>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="p-6 text-center text-slate-500 text-sm">Belum ada pemberitahuan</div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                            <div class="relative" id="user-menu-container">
                                <button onclick="toggleDropdown('user-dropdown')" class="flex items-center space-x-2 focus:outline-none">
                                    <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm shadow-sm">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <span class="text-slate-300 font-medium text-sm hidden md:block">{{ auth()->user()->name }}</span>
                                    <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400"></i>
                                </button>

                                <div id="user-dropdown" class="hidden absolute right-0 mt-4 w-72 bg-white border border-slate-100 rounded-2xl shadow-xl z-50 overflow-hidden">
                                    <div class="p-5 border-b border-slate-100 bg-slate-50">
                                        <div class="font-bold text-slate-900 text-lg truncate">{{ auth()->user()->name }}</div>
                                        <div class="text-slate-500 text-sm mb-3 truncate">{{ auth()->user()->email }}</div>
                                        <div class="inline-flex items-center px-3 py-1 rounded-full {{ auth()->user()->role === 'admin' ? 'bg-red-100 text-red-600 border-red-200' : 'bg-yellow-100 text-yellow-600 border-yellow-200' }} text-xs font-bold border">
                                            <i data-lucide="{{ auth()->user()->role === 'admin' ? 'shield' : 'star' }}" class="h-3 w-3 mr-1.5 fill-current"></i>
                                            {{ strtoupper(auth()->user()->role) }}
                                        </div>
                                    </div>

                                    <div class="py-2 border-b border-slate-100 bg-white">
                                        @if(auth()->user()->role === 'admin')
                                            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-5 py-3.5 text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-colors">
                                                <i data-lucide="layout-dashboard" class="h-5 w-5 mr-4 text-slate-400"></i>
                                                <span class="font-medium tracking-wide text-sm uppercase">Dashboard Admin</span>
                                            </a>
                                        @else
                                            <a href="{{ route('reservation.history') }}" class="flex items-center px-5 py-3.5 text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-colors">
                                                <i data-lucide="package" class="h-5 w-5 mr-4 text-slate-400"></i>
                                                <span class="font-medium tracking-wide text-sm uppercase">Riwayat Transaksi</span>
                                            </a>
                                        @endif

                                        <a href="{{ route('profile.index') }}" class="flex items-center px-5 py-3.5 text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-colors">
                                            <i data-lucide="user" class="h-5 w-5 mr-4 text-slate-400"></i>
                                            <span class="font-medium tracking-wide text-sm uppercase">Profil Saya</span>
                                        </a>
                                    </div>

                                    <div class="py-2 bg-white">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="w-full flex items-center px-5 py-3.5 text-slate-700 hover:bg-slate-50 hover:text-red-500 transition-colors text-left">
                                                <i data-lucide="log-out" class="h-5 w-5 mr-4 text-slate-400"></i>
                                                <span class="font-medium tracking-wide text-sm uppercase">Keluar</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            @if(auth()->user()->role !== 'admin')
                                <a href="{{ route('reservation.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-full text-sm font-semibold transition-colors shadow-sm ml-2">
                                    Pesan Meja
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <div class="flex items-center lg:hidden space-x-4">
                    @if(!auth()->check() || auth()->user()->role !== 'admin')
                        <a href="{{ route('reservation.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-full text-xs font-semibold transition-colors">
                            Pesan
                        </a>
                    @endif
                    <button onclick="toggleDropdown('mobile-menu')" class="text-slate-300 hover:text-white focus:outline-none">
                        <i data-lucide="menu" class="h-6 w-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="hidden lg:hidden bg-slate-800 pb-6 px-4 shadow-xl border-t border-slate-700">
            <div class="flex flex-col space-y-3 pt-4 max-h-[70vh] overflow-y-auto">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1 mt-2">Menu Utama</div>
                <a href="{{ route('home') }}" class="text-base font-medium px-2 py-1.5 rounded-md text-slate-300 hover:text-blue-500">Beranda</a>
                <a href="{{ route('menu.index') }}" class="text-base font-medium px-2 py-1.5 rounded-md text-slate-300 hover:text-blue-500">Menu</a>

                <div class="h-px w-full bg-slate-700 my-4"></div>

                @auth
                    <div class="px-2">
                        <div class="text-slate-300 text-sm font-medium flex items-center space-x-2 mb-4">
                            <i data-lucide="user" class="h-5 w-5 text-blue-500"></i>
                            <span>Login sebagai <b class="text-white">{{ auth()->user()->name }}</b></span>
                        </div>

                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="text-slate-300 text-sm font-medium flex items-center space-x-2 mb-4 hover:text-blue-500">
                                <i data-lucide="layout-dashboard" class="h-5 w-5 text-blue-500"></i>
                                <span>Dashboard Admin</span>
                            </a>
                        @else
                            <a href="{{ route('reservation.history') }}" class="text-slate-300 text-sm font-medium flex items-center space-x-2 mb-4 hover:text-blue-500">
                                <i data-lucide="package" class="h-5 w-5 text-blue-500"></i>
                                <span>Riwayat Transaksi</span>
                            </a>
                        @endif

                        <a href="{{ route('profile.index') }}" class="text-slate-300 text-sm font-medium flex items-center space-x-2 mb-4 hover:text-blue-500">
                            <i data-lucide="settings" class="h-5 w-5 text-blue-500"></i>
                            <span>Profil Saya</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left bg-slate-700 text-white px-4 py-2.5 rounded-md font-medium flex items-center justify-center space-x-2">
                                <i data-lucide="log-out" class="h-4 w-4"></i>
                                <span>Keluar dari Akun</span>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-4 mt-2 px-2">
                        <a href="{{ route('login') }}" class="text-center bg-slate-700 hover:bg-slate-600 text-white px-4 py-2.5 rounded-md font-medium transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="text-center bg-slate-600 hover:bg-slate-500 text-white px-4 py-2.5 rounded-md font-medium transition-colors">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="grow">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-400 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center space-x-3 mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-8 w-8 rounded-md object-cover opacity-90">
                    <span class="font-serif text-xl font-bold text-white uppercase tracking-wider">Lugo Cafe</span>
                </a>
                <p class="text-sm leading-relaxed mb-6">Menyajikan makanan berkualitas terbaik dan suasana nyaman untuk pertemuan Anda.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4 uppercase text-sm tracking-wider">Jam Operasional</h4>
                <ul class="space-y-2 text-sm">
                    <li class="flex justify-between border-b border-slate-800 pb-2"><span>Senin - Jumat</span> <span class="text-slate-300">08:00 - 22:00</span></li>
                    <li class="flex justify-between border-b border-slate-800 pb-2 pt-2"><span>Sabtu - Minggu</span> <span class="text-slate-300">09:00 - 23:00</span></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-4 uppercase text-sm tracking-wider">Temukan Kami</h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start">
                        <i data-lucide="map-pin" class="h-5 w-5 mr-3 text-slate-500 shrink-0"></i>
                        <span class="leading-relaxed">WVHP+P9H, Tertek, Kec. Tulungagung, Kabupaten Tulungagung, Jawa Timur 66216</span>
                    </li>
                    <li class="flex items-center mt-2">
                        <i data-lucide="phone" class="h-5 w-5 mr-3 text-slate-500 shrink-0"></i>
                        <span>+62 813-3425-3334</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-8 border-t border-slate-800 text-sm text-center">
            &copy; {{ date('Y') }} Lugo Cafe. Hak Cipta Dilindungi.
        </div>
    </footer>

    <script>
        lucide.createIcons();

        function toggleDropdown(id) {
            const el = document.getElementById(id);
            if (el.classList.contains('hidden')) {
                el.classList.remove('hidden');
            } else {
                el.classList.add('hidden');
            }
        }

        window.addEventListener('click', function(e) {
            const userContainer = document.getElementById('user-menu-container');
            const userDropdown = document.getElementById('user-dropdown');
            const exploreContainer = document.getElementById('dropdown-container');
            const exploreDropdown = document.getElementById('dropdown-menu');
            const notifContainer = document.getElementById('notification-container');
            const notifDropdown = document.getElementById('notification-dropdown');

            if (userContainer && !userContainer.contains(e.target)) {
                if (userDropdown && !userDropdown.classList.contains('hidden')) {
                    userDropdown.classList.add('hidden');
                }
            }

            if (exploreContainer && !exploreContainer.contains(e.target)) {
                if (exploreDropdown && !exploreDropdown.classList.contains('hidden')) {
                    exploreDropdown.classList.add('hidden');
                }
            }

            if (notifContainer && !notifContainer.contains(e.target)) {
                if (notifDropdown && !notifDropdown.classList.contains('hidden')) {
                    notifDropdown.classList.add('hidden');
                }
            }
        });
    </script>
</body>
</html>
