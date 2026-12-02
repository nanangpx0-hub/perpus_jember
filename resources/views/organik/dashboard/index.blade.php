@extends('organik.layouts.app')

@section('title', 'Dashboard Organik')
@section('header_title', 'Dashboard Konten & Publikasi Organik')
@section('header_subtitle', 'Ringkasan publikasi buku statistik, berita kegiatan, dan aktivitas terbaru.')

@section('content')
<div class="space-y-6">

  <!-- 1. Top Metrics Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
    
    <!-- Card Buku Published -->
    <div class="relative overflow-hidden rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div>
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Buku Dipublikasikan</span>
          <h3 class="text-2xl sm:text-3xl font-black text-[#082b62] mt-1">{{ number_format($publishedBooks) }}</h3>
          <div class="mt-2 flex items-center gap-2 text-[11px]">
            <span class="inline-flex items-center gap-1 font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">
              <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
              {{ $totalBooks }} Total
            </span>
            <span class="text-slate-400">&bull;</span>
            <span class="text-slate-500 font-medium">{{ $draftBooks }} Draft</span>
          </div>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-[#1565c0]">
          <i data-lucide="book-open" class="h-6 w-6"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-[#082b62] to-blue-600"></div>
    </div>

    <!-- Card Berita Published -->
    <div class="relative overflow-hidden rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div>
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Berita Dipublikasikan</span>
          <h3 class="text-2xl sm:text-3xl font-black text-[#082b62] mt-1">{{ number_format($publishedBeritas) }}</h3>
          <div class="mt-2 flex items-center gap-2 text-[11px]">
            <span class="inline-flex items-center gap-1 font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">
              <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
              {{ $totalBeritas }} Total
            </span>
            <span class="text-slate-400">&bull;</span>
            <span class="text-slate-500 font-medium">{{ $draftBeritas }} Draft</span>
          </div>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-700">
          <i data-lucide="newspaper" class="h-6 w-6"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-400 to-yellow-500"></div>
    </div>

    <!-- Card Konten Saya -->
    <div class="relative overflow-hidden rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div>
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Konten Buatan Saya</span>
          <h3 class="text-2xl sm:text-3xl font-black text-[#082b62] mt-1">{{ number_format($myBooksCount + $myBeritasCount) }}</h3>
          <div class="mt-2 flex items-center gap-2 text-[11px]">
            <span class="inline-flex items-center gap-1 font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md">
              {{ $myBooksCount }} Buku
            </span>
            <span class="text-slate-400">&bull;</span>
            <span class="font-semibold text-amber-800 bg-amber-50 px-2 py-0.5 rounded-md">
              {{ $myBeritasCount }} Berita
            </span>
          </div>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-700">
          <i data-lucide="file-check-2" class="h-6 w-6"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-sky-500 to-blue-500"></div>
    </div>

    <!-- Card Pembacaan Publik -->
    <div class="relative overflow-hidden rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <div>
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pembacaan Buku</span>
          <h3 class="text-2xl sm:text-3xl font-black text-[#082b62] mt-1">{{ number_format($totalViews) }}</h3>
          <div class="mt-2 flex items-center gap-2 text-[11px]">
            <span class="inline-flex items-center gap-1 font-bold text-yellow-800 bg-yellow-100 px-2 py-0.5 rounded-md">
              <i data-lucide="sparkles" class="h-3 w-3 text-yellow-600"></i>
              {{ $myDraftBooksCount + $myDraftBeritasCount }} Draft Saya
            </span>
          </div>
        </div>
        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
          <i data-lucide="eye" class="h-6 w-6"></i>
        </div>
      </div>
      <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-500"></div>
    </div>

  </div>

  <!-- 2. Quick Action Strip -->
  <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 border border-slate-200/90 shadow-xs">
    <div class="flex items-center gap-2">
      <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-50 text-[#082b62]">
        <i data-lucide="command" class="h-4 w-4"></i>
      </span>
      <span class="text-xs font-bold text-slate-800">Aksi Cepat Organik:</span>
    </div>

    <div class="flex flex-wrap items-center gap-2">
      <a 
        href="{{ route('organik.books.create') }}" 
        class="inline-flex items-center gap-1.5 rounded-xl bg-[#082b62] px-3.5 py-2 text-xs font-bold text-white shadow-xs hover:bg-blue-900 transition"
      >
        <i data-lucide="plus-circle" class="h-3.5 w-3.5 text-yellow-400"></i>
        <span>Tambah Buku Baru</span>
      </a>

      <a 
        href="{{ route('organik.berita.create') }}" 
        class="inline-flex items-center gap-1.5 rounded-xl bg-amber-400 px-3.5 py-2 text-xs font-extrabold text-slate-900 shadow-xs hover:bg-yellow-400 transition"
      >
        <i data-lucide="file-plus" class="h-3.5 w-3.5 text-[#082b62]"></i>
        <span>Tambah Berita Baru</span>
      </a>

      <a 
        href="{{ route('organik.books.index') }}" 
        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-700 hover:bg-slate-100 transition"
      >
        <i data-lucide="book-open" class="h-3.5 w-3.5 text-blue-600"></i>
        <span>Kelola Buku</span>
      </a>

      <a 
        href="{{ route('organik.berita.index') }}" 
        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-bold text-slate-700 hover:bg-slate-100 transition"
      >
        <i data-lucide="newspaper" class="h-3.5 w-3.5 text-amber-600"></i>
        <span>Kelola Berita</span>
      </a>
    </div>
  </div>

  <!-- 3. Recent Publication Activity & Simple Statistics -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    
    <!-- Recent Publication Activity -->
    <div class="lg:col-span-7 rounded-2xl bg-white p-5 sm:p-6 border border-slate-200/90 shadow-xs">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
        <div>
          <h4 class="text-sm font-extrabold text-[#082b62]">Aktivitas Publikasi Terbaru</h4>
          <p class="text-xs text-slate-400">Pembaruan buku dan berita kegiatan terkini pada sistem.</p>
        </div>
        <span class="inline-flex items-center gap-1 rounded-xl bg-blue-50 px-3 py-1 text-[11px] font-bold text-blue-700">
          <i data-lucide="clock" class="h-3.5 w-3.5"></i>
          <span>Terkini</span>
        </span>
      </div>

      <div class="space-y-3">
        @forelse($recentActivities as $activity)
          <div class="flex items-center justify-between gap-3 p-3 rounded-xl border border-slate-100 hover:border-blue-200 hover:bg-blue-50/30 transition">
            <div class="flex items-center gap-3 min-w-0">
              <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $activity['type'] === 'book' ? 'bg-blue-50 text-[#1565c0]' : 'bg-amber-50 text-amber-700' }}">
                <i data-lucide="{{ $activity['type'] === 'book' ? 'book-open' : 'newspaper' }}" class="h-4 w-4"></i>
              </span>
              <div class="min-w-0">
                <a href="{{ $activity['url'] }}" class="text-xs font-bold text-slate-900 hover:text-blue-700 transition truncate block">
                  {{ $activity['title'] }}
                </a>
                <div class="flex flex-wrap items-center gap-2 mt-0.5 text-[11px] text-slate-500">
                  <span class="font-semibold text-blue-700">{{ $activity['category'] }}</span>
                  <span>&bull;</span>
                  <span>{{ $activity['actor'] }}</span>
                  @if($activity['is_mine'])
                    <span class="rounded bg-yellow-100 px-1.5 py-0.2 text-[10px] font-bold text-amber-900">Milik Anda</span>
                  @endif
                </div>
              </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
              @if($activity['status'] === 'published')
                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 border border-emerald-200">
                  <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                  Published
                </span>
              @else
                <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-bold text-amber-800 border border-amber-200">
                  <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                  Draft
                </span>
              @endif
              <span class="text-[10px] text-slate-400 hidden sm:inline">
                {{ $activity['updated_at'] ? $activity['updated_at']->diffForHumans() : '-' }}
              </span>
            </div>
          </div>
        @empty
          <div class="py-10 text-center text-xs text-slate-400">
            Belum ada aktivitas publikasi buku atau berita.
          </div>
        @endforelse
      </div>
    </div>

    <!-- Simple Stats: My Publication Breakdown & Category Distribution -->
    <div class="lg:col-span-5 space-y-6">
      <div class="rounded-2xl bg-white p-5 sm:p-6 border border-slate-200/90 shadow-xs">
        <div class="pb-3 border-b border-slate-100 mb-4">
          <h4 class="text-sm font-extrabold text-[#082b62]">Ringkasan Status Konten Anda</h4>
          <p class="text-xs text-slate-400">Konten yang Anda buat dapat dipublikasikan atau ditarik ke Draft.</p>
        </div>

        <div class="grid grid-cols-2 gap-3 text-xs">
          <div class="rounded-xl bg-blue-50/60 border border-blue-100 p-3.5">
            <span class="text-[11px] font-bold text-blue-900 block">Buku Saya</span>
            <span class="text-xl font-black text-[#082b62] mt-1 block">{{ $myBooksCount }}</span>
            <p class="text-[11px] text-slate-500 mt-1">{{ $myPublishedBooksCount }} Published &bull; {{ $myDraftBooksCount }} Draft</p>
          </div>
          <div class="rounded-xl bg-amber-50/60 border border-amber-100 p-3.5">
            <span class="text-[11px] font-bold text-amber-900 block">Berita Saya</span>
            <span class="text-xl font-black text-[#082b62] mt-1 block">{{ $myBeritasCount }}</span>
            <p class="text-[11px] text-slate-500 mt-1">{{ $myPublishedBeritasCount }} Published &bull; {{ $myDraftBeritasCount }} Draft</p>
          </div>
        </div>
      </div>

      <div class="rounded-2xl bg-white p-5 sm:p-6 border border-slate-200/90 shadow-xs">
        <div class="pb-3 border-b border-slate-100 mb-4">
          <h4 class="text-sm font-extrabold text-[#082b62]">Publikasi Buku per Kategori</h4>
          <p class="text-xs text-slate-400">Distribusi buku berstatus Published di katalog publik.</p>
        </div>

        <div class="space-y-3">
          @php $maxCat = max(1, (int) $categoryStats->max('books_count')); @endphp
          @forelse($categoryStats as $cat)
            <div>
              <div class="flex items-center justify-between text-xs mb-1">
                <span class="font-semibold text-slate-700 truncate pr-2">{{ $cat->name }}</span>
                <span class="font-extrabold text-[#082b62] shrink-0">{{ $cat->books_count }} buku</span>
              </div>
              <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                <div 
                  class="h-full rounded-full bg-gradient-to-r from-[#082b62] to-[#1565c0]" 
                  style="width: {{ round(($cat->books_count / $maxCat) * 100) }}%"
                ></div>
              </div>
            </div>
          @empty
            <p class="text-xs text-slate-400 text-center py-4">Belum ada kategori buku.</p>
          @endforelse
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
