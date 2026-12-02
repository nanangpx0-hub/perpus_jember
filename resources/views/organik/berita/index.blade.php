@extends('organik.layouts.app')

@section('title', 'Manajemen Berita')
@section('header_title', 'Manajemen Berita & Kegiatan')
@section('header_subtitle', 'Kelola, tulis, dan publikasikan berita statistik serta liputan kegiatan BPS Kabupaten Jember.')

@section('content')
<div class="space-y-6">

  <!-- Header Banner & Action Bar -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs">
    <div>
      <div class="flex flex-wrap items-center gap-2">
        <h2 class="text-lg font-black text-[#082b62]">Daftar Berita &amp; Agenda Kegiatan</h2>
        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-blue-700">
          {{ number_format($totalBerita) }} Berita
        </span>
      </div>
      <p class="text-xs text-slate-500 mt-0.5">
        {{ $publishedCount }} Published &bull; {{ $draftCount }} Draft &bull; {{ $myBeritaCount }} Dibuat oleh Anda
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
      <a 
        href="{{ route('berita.index') }}" 
        target="_blank"
        class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition"
      >
        <i data-lucide="external-link" class="h-4 w-4 text-blue-600"></i>
        <span>Lihat di Web</span>
      </a>

      <a 
        href="{{ route('organik.berita.create') }}" 
        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#082b62] px-4 py-2.5 text-xs font-bold text-white shadow-xs hover:bg-[#0e3c82] transition transform hover:-translate-y-0.5"
      >
        <i data-lucide="plus" class="h-4 w-4 text-yellow-400"></i>
        <span>Tambah Berita Baru</span>
      </a>
    </div>
  </div>

  <!-- Search & Filter Card -->
  <div class="rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs">
    <form action="{{ route('organik.berita.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
      <div class="lg:col-span-4 relative flex items-center">
        <i data-lucide="search" class="absolute left-3.5 h-4 w-4 text-slate-400"></i>
        <input 
          type="search" 
          name="search" 
          value="{{ $search }}"
          placeholder="Cari judul berita, slug, ringkasan..." 
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
      </div>

      <div class="lg:col-span-2">
        <select 
          name="category_id" 
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
          <option value="all">Semua Kategori</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ (string) $selectedCategory === (string) $cat->id ? 'selected' : '' }}>
              {{ $cat->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="lg:col-span-2">
        <select 
          name="status" 
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
          <option value="all">Semua Status</option>
          <option value="published" {{ $selectedStatus === 'published' ? 'selected' : '' }}>Published</option>
          <option value="draft" {{ $selectedStatus === 'draft' ? 'selected' : '' }}>Draft</option>
        </select>
      </div>

      <div class="lg:col-span-2">
        <select 
          name="scope" 
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
          <option value="all" {{ $selectedScope === 'all' ? 'selected' : '' }}>Semua Penulis</option>
          <option value="mine" {{ $selectedScope === 'mine' ? 'selected' : '' }}>Buatan Saya</option>
        </select>
      </div>

      <div class="lg:col-span-2 flex items-center gap-2">
        <select 
          name="year" 
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
          <option value="all">Tahun</option>
          @foreach($years as $yr)
            <option value="{{ $yr }}" {{ (string) $selectedYear === (string) $yr ? 'selected' : '' }}>{{ $yr }}</option>
          @endforeach
        </select>

        <button 
          type="submit" 
          class="rounded-xl bg-[#082b62] p-2.5 text-white hover:bg-blue-900 transition shrink-0" 
          title="Terapkan Filter"
        >
          <i data-lucide="filter" class="h-4 w-4"></i>
        </button>

        @if(!empty($search) || ($selectedCategory && $selectedCategory !== 'all') || ($selectedStatus && $selectedStatus !== 'all') || ($selectedYear && $selectedYear !== 'all') || $selectedScope === 'mine')
          <a 
            href="{{ route('organik.berita.index') }}" 
            class="rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-slate-600 hover:bg-slate-100 transition shrink-0"
            title="Reset Filter"
          >
            <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
          </a>
        @endif
      </div>
    </form>
  </div>

  <!-- Table Card -->
  <div class="rounded-2xl bg-white border border-slate-200/90 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-slate-100 bg-slate-50/75 text-[11px] font-black uppercase tracking-wider text-slate-500">
            <th class="py-3.5 px-4 w-12 text-center">No</th>
            <th class="py-3.5 px-4 w-28">Thumbnail</th>
            <th class="py-3.5 px-4">Judul Berita &amp; Ringkasan</th>
            <th class="py-3.5 px-4 w-36">Kategori</th>
            <th class="py-3.5 px-4 w-32">Pembuat</th>
            <th class="py-3.5 px-4 w-28 text-center">Status</th>
            <th class="py-3.5 px-4 w-32 text-center">Publikasi</th>
            <th class="py-3.5 px-4 w-36 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          @forelse($beritas as $index => $item)
            <tr class="hover:bg-slate-50/70 transition">
              <td class="py-3.5 px-4 text-center font-bold text-slate-400">
                {{ $beritas->firstItem() + $index }}
              </td>

              <td class="py-3.5 px-4">
                <div class="relative h-14 w-20 overflow-hidden rounded-lg bg-slate-100 border border-slate-200/80 shadow-2xs">
                  <img 
                    src="{{ $item->foto_url }}" 
                    alt="{{ $item->nama_kegiatan }}"
                    class="h-full w-full object-cover"
                    loading="lazy"
                    onerror="this.onerror=null;this.src='{{ asset('assets/images/bg-berita.webp') }}';"
                  >
                </div>
              </td>

              <td class="py-3.5 px-4 min-w-[230px]">
                <a 
                  href="{{ route('organik.berita.show', $item) }}" 
                  class="font-bold text-[#082b62] hover:text-[#1565c0] transition line-clamp-1 text-sm"
                >
                  {{ $item->nama_kegiatan }}
                </a>
                <p class="text-[10px] text-slate-400 font-mono truncate mt-0.5">
                  {{ $item->tanggal_formatted }} &bull; /berita/{{ $item->slug }}
                </p>
                <p class="text-slate-500 text-[11px] line-clamp-2 mt-1 leading-relaxed">
                  {{ $item->ringkasan }}
                </p>
              </td>

              <td class="py-3.5 px-4 whitespace-nowrap">
                @if($item->category)
                  <span class="inline-flex items-center rounded-lg border px-2.5 py-1 text-[11px] font-bold {{ $item->category->badge_classes }}">
                    {{ $item->category->name }}
                  </span>
                @else
                  <span class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-semibold text-slate-500">
                    Umum
                  </span>
                @endif
              </td>

              <td class="py-3.5 px-4 whitespace-nowrap">
                @if((int) $item->user_id === (int) Auth::id())
                  <span class="inline-flex items-center gap-1 rounded-full bg-yellow-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-900 border border-amber-200">
                    Anda
                  </span>
                @else
                  <span class="text-slate-600 text-[11px] font-semibold">
                    {{ $item->author?->name ?? 'Administrator' }}
                  </span>
                @endif
              </td>

              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                @if($item->isPublished())
                  <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Published
                  </span>
                @else
                  <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-800 border border-amber-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                    Draft
                  </span>
                @endif
              </td>

              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                @can('toggleStatus', $item)
                  <form action="{{ route('organik.berita.toggle_status', $item) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    @if($item->isPublished())
                      <button 
                        type="submit" 
                        class="inline-flex items-center gap-1 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-800 hover:bg-amber-100 transition"
                        title="Batalkan Publikasi (Jadikan Draft)"
                      >
                        <i data-lucide="eye-off" class="h-3 w-3"></i>
                        <span>Unpublish</span>
                      </button>
                    @else
                      <button 
                        type="submit" 
                        class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-bold text-white hover:bg-emerald-700 transition shadow-2xs"
                        title="Publikasikan Berita"
                      >
                        <i data-lucide="send" class="h-3 w-3"></i>
                        <span>Publish</span>
                      </button>
                    @endif
                  </form>
                @else
                  <span class="text-[11px] text-slate-400">Hanya Lihat</span>
                @endcan
              </td>

              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <div class="flex items-center justify-center gap-1">
                  <a 
                    href="{{ route('organik.berita.show', $item) }}" 
                    class="rounded-lg p-1.5 text-slate-500 hover:bg-blue-50 hover:text-blue-700 transition" 
                    title="Pratinjau Berita"
                  >
                    <i data-lucide="eye" class="h-4 w-4"></i>
                  </a>

                  @if($item->isPublished())
                    <a 
                      href="{{ route('berita.show', $item) }}" 
                      target="_blank"
                      class="rounded-lg p-1.5 text-slate-500 hover:bg-emerald-50 hover:text-emerald-700 transition" 
                      title="Buka Halaman Publik"
                    >
                      <i data-lucide="external-link" class="h-4 w-4"></i>
                    </a>
                  @endif

                  @can('update', $item)
                    <a 
                      href="{{ route('organik.berita.edit', $item) }}" 
                      class="rounded-lg p-1.5 text-slate-500 hover:bg-amber-50 hover:text-amber-700 transition" 
                      title="Edit Berita"
                    >
                      <i data-lucide="edit-3" class="h-4 w-4"></i>
                    </a>
                  @endcan

                  @can('delete', $item)
                    <button 
                      type="button" 
                      data-url="{{ route('organik.berita.destroy', $item) }}"
                      data-title="{{ $item->nama_kegiatan }}"
                      onclick="openDeleteBeritaModal(this.dataset.url, this.dataset.title)"
                      class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-50 hover:text-rose-600 transition" 
                      title="Hapus Berita"
                    >
                      <i data-lucide="trash-2" class="h-4 w-4"></i>
                    </button>
                  @endcan
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="py-12 text-center">
                <div class="flex flex-col items-center justify-center text-slate-400">
                  <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 mb-3">
                    <i data-lucide="newspaper" class="h-7 w-7"></i>
                  </div>
                  <h4 class="text-sm font-bold text-slate-700">Tidak ada berita ditemukan</h4>
                  <p class="text-xs text-slate-400 mt-1 max-w-sm">Tambahkan berita baru atau ubah filter pencarian Anda.</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($beritas->hasPages())
      <div class="border-t border-slate-100 p-4 bg-slate-50/50">
        {{ $beritas->links() }}
      </div>
    @endif
  </div>

</div>

<!-- Delete Confirmation Modal -->
<div id="deleteBeritaModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" role="dialog" aria-modal="true">
  <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl transition transform">
    <div class="flex items-center gap-3 text-rose-600 mb-4">
      <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50">
        <i data-lucide="alert-triangle" class="h-5 w-5"></i>
      </span>
      <h3 class="text-base font-extrabold text-slate-900">Konfirmasi Hapus Berita</h3>
    </div>

    <p class="text-xs text-slate-600 leading-relaxed">
      Apakah Anda yakin ingin menghapus berita berikut? Gambar thumbnail terkait yang tidak digunakan berita lain juga akan dihapus secara permanen.
    </p>

    <div class="my-4 rounded-xl bg-slate-50 border border-slate-200 p-3">
      <p id="deleteBeritaTitle" class="text-xs font-bold text-slate-800 line-clamp-2"></p>
    </div>

    <form id="deleteBeritaForm" method="POST" action="">
      @csrf
      @method('DELETE')
      <div class="flex items-center justify-end gap-2.5">
        <button 
          type="button" 
          onclick="closeDeleteBeritaModal()" 
          class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition"
        >
          Batal
        </button>
        <button 
          type="submit" 
          class="inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white shadow-xs hover:bg-rose-700 transition"
        >
          <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
          <span>Ya, Hapus Berita</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openDeleteBeritaModal(deleteUrl, title) {
    const modal = document.getElementById('deleteBeritaModal');
    const form = document.getElementById('deleteBeritaForm');
    const titleEl = document.getElementById('deleteBeritaTitle');

    form.action = deleteUrl;
    titleEl.textContent = title;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (typeof lucide !== 'undefined') lucide.createIcons();
  }

  function closeDeleteBeritaModal() {
    const modal = document.getElementById('deleteBeritaModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  const deleteBeritaModal = document.getElementById('deleteBeritaModal');
  if (deleteBeritaModal) {
    deleteBeritaModal.addEventListener('click', (e) => {
      if (e.target === deleteBeritaModal) closeDeleteBeritaModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !deleteBeritaModal.classList.contains('hidden')) {
        closeDeleteBeritaModal();
      }
    });
  }
</script>
@endpush
