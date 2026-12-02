@extends('organik.layouts.app')

@section('title', 'Pratinjau Berita - ' . $berita->nama_kegiatan)
@section('header_title', 'Pratinjau Berita')
@section('header_subtitle', 'Tinjau tampilan konten berita, metadata, dan status publikasi.')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('organik.berita.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 hover:underline">
      <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
      <span>Kembali ke Daftar Berita</span>
    </a>

    <div class="flex flex-wrap items-center gap-2">
      @can('toggleStatus', $berita)
        <form action="{{ route('organik.berita.toggle_status', $berita) }}" method="POST" class="inline">
          @csrf
          @method('PATCH')
          @if($berita->isPublished())
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2 text-xs font-bold text-amber-800 hover:bg-amber-100 transition">
              <i data-lucide="eye-off" class="h-3.5 w-3.5"></i>
              <span>Batalkan Publikasi (Draft)</span>
            </button>
          @else
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-bold text-white hover:bg-emerald-700 transition shadow-xs">
              <i data-lucide="send" class="h-3.5 w-3.5"></i>
              <span>Publish Berita</span>
            </button>
          @endif
        </form>
      @endcan

      @can('update', $berita)
        <a 
          href="{{ route('organik.berita.edit', $berita) }}" 
          class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 transition shadow-xs"
        >
          <i data-lucide="edit-3" class="h-3.5 w-3.5 text-amber-600"></i>
          <span>Edit Berita</span>
        </a>
      @endcan

      @if($berita->isPublished())
        <a 
          href="{{ route('berita.show', $berita) }}" 
          target="_blank"
          class="inline-flex items-center gap-1.5 rounded-xl bg-[#082b62] px-4 py-2 text-xs font-bold text-white shadow-xs hover:bg-blue-900 transition"
        >
          <i data-lucide="external-link" class="h-3.5 w-3.5 text-yellow-400"></i>
          <span>Buka di Halaman Publik</span>
        </a>
      @endif
    </div>
  </div>

  @if(! $berita->isPublished())
    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900 flex items-center gap-3">
      <i data-lucide="eye-off" class="h-4 w-4 text-amber-600 shrink-0"></i>
      <span>Berita ini berstatus <strong>Draft</strong> dan tidak dapat diakses oleh pengunjung publik sampai diubah ke <strong>Published</strong>.</span>
    </div>
  @endif

  <article class="rounded-3xl bg-white border border-slate-200/90 shadow-xs overflow-hidden">
    <div class="relative aspect-video max-h-[420px] w-full bg-slate-100 overflow-hidden">
      <img 
        src="{{ $berita->foto_url }}" 
        alt="{{ $berita->nama_kegiatan }}"
        onerror="this.onerror=null;this.src='{{ asset('assets/images/bg-berita.webp') }}';"
        class="h-full w-full object-cover"
      >
    </div>

    <div class="p-6 sm:p-8 space-y-5">
      <div class="flex flex-wrap items-center gap-2 text-xs">
        @if($berita->category)
          <span class="rounded-lg border px-2.5 py-1 font-bold {{ $berita->category->badge_classes }}">
            {{ $berita->category->name }}
          </span>
        @endif

        @if($berita->isPublished())
          <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 font-bold text-emerald-700 border border-emerald-200">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
            Published
          </span>
        @else
          <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 font-bold text-amber-800 border border-amber-200">
            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
            Draft
          </span>
        @endif

        <span class="inline-flex items-center gap-1 text-slate-500 font-semibold">
          <i data-lucide="calendar" class="h-3.5 w-3.5 text-blue-600"></i>
          {{ $berita->hari_tanggal }}
        </span>

        <span class="text-slate-400">&bull;</span>
        <span class="text-slate-500">{{ $berita->estimasi_baca }}</span>
      </div>

      <div>
        <h1 class="text-2xl sm:text-3xl font-black text-[#082b62] leading-tight">
          {{ $berita->nama_kegiatan }}
        </h1>
        <p class="mt-1.5 text-[11px] font-mono text-slate-400">
          Slug URL: /berita/{{ $berita->slug }}
          @if($berita->author)
            &bull; Penulis: {{ $berita->author->name }}
          @endif
        </p>
      </div>

      @if(!empty($berita->excerpt))
        <div class="rounded-xl bg-blue-50/60 border border-blue-100 p-4 text-xs sm:text-sm text-slate-700 font-medium leading-relaxed">
          {{ $berita->excerpt }}
        </div>
      @endif

      <div class="pt-4 border-t border-slate-100 article-content">
        {!! $berita->safe_content !!}
      </div>
    </div>
  </article>
</div>
@endsection
