<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Desa Cipetir')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        cipetir: {
                            green: '#064E3B',
                            emerald: '#15803D',
                            gold: '#EAB308',
                            goldLight: '#FACC15',
                            dark: '#111827',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 text-cipetir-dark min-h-screen flex">
    <!-- Sidebar Dinamis sesuai Permission -->
    <aside class="w-64 bg-cipetir-dark text-gray-200 flex flex-col shrink-0">
        <div class="p-5 border-b border-gray-800 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-cipetir-gold text-cipetir-dark font-black flex items-center justify-center">DC</div>
            <div>
                <p class="font-extrabold text-sm text-white">DESA CIPETIR</p>
                <p class="text-[11px] text-cipetir-goldLight font-semibold">
                    {{ auth()->user()->is_superadmin ? 'Superadmin' : 'Admin Perangkat' }}
                </p>
            </div>
        </div>

        <nav class="flex-1 p-3 space-y-1 text-xs font-semibold overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-cipetir-green text-white font-bold' : 'hover:bg-gray-800' }}">
                Dashboard
            </a>

            @if(auth()->user()->hasPermission('pages'))
            <a href="{{ route('admin.pages.index') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.pages.*') ? 'bg-cipetir-green text-white font-bold' : 'hover:bg-gray-800' }}">
                Berita &amp; Halaman
            </a>
            @endif

            @if(auth()->user()->hasPermission('finances'))
            <a href="{{ route('admin.finances.index') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.finances.*') ? 'bg-cipetir-green text-white font-bold' : 'hover:bg-gray-800' }}">
                Transparansi APBDes
            </a>
            @endif

            @if(auth()->user()->hasPermission('stats'))
            <a href="{{ route('admin.stats.index') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.stats.*') ? 'bg-cipetir-green text-white font-bold' : 'hover:bg-gray-800' }}">
                Statistik &amp; Sensus
            </a>
            @endif

            @if(auth()->user()->hasPermission('services'))
            <a href="{{ route('admin.services.index') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.services.*') ? 'bg-cipetir-green text-white font-bold' : 'hover:bg-gray-800' }}">
                Layanan Surat
            </a>
            @endif

            @if(auth()->user()->hasPermission('potentials'))
            <a href="{{ route('admin.potentials.index') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.potentials.*') ? 'bg-cipetir-green text-white font-bold' : 'hover:bg-gray-800' }}">
                Lapak &amp; Potensi
            </a>
            @endif

            @if(auth()->user()->hasPermission('galleries'))
            <a href="{{ route('admin.galleries.index') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.galleries.*') ? 'bg-cipetir-green text-white font-bold' : 'hover:bg-gray-800' }}">
                Galeri Kegiatan
            </a>
            @endif

            @if(auth()->user()->hasPermission('complaints'))
            <a href="{{ route('admin.complaints.index') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.complaints.*') ? 'bg-cipetir-green text-white font-bold' : 'hover:bg-gray-800' }}">
                Pengaduan Warga
            </a>
            @endif

            @if(auth()->user()->is_superadmin)
            <div class="pt-4 pb-1 px-3 text-[10px] font-extrabold uppercase tracking-wider text-gray-500">Superadmin</div>
            <a href="{{ route('admin.users.index') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.users.*') ? 'bg-cipetir-green text-white font-bold' : 'hover:bg-gray-800' }}">
                Manajemen Admin &amp; Izin
            </a>
            <a href="{{ route('admin.structures.index') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.structures.*') ? 'bg-cipetir-green text-white font-bold' : 'hover:bg-gray-800' }}">
                Struktur &amp; Lembaga
            </a>
            <a href="{{ route('admin.categories.index') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.categories.*') ? 'bg-cipetir-green text-white font-bold' : 'hover:bg-gray-800' }}">
                Kategori Konten
            </a>
            <a href="{{ route('admin.infos.index') }}" class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.infos.*') ? 'bg-cipetir-green text-white font-bold' : 'hover:bg-gray-800' }}">
                Identitas &amp; Kontak Desa
            </a>
            @endif
        </nav>

        <div class="p-3 border-t border-gray-800 space-y-2">
            <a href="{{ route('home') }}" target="_blank" class="block text-center py-2 rounded-lg bg-gray-800 hover:bg-gray-700 text-xs font-semibold">
                Lihat Portal Publik
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2 rounded-lg bg-red-600/20 hover:bg-red-600/30 text-red-300 text-xs font-bold">
                    Keluar ({{ auth()->user()->username }})
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h1 class="text-lg font-extrabold text-cipetir-dark">@yield('page_title', 'Dashboard Admin')</h1>
            <span class="text-xs text-gray-500 font-semibold">{{ auth()->user()->email }}</span>
        </header>

        <main class="p-6 space-y-6 flex-1">
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs font-bold text-red-700">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs font-semibold text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
