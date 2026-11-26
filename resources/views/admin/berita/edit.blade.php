@extends('admin.layouts.app')

@section('title', 'Edit Berita')
@section('header_title', 'Edit Berita')
@section('header_subtitle', 'Perbarui judul, slug, kategori, thumbnail, ringkasan, isi berita, atau status publikasi.')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
  <div class="flex flex-wrap items-center justify-between gap-2">
    <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 hover:underline">
      <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
      <span>Kembali ke Daftar Berita</span>
    </a>

    <div class="flex items-center gap-3">
      <a 
        href="{{ route('admin.berita.show', $berita) }}" 
        class="inline-flex items-center gap-1 text-xs font-semibold text-slate-600 hover:text-blue-700"
      >
        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
        <span>Pratinjau Admin</span>
      </a>

      @if($berita->isPublished())
        <a 
          href="{{ route('berita.show', $berita) }}" 
          target="_blank"
          class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:underline"
        >
          <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
          <span>Lihat di Web</span>
        </a>
      @endif
    </div>
  </div>

  <div class="rounded-2xl bg-white p-6 sm:p-8 border border-slate-200/90 shadow-xs">
    <div class="border-b border-slate-100 pb-4 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="text-base font-extrabold text-[#082b62]">Edit Berita: {{ $berita->nama_kegiatan }}</h2>
        <p class="text-xs text-slate-400 mt-0.5">
          Dibuat pada {{ $berita->created_at ? $berita->created_at->translatedFormat('d F Y H:i') : '-' }}
        </p>
      </div>
      <div class="flex items-center gap-2">
        @if($berita->isPublished())
          <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700 border border-emerald-200">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
            Published
          </span>
        @else
          <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-800 border border-amber-200">
            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
            Draft
          </span>
        @endif

        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg">
          <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
          <span>{{ $berita->tanggal_formatted }}</span>
        </span>
      </div>
    </div>

    <form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @method('PUT')

      @include('admin.berita._form')

      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
        <a 
          href="{{ route('admin.berita.index') }}" 
          class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 transition"
        >
          Batal
        </a>
        <button 
          type="submit" 
          class="inline-flex items-center gap-2 rounded-xl bg-[#082b62] px-5 py-2.5 text-xs font-bold text-white shadow-xs hover:bg-[#0e3c82] transition active:scale-[0.98]"
        >
          <i data-lucide="check" class="h-4 w-4 text-yellow-400"></i>
          <span>Simpan Perubahan</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
