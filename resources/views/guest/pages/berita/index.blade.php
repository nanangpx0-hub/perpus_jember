@extends('guest.layouts.app')

@section('title', 'Berita dan Kegiatan - Perpustakaan Digital BPS Kabupaten Jember')

@section('content')
<!-- Hero Header -->
<div class="bg-gradient-to-b from-[#082b62] to-[#0f4c9c] text-white py-10 md:py-14">
  <div class="site-width">
    <nav class="flex items-center gap-2 text-xs text-blue-200 mb-4" aria-label="Breadcrumb">
      <a href="{{ route('home') }}" class="hover:text-white transition flex items-center gap-1">
        <i data-lucide="home" class="h-3.5 w-3.5"></i>
        <span>Beranda</span>
      </a>
      <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-blue-300/60"></i>
      <span class="text-white font-medium">Berita dan Kegiatan</span>
    </nav>

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div class="max-w-2xl xl:max-w-3xl 2xl:max-w-4xl">
        <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1 text-xs font-semibold text-blue-200 backdrop-blur-xs mb-3 border border-white/15">
          <i data-lucide="newspaper" class="h-3.5 w-3.5 text-yellow-400"></i>
          <span>KABAR & AGENDA KEGIATAN RESMI</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white leading-tight">
          Berita & Informasi Statistik
        </h1>
        <p class="mt-2.5 text-sm md:text-base text-blue-100 leading-relaxed">
          Liputan rilis Berita Resmi Statistik (BRS), agenda survei dan sensus, sosialisasi literasi data, serta kegiatan kedinasan BPS Kabupaten Jember.
        </p>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <div class="rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-4 py-3 text-center">
          <span class="text-[11px] text-blue-200 block">Berita Terbit</span>
          <span class="text-xl font-black text-white">{{ number_format($totalBerita) }}</span>
        </div>
        <div class="rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-4 py-3 text-center">
          <span class="text-[11px] text-blue-200 block">Kategori</span>
          <span class="text-xl font-black text-yellow-300">{{ $categories->count() }}</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="site-width py-8 md:py-10">

  <!-- Search & Filter Controls -->
  <div class="rounded-2xl bg-white p-5 md:p-6 shadow-xs border border-slate-200/80 mb-8">
    <form method="GET" action="{{ route('berita.index') }}" id="filterForm">
      <div class="grid gap-4 md:grid-cols-12 items-end">
        
        <!-- Search Input -->
        <div class="md:col-span-5">
          <label for="search" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
            Pencarian Berita
          </label>
          <div class="relative flex items-center">
            <i data-lucide="search" class="absolute left-3.5 h-4 w-4 text-slate-400"></i>
            <input 
              type="text" 
              id="search" 
              name="search" 
              value="{{ $search }}" 
              placeholder="Cari inflasi, pelatihan, sosialisasi, Desa Cantik..." 
              class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-10 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1565c0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition"
            >
            @if(!empty($search))
              <a href="{{ route('berita.index', array_merge(request()->except(['search', 'page']), ['search' => ''])) }}" class="absolute right-3 text-slate-400 hover:text-slate-600" title="Hapus Kata Kunci">
                <i data-lucide="x" class="h-4 w-4"></i>
              </a>
            @endif
          </div>
        </div>

        <!-- Filter Kategori -->
        <div class="md:col-span-3">
          <label for="kategori" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
            Kategori Berita
          </label>
          <select 
            id="kategori" 
            name="kategori" 
            onchange="this.form.submit()"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-sm text-slate-800 focus:border-[#1565c0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition"
          >
            <option value="all">Semua Kategori</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->slug }}" {{ (string) $selectedCategory === (string) $cat->slug || (string) $selectedCategory === (string) $cat->id ? 'selected' : '' }}>
                {{ $cat->name }} ({{ $cat->beritas_count }})
              </option>
            @endforeach
          </select>
        </div>

        <!-- Filter Tahun -->
        <div class="md:col-span-2">
          <label for="tahun" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
            Tahun
          </label>
          <select 
            id="tahun" 
            name="tahun" 
            onchange="this.form.submit()"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-sm text-slate-800 focus:border-[#1565c0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition"
          >
            <option value="all">Semua Tahun</option>
            @foreach($years as $yr)
              <option value="{{ $yr }}" {{ (string) $selectedYear === (string) $yr ? 'selected' : '' }}>
                {{ $yr }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Sort & Action Buttons -->
        <div class="md:col-span-2 flex items-center gap-2">
          <div class="flex-grow">
            <label for="sort" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
              Urutan
            </label>
            <select 
              id="sort" 
              name="sort" 
              onchange="this.form.submit()"
              class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-sm text-slate-800 focus:border-[#1565c0] focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition"
            >
              <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
              <option value="terlama" {{ $sort === 'terlama' ? 'selected' : '' }}>Terlama</option>
              <option value="judul_asc" {{ $sort === 'judul_asc' ? 'selected' : '' }}>Judul A-Z</option>
              <option value="judul_desc" {{ $sort === 'judul_desc' ? 'selected' : '' }}>Judul Z-A</option>
            </select>
          </div>

          <button 
            type="submit" 
            class="rounded-xl bg-[#082b62] p-2.5 text-white hover:bg-blue-900 transition shrink-0 self-end" 
            title="Terapkan Filter"
          >
            <i data-lucide="filter" class="h-5 w-5"></i>
          </button>
        </div>

      </div>

      <!-- Quick Category Pills -->
      @if($categories->isNotEmpty())
        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-2">
          <span class="text-xs font-semibold text-slate-500 mr-1">Kategori:</span>
          <a 
            href="{{ route('berita.index', array_merge(request()->except(['kategori', 'page']), ['kategori' => 'all'])) }}"
            class="rounded-full px-3 py-1 text-xs font-semibold transition {{ empty($selectedCategory) || $selectedCategory === 'all' ? 'bg-[#082b62] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
          >
            Semua
          </a>
          @foreach($categories as $cat)
            <a 
              href="{{ route('berita.index', array_merge(request()->except(['kategori', 'page']), ['kategori' => $cat->slug])) }}"
              class="rounded-full px-3 py-1 text-xs font-semibold transition {{ (string) $selectedCategory === (string) $cat->slug || (string) $selectedCategory === (string) $cat->id ? 'bg-[#082b62] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
            >
              {{ $cat->name }} <span class="opacity-75">({{ $cat->beritas_count }})</span>
            </a>
          @endforeach

          @if(!empty($search) || ($selectedCategory && $selectedCategory !== 'all') || ($selectedYear && $selectedYear !== 'all') || $sort !== 'terbaru')
            <a href="{{ route('berita.index') }}" class="ml-auto inline-flex items-center gap-1 text-xs font-bold text-rose-600 hover:text-rose-700 transition">
              <i data-lucide="rotate-ccw" class="h-3 w-3"></i>
              <span>Reset Filter</span>
            </a>
          @endif
        </div>
      @endif
    </form>
  </div>

  <!-- Main Content Grid with Sidebar -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

    <!-- News List Column (8 Columns) -->
    <div class="lg:col-span-8 space-y-6">

      <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-200">
        <h2 class="text-base font-extrabold text-[#082b62] flex items-center gap-2">
          <span>Daftar Berita & Agenda</span>
          <span class="text-xs font-bold bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full">
            {{ $berita->total() }} Artikel
          </span>
        </h2>
        
        @if(!empty($search))
          <span class="text-xs text-slate-500">
            Hasil pencarian: <strong class="text-slate-800">"{{ $search }}"</strong>
          </span>
        @endif
      </div>

      <!-- Responsive Cards Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-3 gap-6">
        @forelse($berita as $item)
          <article class="group flex flex-col rounded-2xl border border-slate-200/90 bg-white shadow-xs hover:shadow-lg transition-all duration-300 hover:-translate-y-1 overflow-hidden">
            <!-- Thumbnail Image -->
            <a href="{{ route('berita.show', $item) }}" class="relative aspect-video w-full overflow-hidden bg-slate-100 block">
              <img 
                src="{{ $item->foto_url }}" 
                alt="{{ $item->nama_kegiatan }}"
                loading="lazy"
                onerror="this.onerror=null;this.src='{{ asset('assets/images/bg-berita.webp') }}';"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
              >
              <!-- Date Tag Floating -->
              <div class="absolute bottom-3 left-3 z-10">
                <span class="inline-flex items-center gap-1 rounded-lg bg-slate-900/80 backdrop-blur-xs px-2.5 py-1 text-[11px] font-bold text-white shadow-sm">
                  <i data-lucide="calendar" class="h-3 w-3 text-yellow-400"></i>
                  <span>{{ $item->tanggal_formatted }}</span>
                </span>
              </div>
            </a>

            <!-- Card Body -->
            <div class="p-5 flex flex-col flex-grow justify-between">
              <div>
                <div class="flex flex-wrap items-center gap-2 text-[11px] text-slate-400 mb-2">
                  @if($item->category)
                    <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-[10px] font-bold {{ $item->category->badge_classes }}">
                      {{ $item->category->name }}
                    </span>
                  @else
                    <span class="font-semibold text-blue-700">Agenda & Berita</span>
                  @endif
                  <span>&bull;</span>
                  <span>{{ $item->estimasi_baca }}</span>
                </div>

                <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-700 transition leading-snug line-clamp-2">
                  <a href="{{ route('berita.show', $item) }}">
                    {{ $item->nama_kegiatan }}
                  </a>
                </h3>

                <p class="mt-2 text-xs text-slate-600 line-clamp-3 leading-relaxed">
                  {{ $item->ringkasan }}
                </p>
              </div>

              <!-- Card Footer -->
              <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-[11px] font-medium text-slate-400">
                  Humas BPS Jember
                </span>
                
                <a 
                  href="{{ route('berita.show', $item) }}" 
                  class="inline-flex items-center gap-1 text-xs font-bold text-blue-700 hover:text-blue-900 transition group/btn"
                >
                  <span>Selengkapnya</span>
                  <i data-lucide="chevron-right" class="h-3.5 w-3.5 transition group-hover/btn:translate-x-0.5"></i>
                </a>
              </div>
            </div>
          </article>
        @empty
          <div class="md:col-span-2 rounded-2xl bg-white p-12 text-center border border-slate-200">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 mx-auto mb-3">
              <i data-lucide="search-x" class="h-7 w-7"></i>
            </div>
            <h4 class="text-base font-bold text-slate-800">Tidak ada berita atau kegiatan ditemukan</h4>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
              Tidak ada arsip berita yang sesuai dengan kriteria filter yang Anda pilih. Coba sesuaikan kata kunci atau bersihkan filter pencarian.
            </p>
            <a 
              href="{{ route('berita.index') }}" 
              class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-[#082b62] px-4 py-2 text-xs font-bold text-white shadow-xs hover:bg-blue-900 transition"
            >
              <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
              <span>Tampilkan Seluruh Berita</span>
            </a>
          </div>
        @endforelse
      </div>

      <!-- Pagination -->
      @if($berita->hasPages())
        <div class="pt-4">
          {{ $berita->links() }}
        </div>
      @endif

    </div>

    <!-- Sidebar Column (4 Columns) -->
    <aside class="lg:col-span-4 space-y-6">

      <!-- Widget 1: Berita Terbaru -->
      <div class="rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs">
        <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-4">
          <i data-lucide="trending-up" class="h-4 w-4 text-blue-600"></i>
          <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
            Berita Terbaru
          </h4>
        </div>

        <div class="space-y-3.5">
          @forelse($recentBerita as $recent)
            <a href="{{ route('berita.show', $recent) }}" class="group flex items-start gap-3 hover:bg-slate-50 p-1.5 rounded-xl transition">
              <div class="relative h-14 w-14 shrink-0 overflow-hidden rounded-lg bg-slate-100 border border-slate-200/80">
                <img 
                  src="{{ $recent->foto_url }}" 
                  alt="{{ $recent->nama_kegiatan }}"
                  loading="lazy"
                  onerror="this.onerror=null;this.src='{{ asset('assets/images/bg-berita.webp') }}';"
                  class="h-full w-full object-cover transition duration-300 group-hover:scale-110"
                >
              </div>
              <div class="flex flex-col justify-between min-w-0">
                <span class="text-[10px] font-semibold text-blue-700 flex items-center gap-1">
                  <i data-lucide="calendar" class="h-2.5 w-2.5 shrink-0"></i>
                  <span>{{ $recent->tanggal_formatted }}</span>
                </span>
                <h5 class="text-xs font-bold text-slate-800 group-hover:text-blue-700 transition line-clamp-2 leading-snug mt-0.5">
                  {{ $recent->nama_kegiatan }}
                </h5>
              </div>
            </a>
          @empty
            <p class="text-xs text-slate-400">Belum ada berita terbit.</p>
          @endforelse
        </div>
      </div>

      <!-- Widget 2: Kategori Berita -->
      @if($categories->isNotEmpty())
        <div class="rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs">
          <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-4">
            <i data-lucide="folder-kanban" class="h-4 w-4 text-blue-600"></i>
            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
              Kategori Berita
            </h4>
          </div>

          <div class="space-y-2">
            @foreach($categories as $cat)
              <a 
                href="{{ route('berita.index', array_merge(request()->except(['kategori', 'page']), ['kategori' => $cat->slug])) }}"
                class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-semibold transition {{ (string) $selectedCategory === (string) $cat->slug ? 'bg-[#082b62] text-white' : 'bg-slate-50 text-slate-700 hover:bg-blue-50 hover:text-blue-800' }}"
              >
                <span class="truncate">{{ $cat->name }}</span>
                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ (string) $selectedCategory === (string) $cat->slug ? 'bg-white/20 text-white' : 'bg-white text-slate-500 border border-slate-200' }}">
                  {{ $cat->beritas_count }}
                </span>
              </a>
            @endforeach
          </div>
        </div>
      @endif

      <!-- Widget 3: Arsip Berdasarkan Tahun -->
      <div class="rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs">
        <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-4">
          <i data-lucide="calendar-range" class="h-4 w-4 text-blue-600"></i>
          <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
            Arsip Tahun Publikasi
          </h4>
        </div>

        <div class="flex flex-wrap gap-2">
          <a 
            href="{{ route('berita.index', array_merge(request()->except(['tahun', 'page']), ['tahun' => 'all'])) }}"
            class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ empty($selectedYear) || $selectedYear === 'all' ? 'bg-[#082b62] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
          >
            Semua ({{ $totalBerita }})
          </a>
          @foreach($years as $yr)
            <a 
              href="{{ route('berita.index', array_merge(request()->except(['tahun', 'page']), ['tahun' => $yr])) }}"
              class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ (string) $selectedYear === (string) $yr ? 'bg-[#082b62] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
            >
              {{ $yr }}
            </a>
          @endforeach
        </div>
      </div>

      <!-- Widget 4: Layanan PST & Katalog -->
      <div class="rounded-2xl bg-gradient-to-br from-[#082b62] to-[#1565c0] p-6 text-white shadow-md relative overflow-hidden">
        <div class="absolute -right-6 -bottom-6 opacity-10">
          <i data-lucide="library" class="h-36 w-36"></i>
        </div>
        <div class="relative z-10">
          <span class="rounded-md bg-yellow-400 text-slate-900 font-black px-2 py-0.5 text-[10px] uppercase">
            Perpustakaan & Konsultasi
          </span>
          <h4 class="font-extrabold text-base mt-2">Butuh Data Statistik Resmi?</h4>
          <p class="text-blue-100 text-xs mt-1.5 leading-relaxed">
            Kunjungi Pelayanan Statistik Terpadu (PST) atau telusuri koleksi buku & publikasi statistik digital Kabupaten Jember secara gratis.
          </p>
          <div class="mt-4 pt-3 border-t border-white/20 flex flex-col gap-2">
            <a 
              href="{{ route('katalog.index') }}" 
              class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-white px-4 py-2 text-xs font-bold text-[#082b62] hover:bg-blue-50 transition"
            >
              <i data-lucide="book-open" class="h-3.5 w-3.5"></i>
              <span>Jelajahi Katalog Buku</span>
            </a>
          </div>
        </div>
      </div>

    </aside>

  </div>

</div>
@endsection
