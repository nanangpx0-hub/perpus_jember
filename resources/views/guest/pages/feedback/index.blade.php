@extends('guest.layouts.app')

@section('title', 'Feedback Website - Perpustakaan Digital BPS Kabupaten Jember')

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
      <span class="text-white font-medium">Feedback Website</span>
    </nav>

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div class="max-w-2xl xl:max-w-3xl 2xl:max-w-4xl">
        <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1 text-xs font-semibold text-blue-200 backdrop-blur-xs mb-3 border border-white/15">
          <i data-lucide="message-square-heart" class="h-3.5 w-3.5 text-yellow-400"></i>
          <span>SUARA PENGUNJUNG &amp; PENINGKATAN LAYANAN</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white leading-tight">
          Kirim Feedback Website
        </h1>
        <p class="mt-2.5 text-sm md:text-base text-blue-100 leading-relaxed">
          Bagikan pengalaman, saran, kritik membangun, atau laporan kendala Anda selama menggunakan Perpustakaan Digital BPS Kabupaten Jember.
        </p>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <div class="rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-4 py-3 text-center">
          <span class="text-[11px] text-blue-200 block">Total Masukan</span>
          <span class="text-xl font-black text-white">{{ number_format($totalFeedback) }}</span>
        </div>
        <div class="rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-4 py-3 text-center">
          <span class="text-[11px] text-blue-200 block">Rating Rata-rata</span>
          <span class="text-xl font-black text-yellow-300">{{ number_format($averageRating, 1) }} / 5</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="site-width py-8 md:py-12">
  @if(session('success'))
    <div class="mb-6 flex items-center justify-between gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-900 shadow-xs">
      <div class="flex items-center gap-3">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-xs">
          <i data-lucide="check-circle-2" class="h-5 w-5"></i>
        </span>
        <div>
          <p class="text-xs sm:text-sm font-bold">Feedback Terkirim</p>
          <p class="text-xs text-emerald-800">{{ session('success') }}</p>
        </div>
      </div>
      <button type="button" onclick="this.parentElement.remove()" class="rounded-lg p-1 text-emerald-700 hover:bg-emerald-100 transition" aria-label="Tutup pesan">
        <i data-lucide="x" class="h-4 w-4"></i>
      </button>
    </div>
  @endif

  @if($errors->any())
    <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 p-4 text-rose-900 shadow-xs">
      <div class="flex items-center gap-2 mb-2 font-bold text-xs sm:text-sm">
        <i data-lucide="alert-circle" class="h-4 w-4 text-rose-600"></i>
        <span>Periksa kembali isian form feedback Anda:</span>
      </div>
      <ul class="list-disc list-inside text-xs space-y-1 text-rose-700">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="grid gap-8 lg:grid-cols-12 items-start">
    <!-- Feedback Form Card -->
    <div class="lg:col-span-7 rounded-3xl bg-white p-6 sm:p-8 border border-slate-200/90 shadow-xs">
      <div class="mb-6 pb-4 border-b border-slate-100">
        <h2 class="text-lg font-extrabold text-[#082b62]">Formulir Masukan Pengunjung</h2>
        <p class="text-xs text-slate-500 mt-1">Tidak perlu login. Seluruh masukan akan ditinjau oleh tim pengelola.</p>
      </div>

      <form action="{{ route('feedback.store') }}" method="POST" class="space-y-5">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
          <!-- Name -->
          <div>
            <label for="fb_name" class="block text-xs font-bold text-slate-700 mb-1.5">
              Nama Lengkap <span class="text-rose-500">*</span>
            </label>
            <input
              type="text"
              name="name"
              id="fb_name"
              value="{{ old('name') }}"
              required
              maxlength="120"
              placeholder="Contoh: Siti Rahmawati"
              class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none"
            >
          </div>

          <!-- Email -->
          <div>
            <label for="fb_email" class="block text-xs font-bold text-slate-700 mb-1.5">
              Email <span class="text-slate-400 font-normal">(Opsional)</span>
            </label>
            <input
              type="email"
              name="email"
              id="fb_email"
              value="{{ old('email') }}"
              maxlength="150"
              placeholder="nama@email.com"
              class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none"
            >
          </div>
        </div>

        <!-- Category -->
        <div>
          <label for="fb_category" class="block text-xs font-bold text-slate-700 mb-1.5">
            Kategori Masukan <span class="text-rose-500">*</span>
          </label>
          <select
            name="category"
            id="fb_category"
            required
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
          >
            @foreach($categories as $key => $label)
              <option value="{{ $key }}" {{ old('category', 'umum') === $key ? 'selected' : '' }}>
                {{ $label }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Star Rating -->
        <div>
          <span class="block text-xs font-bold text-slate-700 mb-2">
            Penilaian Kepuasan Website <span class="text-rose-500">*</span>
          </span>
          @php $selectedRating = (int) old('rating', 5); @endphp
          <div class="flex flex-wrap items-center gap-2" id="ratingGroup">
            @for($star = 1; $star <= 5; $star++)
              <label class="cursor-pointer">
                <input
                  type="radio"
                  name="rating"
                  value="{{ $star }}"
                  class="sr-only rating-radio"
                  {{ $selectedRating === $star ? 'checked' : '' }}
                  required
                >
                <span
                  data-star-value="{{ $star }}"
                  class="rating-pill inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-2 text-xs font-bold transition {{ $selectedRating === $star ? 'border-amber-400 bg-amber-50 text-amber-800 shadow-2xs' : 'border-slate-200 bg-slate-50/60 text-slate-600 hover:border-amber-300' }}"
                >
                  <i data-lucide="star" class="h-3.5 w-3.5 {{ $star <= $selectedRating ? 'fill-amber-400 text-amber-500' : 'text-slate-400' }}"></i>
                  <span>{{ $star }}</span>
                </span>
              </label>
            @endfor
          </div>
          <p class="mt-1.5 text-[11px] text-slate-400">1 = Sangat Kurang, 5 = Sangat Baik</p>
        </div>

        <!-- Message -->
        <div>
          <label for="fb_message" class="block text-xs font-bold text-slate-700 mb-1.5">
            Pesan / Saran / Masukan <span class="text-rose-500">*</span>
          </label>
          <textarea
            name="message"
            id="fb_message"
            rows="5"
            required
            minlength="5"
            maxlength="2000"
            placeholder="Tuliskan saran, masukan, atau kendala yang Anda temui saat mengakses website..."
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-3.5 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none leading-relaxed"
          >{{ old('message') }}</textarea>
        </div>

        <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
          <a
            href="{{ route('home') }}"
            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition"
          >
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            <span>Kembali ke Beranda</span>
          </a>

          <button
            type="submit"
            class="inline-flex items-center gap-2 rounded-xl bg-[#082b62] px-6 py-2.5 text-xs font-extrabold text-white shadow-md hover:bg-[#124b96] transition active:scale-[0.98]"
          >
            <i data-lucide="send" class="h-3.5 w-3.5 text-yellow-400"></i>
            <span>Kirim Feedback</span>
          </button>
        </div>
      </form>
    </div>

    <!-- Guidance / Info Sidebar -->
    <aside class="lg:col-span-5 space-y-5">
      <div class="rounded-3xl bg-white p-6 border border-slate-200/90 shadow-xs">
        <div class="flex items-center gap-3 mb-4">
          <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-blue-50 text-[#1565c0] border border-blue-100">
            <i data-lucide="sparkles" class="h-5 w-5"></i>
          </span>
          <div>
            <h3 class="text-sm font-extrabold text-[#082b62]">Mengapa Feedback Anda Penting?</h3>
            <p class="text-[11px] text-slate-500">Membantu peningkatan layanan digital BPS Jember</p>
          </div>
        </div>

        <ul class="space-y-3 text-xs text-slate-600">
          <li class="flex items-start gap-2.5">
            <i data-lucide="check-circle" class="h-4 w-4 text-emerald-600 shrink-0 mt-0.5"></i>
            <span>Memperbaiki kenyamanan tampilan, kecepatan akses, dan kemudahan navigasi katalog buku.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i data-lucide="check-circle" class="h-4 w-4 text-emerald-600 shrink-0 mt-0.5"></i>
            <span>Menjadi bahan evaluasi penambahan publikasi statistik yang paling dibutuhkan masyarakat.</span>
          </li>
          <li class="flex items-start gap-2.5">
            <i data-lucide="check-circle" class="h-4 w-4 text-emerald-600 shrink-0 mt-0.5"></i>
            <span>Membantu tim mendeteksi tautan rusak, dokumen PDF bermasalah, atau kendala perangkat mobile.</span>
          </li>
        </ul>
      </div>

      <div class="rounded-3xl p-6 text-white shadow-md" style="background: linear-gradient(125deg, rgb(8, 43, 98), rgb(21, 101, 192));">
        <h3 class="text-sm font-extrabold text-yellow-300">Butuh Konsultasi Data Statistik?</h3>
        <p class="mt-2 text-xs text-blue-100 leading-relaxed">
          Selain melalui halaman feedback ini, Anda juga dapat mengakses seluruh publikasi resmi pada katalog atau mengunjungi Pelayanan Statistik Terpadu (PST) BPS Kabupaten Jember.
        </p>
        <div class="mt-4 flex flex-wrap gap-2.5">
          <a
            href="{{ route('katalog.index') }}"
            class="inline-flex items-center gap-1.5 rounded-xl bg-yellow-400 px-4 py-2 text-xs font-extrabold text-slate-900 hover:bg-yellow-300 transition"
          >
            <i data-lucide="book-open" class="h-3.5 w-3.5"></i>
            <span>Jelajahi Katalog</span>
          </a>
        </div>
      </div>
    </aside>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const radios = document.querySelectorAll('.rating-radio');
    const pills = document.querySelectorAll('.rating-pill');

    function updateRatingUI(selectedValue) {
      pills.forEach((pill) => {
        const val = parseInt(pill.dataset.starValue, 10);
        const isSelected = val === selectedValue;
        const icon = pill.querySelector('svg, i');

        if (isSelected) {
          pill.classList.add('border-amber-400', 'bg-amber-50', 'text-amber-800', 'shadow-2xs');
          pill.classList.remove('border-slate-200', 'bg-slate-50/60', 'text-slate-600');
        } else {
          pill.classList.remove('border-amber-400', 'bg-amber-50', 'text-amber-800', 'shadow-2xs');
          pill.classList.add('border-slate-200', 'bg-slate-50/60', 'text-slate-600');
        }

        if (icon) {
          if (val <= selectedValue) {
            icon.classList.add('fill-amber-400', 'text-amber-500');
            icon.classList.remove('text-slate-400');
          } else {
            icon.classList.remove('fill-amber-400', 'text-amber-500');
            icon.classList.add('text-slate-400');
          }
        }
      });
    }

    radios.forEach((radio) => {
      radio.addEventListener('change', () => {
        updateRatingUI(parseInt(radio.value, 10));
      });
    });
  });
</script>
@endpush
