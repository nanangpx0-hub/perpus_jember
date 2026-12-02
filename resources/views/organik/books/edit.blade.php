@extends('organik.layouts.app')

@section('title', 'Edit Buku - ' . $book->name)
@section('header_title', 'Edit Data Buku / Publikasi')
@section('header_subtitle', 'Perbarui rincian metadata, sampul, file e-book, atau status publikasi.')

@section('content')
<div class="max-w-4xl mx-auto">
  <div class="mb-4">
    <a href="{{ route('organik.books.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 hover:underline">
      <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
      <span>Kembali ke Daftar Buku</span>
    </a>
  </div>

  <div class="rounded-2xl bg-white p-6 sm:p-8 border border-slate-200/90 shadow-xs">
    <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
      <div>
        <h2 class="text-base font-extrabold text-[#082b62]">Perbarui Buku: {{ $book->name }}</h2>
        <p class="text-xs text-slate-400 mt-0.5">ID Buku: #{{ $book->id }} &bull; Dibuat: {{ $book->created_at->format('d M Y') }}</p>
      </div>

      <a 
        href="{{ route('organik.books.show', $book) }}" 
        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition"
      >
        <i data-lucide="eye" class="h-3.5 w-3.5 text-slate-500"></i>
        <span>Lihat Detail</span>
      </a>
    </div>

    <form action="{{ route('organik.books.update', $book) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @method('PUT')

      @include('organik.books._form')

      <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
        <a 
          href="{{ route('organik.books.index') }}" 
          class="rounded-xl border border-slate-200 px-5 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition"
        >
          Batal
        </a>
        <button 
          type="submit" 
          class="inline-flex items-center gap-2 rounded-xl bg-[#082b62] px-6 py-2.5 text-xs font-extrabold text-white shadow-md hover:bg-blue-900 transition"
        >
          <i data-lucide="check" class="h-4 w-4 text-yellow-400"></i>
          <span>Simpan Perubahan</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
