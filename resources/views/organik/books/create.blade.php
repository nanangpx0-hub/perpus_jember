@extends('organik.layouts.app')

@section('title', 'Tambah Buku Baru')
@section('header_title', 'Tambah Publikasi Baru')
@section('header_subtitle', 'Simpan buku baru sebagai Draft atau publikasikan langsung ke katalog.')

@section('content')
<div class="max-w-4xl mx-auto">
  <div class="mb-4">
    <a href="{{ route('organik.books.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 hover:underline">
      <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
      <span>Kembali ke Daftar Buku</span>
    </a>
  </div>

  <div class="rounded-2xl bg-white p-6 sm:p-8 border border-slate-200/90 shadow-xs">
    <div class="border-b border-slate-100 pb-4 mb-6">
      <h2 class="text-base font-extrabold text-[#082b62]">Formulir Publikasi Buku Digital</h2>
      <p class="text-xs text-slate-400 mt-0.5">Isi seluruh informasi publikasi secara akurat.</p>
    </div>

    <form action="{{ route('organik.books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf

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
          <i data-lucide="save" class="h-4 w-4 text-yellow-400"></i>
          <span>Simpan Buku</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
