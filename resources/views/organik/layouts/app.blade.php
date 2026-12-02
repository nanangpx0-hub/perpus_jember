<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Dashboard Organik Perpustakaan Digital BPS Kabupaten Jember">
  <title>@yield('title', 'Dashboard Organik') - Perpustakaan Digital BPS Jember</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/logo-bps.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <script src="https://unpkg.com/lucide@latest"></script>
  @vite(['resources/css/app.css'])

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #f8fbff;
      color: #0f172a;
    }
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #f1f5f9;
    }
    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
  </style>
  @stack('styles')
</head>

<body class="min-h-screen flex flex-col antialiased">
  <div class="flex h-screen overflow-hidden bg-[#f8fbff]">

    <!-- Sidebar Backdrop (Mobile) -->
    <div 
      id="sidebar-backdrop" 
      class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs transition-opacity lg:hidden hidden"
      onclick="toggleSidebar()"
    ></div>

    <!-- Main Sidebar -->
    <aside 
      id="organik-sidebar" 
      class="fixed inset-y-0 left-0 z-50 w-72 bg-[#082b62] text-white flex flex-col justify-between transition-transform duration-300 ease-in-out -translate-x-full lg:static lg:translate-x-0 shadow-2xl lg:shadow-none"
    >
      <div>
        <div class="flex h-[72px] items-center justify-between px-6 border-b border-white/10 bg-[#06204a]">
          <a href="{{ route('organik.dashboard') }}" class="flex items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 p-1.5 shadow-inner">
              <img src="{{ asset('assets/images/logo-bps.svg') }}" alt="Logo BPS" class="h-full w-full object-contain">
            </span>
            <div class="flex flex-col">
              <span class="text-xs font-black tracking-wider uppercase text-white">PERPUSTAKAAN DIGITAL</span>
              <span class="text-[10px] font-semibold text-yellow-300">PANEL ORGANIK BPS</span>
            </div>
          </a>
          <button 
            type="button" 
            onclick="toggleSidebar()" 
            class="rounded-lg p-1 text-blue-200 hover:bg-white/10 lg:hidden"
            aria-label="Tutup Menu"
          >
            <i data-lucide="x" class="h-5 w-5"></i>
          </button>
        </div>

        <!-- Navigation Menu (Only Organik Allowed Menus) -->
        <nav class="mt-4 px-4 space-y-1 overflow-y-auto max-h-[calc(100vh-170px)]">
          <div class="px-3 py-2 text-[10px] font-extrabold uppercase tracking-widest text-blue-300/80">
            Menu Organik
          </div>

          <!-- 1. Dashboard -->
          <a 
            href="{{ route('organik.dashboard') }}" 
            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-semibold transition-all {{ request()->routeIs('organik.dashboard*') || request()->routeIs('organik.entry') ? 'bg-[#1565c0] text-white shadow-md' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}"
          >
            <i data-lucide="layout-dashboard" class="h-4 w-4 shrink-0 {{ request()->routeIs('organik.dashboard*') || request()->routeIs('organik.entry') ? 'text-yellow-300' : 'text-blue-200' }}"></i>
            <span>Dashboard</span>
          </a>

          <!-- 2. Manajemen Buku -->
          <a 
            href="{{ route('organik.books.index') }}" 
            class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-semibold transition-all {{ request()->routeIs('organik.books*') ? 'bg-[#1565c0] text-white shadow-md' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}"
          >
            <div class="flex items-center gap-3">
              <i data-lucide="book-open" class="h-4 w-4 shrink-0 {{ request()->routeIs('organik.books*') ? 'text-yellow-300' : 'text-blue-200' }}"></i>
              <span>Manajemen Buku</span>
            </div>
            <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-bold text-white">
              {{ \App\Models\Book::count() }}
            </span>
          </a>

          <!-- 3. Manajemen Berita -->
          <a 
            href="{{ route('organik.berita.index') }}" 
            class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-semibold transition-all {{ request()->routeIs('organik.berita*') ? 'bg-[#1565c0] text-white shadow-md' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}"
          >
            <div class="flex items-center gap-3">
              <i data-lucide="newspaper" class="h-4 w-4 shrink-0 {{ request()->routeIs('organik.berita*') ? 'text-yellow-300' : 'text-blue-200' }}"></i>
              <span>Manajemen Berita</span>
            </div>
            <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-bold text-white">
              {{ \App\Models\Berita::count() }}
            </span>
          </a>

          <div class="pt-4 px-3 py-2 text-[10px] font-extrabold uppercase tracking-widest text-blue-300/80">
            Tautan Publik
          </div>

          <a 
            href="{{ route('katalog.index') }}" 
            target="_blank"
            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-blue-100 hover:bg-white/10 hover:text-white transition-all"
          >
            <i data-lucide="external-link" class="h-4 w-4 shrink-0 text-blue-200"></i>
            <span>Katalog Publik</span>
          </a>

          <a 
            href="{{ route('berita.index') }}" 
            target="_blank"
            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-blue-100 hover:bg-white/10 hover:text-white transition-all"
          >
            <i data-lucide="globe" class="h-4 w-4 shrink-0 text-blue-200"></i>
            <span>Berita Publik</span>
          </a>
        </nav>
      </div>

      <!-- Sidebar Footer User Profile -->
      <div class="p-4 border-t border-white/10 bg-[#061d45]">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2.5 min-w-0">
            <img 
              src="{{ Auth::user() ? Auth::user()->avatar_url : 'https://ui-avatars.com/api/?name=Organik&background=1565c0&color=fff' }}" 
              alt="Avatar Organik" 
              class="h-9 w-9 rounded-full object-cover border border-white/20 shrink-0"
            >
            <div class="min-w-0">
              <p class="text-xs font-bold text-white truncate">{{ Auth::user() ? Auth::user()->name : 'Organik BPS' }}</p>
              <span class="inline-flex items-center gap-1 text-[10px] text-yellow-300 font-semibold">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                Organik BPS
              </span>
            </div>
          </div>

          <form action="{{ route('organik.logout') }}" method="POST">
            @csrf
            <button 
              type="submit" 
              class="rounded-lg p-2 text-blue-300 hover:bg-white/10 hover:text-white transition"
              title="Keluar / Logout"
            >
              <i data-lucide="log-out" class="h-4 w-4"></i>
            </button>
          </form>
        </div>
      </div>
    </aside>

    <!-- Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
      
      <!-- Top Navigation Bar -->
      <header class="sticky top-0 z-30 flex h-[72px] items-center justify-between border-b border-slate-200 bg-white/95 px-4 sm:px-8 backdrop-blur-md">
        <div class="flex items-center gap-3">
          <button 
            type="button" 
            onclick="toggleSidebar()" 
            class="rounded-xl p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
            aria-label="Buka Menu"
          >
            <i data-lucide="menu" class="h-6 w-6"></i>
          </button>

          <div>
            <h1 class="text-base sm:text-lg font-black text-[#082b62] leading-tight">
              @yield('header_title', 'Dashboard Organik')
            </h1>
            <p class="text-[11px] text-slate-500 hidden sm:block">
              @yield('header_subtitle', 'Kelola dan publikasikan buku statistik serta berita kegiatan BPS Kabupaten Jember.')
            </p>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <a 
            href="{{ route('home') }}" 
            target="_blank"
            class="hidden sm:inline-flex items-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50/70 px-3.5 py-2 text-xs font-bold text-[#082b62] hover:bg-blue-100 hover:text-blue-900 transition"
            title="Buka Website Pengunjung"
          >
            <i data-lucide="external-link" class="h-3.5 w-3.5 text-blue-700"></i>
            <span>Lihat Website</span>
          </a>

          <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
            <img 
              src="{{ Auth::user() ? Auth::user()->avatar_url : 'https://ui-avatars.com/api/?name=Organik&background=1565c0&color=fff' }}" 
              alt="Avatar" 
              class="h-8 w-8 rounded-full object-cover border border-slate-200"
            >
            <div class="hidden xl:flex flex-col text-left">
              <span class="text-xs font-bold text-slate-800 leading-tight">{{ Auth::user() ? Auth::user()->name : 'Organik' }}</span>
              <span class="text-[10px] font-semibold text-amber-700">Role Organik</span>
            </div>
          </div>
        </div>
      </header>

      <!-- Main Body Content -->
      <main class="flex-1 p-4 sm:p-6 lg:p-8">
        @if(session('success'))
          <div class="mb-6 flex items-center justify-between gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-900 shadow-xs">
            <div class="flex items-center gap-3">
              <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-xs">
                <i data-lucide="check-circle" class="h-5 w-5"></i>
              </span>
              <p class="text-xs sm:text-sm font-semibold">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="rounded-lg p-1 text-emerald-700 hover:bg-emerald-100 transition">
              <i data-lucide="x" class="h-4 w-4"></i>
            </button>
          </div>
        @endif

        @if(session('error'))
          <div class="mb-6 flex items-center justify-between gap-3 rounded-2xl bg-rose-50 border border-rose-200 p-4 text-rose-900 shadow-xs">
            <div class="flex items-center gap-3">
              <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-500 text-white shadow-xs">
                <i data-lucide="alert-octagon" class="h-5 w-5"></i>
              </span>
              <p class="text-xs sm:text-sm font-semibold">{{ session('error') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="rounded-lg p-1 text-rose-700 hover:bg-rose-100 transition">
              <i data-lucide="x" class="h-4 w-4"></i>
            </button>
          </div>
        @endif

        @if(session('warning'))
          <div class="mb-6 flex items-center justify-between gap-3 rounded-2xl bg-amber-50 border border-amber-200 p-4 text-amber-900 shadow-xs">
            <div class="flex items-center gap-3">
              <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-amber-500 text-white shadow-xs">
                <i data-lucide="alert-triangle" class="h-5 w-5"></i>
              </span>
              <p class="text-xs sm:text-sm font-semibold">{{ session('warning') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="rounded-lg p-1 text-amber-700 hover:bg-amber-100 transition">
              <i data-lucide="x" class="h-4 w-4"></i>
            </button>
          </div>
        @endif

        @if($errors->any())
          <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 p-4 text-rose-900 shadow-xs">
            <div class="flex items-center gap-2 mb-2 font-bold text-xs sm:text-sm">
              <i data-lucide="alert-circle" class="h-4 w-4 text-rose-600"></i>
              <span>Terdapat kesalahan pada isian form:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-1 text-rose-700">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </main>

      <!-- Footer -->
      <footer class="border-t border-slate-200 bg-white py-4 px-6 text-center sm:text-left">
        <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-2">
          <span>&copy; {{ date('Y') }} <strong>Badan Pusat Statistik Kabupaten Jember</strong>. Seluruh Hak Cipta Dilindungi.</span>
          <span class="text-[11px] text-slate-400">Panel Organik Perpustakaan Digital</span>
        </div>
      </footer>
    </div>
  </div>

  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('organik-sidebar');
      const backdrop = document.getElementById('sidebar-backdrop');
      if (!sidebar) return;

      if (sidebar.classList.contains('-translate-x-full')) {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
      } else {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      if (typeof lucide !== 'undefined') {
        lucide.createIcons();
      }
    });
  </script>
  @stack('scripts')
</body>
</html>
