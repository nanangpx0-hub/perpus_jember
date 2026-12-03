@extends('guest.layouts.app')

@section('title', $berita->nama_kegiatan . ' - Berita & Kegiatan BPS Kabupaten Jember')

@section('content')
<!-- Top Hero / Breadcrumb Bar -->
<div class="bg-gradient-to-b from-[#082b62] to-[#0f4c9c] text-white py-8 md:py-12">
  <div class="site-width">
    <!-- Breadcrumb -->
    <nav class="flex flex-wrap items-center gap-2 text-xs text-blue-200 mb-4" aria-label="Breadcrumb">
      <a href="{{ route('home') }}" class="hover:text-white transition flex items-center gap-1">
        <i data-lucide="home" class="h-3.5 w-3.5"></i>
        <span>Beranda</span>
      </a>
      <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-blue-300/60"></i>
      <a href="{{ route('berita.index') }}" class="hover:text-white transition">
        <span>Berita & Kegiatan</span>
      </a>
      @if($berita->category)
        <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-blue-300/60"></i>
        <a href="{{ route('berita.index', ['kategori' => $berita->category->slug]) }}" class="hover:text-white transition">
          <span>{{ $berita->category->name }}</span>
        </a>
      @endif
      <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-blue-300/60"></i>
      <span class="text-white font-medium truncate max-w-xs sm:max-w-md xl:max-w-xl 2xl:max-w-2xl">{{ $berita->nama_kegiatan }}</span>
    </nav>

    <div class="max-w-4xl xl:max-w-5xl">
      <div class="flex flex-wrap items-center gap-2 mb-3">
        @if($berita->category)
          <a 
            href="{{ route('berita.index', ['kategori' => $berita->category->slug]) }}"
            class="inline-flex items-center gap-1.5 rounded-full bg-yellow-400 px-3 py-1 text-xs font-extrabold text-slate-900 hover:bg-yellow-300 transition"
          >
            <i data-lucide="tag" class="h-3 w-3"></i>
            <span>{{ $berita->category->name }}</span>
          </a>
        @endif
        <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-blue-200 backdrop-blur-xs border border-white/15">
          <span>LIPUTAN RESMI BPS KABUPATEN JEMBER</span>
        </div>
      </div>

      <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-white leading-tight">
        {{ $berita->nama_kegiatan }}
      </h1>

      <div class="mt-4 flex flex-wrap items-center gap-4 text-xs text-blue-100 font-medium">
        <div class="flex items-center gap-1.5">
          <i data-lucide="calendar" class="h-4 w-4 text-yellow-400"></i>
          <span>{{ $berita->hari_tanggal }}</span>
        </div>
        <span>&bull;</span>
        <div class="flex items-center gap-1.5">
          <i data-lucide="user-check" class="h-4 w-4 text-blue-300"></i>
          <span>Humas BPS Kabupaten Jember</span>
        </div>
        <span>&bull;</span>
        <div class="flex items-center gap-1.5">
          <i data-lucide="clock" class="h-4 w-4 text-blue-300"></i>
          <span>{{ $berita->estimasi_baca }}</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="site-width py-10">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

    <!-- Main Article Body (8 Columns) -->
    <article class="lg:col-span-8 space-y-8">

      <!-- Featured Image -->
      <div class="relative overflow-hidden rounded-2xl bg-slate-100 border border-slate-200/80 shadow-md">
        <img 
          src="{{ $berita->foto_url }}" 
          alt="{{ $berita->nama_kegiatan }}"
          onerror="this.onerror=null;this.src='{{ asset('assets/images/bg-berita.webp') }}';"
          class="w-full h-auto max-h-[500px] object-cover object-center"
        >
        <div class="bg-slate-900/60 backdrop-blur-xs p-3 text-white text-[11px] flex items-center justify-between">
          <span class="flex items-center gap-1.5 truncate">
            <i data-lucide="camera" class="h-3.5 w-3.5 text-yellow-400 shrink-0"></i>
            <span class="truncate">Dokumentasi Liputan BPS Kabupaten Jember</span>
          </span>
          <span class="shrink-0 text-slate-300 font-medium">{{ $berita->tanggal_formatted }}</span>
        </div>
      </div>

      <!-- Article Content -->
      <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/90 shadow-xs">
        @if(!empty($berita->excerpt))
          <div class="mb-6 rounded-xl border-l-4 border-[#082b62] bg-blue-50/50 p-4 text-sm font-medium text-slate-700 leading-relaxed">
            {{ $berita->excerpt }}
          </div>
        @endif

        <div class="article-content max-w-none">
          {!! $berita->safe_content !!}
        </div>

        <!-- Social Share & Tags Bar -->
        <div class="mt-8 pt-6 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs font-bold text-slate-700">Bagikan Berita:</span>
            
            <!-- WhatsApp -->
            <a 
              href="https://api.whatsapp.com/send?text={{ urlencode($berita->nama_kegiatan . ' - ' . url()->current()) }}" 
              target="_blank" 
              rel="noopener noreferrer"
              class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white flex items-center justify-center transition shadow-2xs"
              title="Bagikan ke WhatsApp"
            >
              <i data-lucide="message-circle" class="h-4 w-4"></i>
            </a>

            <!-- Twitter / X -->
            <a 
              href="https://twitter.com/intent/tweet?text={{ urlencode($berita->nama_kegiatan) }}&url={{ urlencode(url()->current()) }}" 
              target="_blank" 
              rel="noopener noreferrer"
              class="h-8 w-8 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-900 hover:text-white flex items-center justify-center transition shadow-2xs"
              title="Bagikan ke X"
            >
              <i data-lucide="twitter" class="h-4 w-4"></i>
            </a>

            <!-- Facebook -->
            <a 
              href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
              target="_blank" 
              rel="noopener noreferrer"
              class="h-8 w-8 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-700 hover:text-white flex items-center justify-center transition shadow-2xs"
              title="Bagikan ke Facebook"
            >
              <i data-lucide="facebook" class="h-4 w-4"></i>
            </a>

            <!-- Copy Link -->
            <button 
              type="button" 
              onclick="copyArticleLink()" 
              id="copyBtn"
              class="h-8 px-2.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 flex items-center gap-1 text-xs font-semibold transition shadow-2xs"
              title="Salin Tautan"
            >
              <i data-lucide="link" class="h-3.5 w-3.5"></i>
              <span id="copyText">Salin Link</span>
            </button>
          </div>

          <a 
            href="{{ route('berita.index') }}" 
            class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-700 hover:underline"
          >
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            <span>Kembali ke Berita & Kegiatan</span>
          </a>
        </div>
      </div>

      <!-- Author Card -->
      <div class="rounded-2xl bg-gradient-to-r from-blue-50 to-slate-50 p-6 border border-blue-100 flex items-center gap-4">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#082b62] p-2 text-white shadow-xs">
          <img src="{{ asset('assets/images/logo-bps.svg') }}" alt="Logo BPS" class="h-full w-full object-contain">
        </div>
        <div>
          <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#082b62]">
            Tim Publikasi & Humas BPS Kabupaten Jember
          </h4>
          <p class="text-xs text-slate-600 mt-1 leading-relaxed">
            Menyajikan informasi data statistik terkini, kegiatan sensus, dan layanan informasi terpadu untuk masyarakat, civitas akademika, serta pemangku kebijakan daerah.
          </p>
        </div>
      </div>

    </article>

    <!-- Sidebar Column (4 Columns) -->
    <aside class="lg:col-span-4 space-y-6">

      <!-- Berita Terkait -->
      <div class="rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
          <div class="flex items-center gap-2">
            <i data-lucide="newspaper" class="h-4 w-4 text-blue-600"></i>
            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
              Berita Terkait
            </h4>
          </div>
          <a href="{{ route('berita.index') }}" class="text-[11px] font-bold text-blue-700 hover:underline">
            Lihat Semua
          </a>
        </div>

        <div class="space-y-4">
          @forelse($relatedBerita as $rel)
            <a href="{{ route('berita.show', $rel) }}" class="group flex items-start gap-3 hover:bg-slate-50 p-2 rounded-xl transition">
              <div class="relative h-16 w-16 shrink-0 overflow-hidden rounded-lg bg-slate-100 border border-slate-200/80">
                <img 
                  src="{{ $rel->foto_url }}" 
                  alt="{{ $rel->nama_kegiatan }}"
                  loading="lazy"
                  onerror="this.onerror=null;this.src='{{ asset('assets/images/bg-berita.webp') }}';"
                  class="h-full w-full object-cover transition duration-300 group-hover:scale-110"
                >
              </div>
              <div class="flex flex-col justify-between min-w-0">
                <div class="flex items-center gap-1.5 flex-wrap">
                  @if($rel->category)
                    <span class="text-[10px] font-bold text-blue-700">{{ $rel->category->name }}</span>
                    <span class="text-slate-300">&bull;</span>
                  @endif
                  <span class="text-[10px] font-semibold text-slate-500">{{ $rel->tanggal_formatted }}</span>
                </div>
                <h5 class="text-xs font-bold text-slate-800 group-hover:text-blue-700 transition line-clamp-2 leading-snug mt-1">
                  {{ $rel->nama_kegiatan }}
                </h5>
              </div>
            </a>
          @empty
            <p class="text-xs text-slate-400">Belum ada berita terkait lainnya.</p>
          @endforelse
        </div>
      </div>

      <!-- Layanan Perpustakaan Digital -->
      <div class="rounded-2xl bg-[#082b62] p-6 text-white shadow-md relative overflow-hidden">
        <div class="relative z-10">
          <div class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-2.5 py-0.5 text-[10px] font-bold text-yellow-300 mb-3 border border-white/10">
            <i data-lucide="book-open" class="h-3 w-3"></i>
            <span>PERPUSTAKAAN DIGITAL</span>
          </div>
          <h4 class="font-extrabold text-base leading-snug">Jelajahi Publikasi & Buku Statistik</h4>
          <p class="text-blue-100 text-xs mt-2 leading-relaxed">
            Dapatkan akses penuh ke seluruh buku statistik, kecamatan dalam angka, PDRB, dan indikator terkini Kabupaten Jember.
          </p>
          <a 
            href="{{ route('katalog.index') }}" 
            class="mt-4 inline-flex items-center justify-center gap-1.5 w-full rounded-xl bg-yellow-400 py-2.5 text-xs font-extrabold text-slate-900 hover:bg-yellow-300 transition shadow-sm"
          >
            <span>Buka Katalog Sekarang</span>
            <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
          </a>
        </div>
      </div>

    </aside>

  </div>
</div>

@push('scripts')
<script>
  function copyArticleLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
      const copyText = document.getElementById('copyText');
      copyText.innerText = 'Tersalin!';
      setTimeout(() => {
        copyText.innerText = 'Salin Link';
      }, 2000);
    }).catch(err => {
      console.error('Gagal menyalin:', err);
    });
  }
</script>
@endpush
@endsection
