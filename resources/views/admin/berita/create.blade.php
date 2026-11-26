@extends('admin.layouts.app')

@section('title', 'Tambah Berita')
@section('header_title', 'Tambah Berita Baru')
@section('header_subtitle', 'Buat berita, rilis statistik, atau liputan agenda kegiatan BPS Kabupaten Jember.')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
  <div>
    <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 hover:underline">
      <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
      <span>Kembali ke Daftar Berita</span>
    </a>
  </div>

  <div class="rounded-2xl bg-white p-6 sm:p-8 border border-slate-200/90 shadow-xs">
    <div class="border-b border-slate-100 pb-4 mb-6">
      <h2 class="text-base font-extrabold text-[#082b62]">Formulir Tambah Berita</h2>
      <p class="text-xs text-slate-400 mt-0.5">Lengkapi seluruh kolom di bawah ini untuk menyimpan sebagai Draft atau langsung Published.</p>
    </div>

    <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf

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
          <span>Simpan Berita</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
