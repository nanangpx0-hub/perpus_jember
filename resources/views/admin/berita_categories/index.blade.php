@extends('admin.layouts.app')

@section('title', 'Kategori Berita')
@section('header_title', 'Manajemen Kategori Berita')
@section('header_subtitle', 'Kelola kategori untuk mengelompokkan berita, rilis statistik, dan kegiatan BPS Kabupaten Jember.')

@section('content')
<div class="space-y-6">

  <!-- Header Banner & Action Bar -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs">
    <div>
      <div class="flex items-center gap-2">
        <h2 class="text-lg font-black text-[#082b62]">Daftar Kategori Berita</h2>
        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-blue-700">
          {{ number_format($totalCategories) }} Kategori
        </span>
      </div>
      <p class="text-xs text-slate-500 mt-0.5">
        Kategori yang masih memiliki berita terhubung tidak dapat dihapus sebelum berita dipindahkan.
      </p>
    </div>

    <div class="flex items-center gap-2.5">
      <a 
        href="{{ route('admin.berita.index') }}" 
        class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-100 transition"
      >
        <i data-lucide="newspaper" class="h-4 w-4 text-blue-600"></i>
        <span>Daftar Berita</span>
      </a>

      <button 
        type="button" 
        onclick="openAddBeritaCategoryModal()"
        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#082b62] px-4 py-2.5 text-xs font-bold text-white shadow-xs hover:bg-[#0e3c82] transition transform hover:-translate-y-0.5"
      >
        <i data-lucide="plus" class="h-4 w-4 text-yellow-400"></i>
        <span>Tambah Kategori Berita</span>
      </button>
    </div>
  </div>

  <!-- Search Input -->
  <div class="rounded-2xl bg-white p-4 border border-slate-200/90 shadow-xs">
    <form action="{{ route('admin.berita-categories.index') }}" method="GET" class="flex items-center gap-2">
      <div class="relative flex-1">
        <i data-lucide="search" class="absolute left-3.5 top-3 h-4 w-4 text-slate-400"></i>
        <input 
          type="search" 
          name="search" 
          value="{{ $search }}"
          placeholder="Cari nama, slug, atau deskripsi kategori berita..." 
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
      </div>

      <button 
        type="submit" 
        class="rounded-xl bg-[#082b62] px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-900 transition"
      >
        Cari
      </button>

      @if(!empty($search))
        <a 
          href="{{ route('admin.berita-categories.index') }}" 
          class="rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-slate-600 hover:bg-slate-100 transition"
          title="Reset"
        >
          <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
        </a>
      @endif
    </form>
  </div>

  <!-- Categories Table -->
  <div class="overflow-hidden rounded-2xl bg-white border border-slate-200/90 shadow-xs">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs text-slate-600">
        <thead class="bg-slate-50 text-[11px] font-extrabold uppercase tracking-wider text-slate-700 border-b border-slate-200">
          <tr>
            <th class="py-3.5 px-4 w-12 text-center">No</th>
            <th class="py-3.5 px-4">Nama & Label Kategori</th>
            <th class="py-3.5 px-4">Slug URL</th>
            <th class="py-3.5 px-4">Deskripsi</th>
            <th class="py-3.5 px-4 text-center">Jumlah Berita</th>
            <th class="py-3.5 px-4 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 font-medium">
          @forelse($categories as $index => $cat)
            <tr class="hover:bg-blue-50/20 transition">
              <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">
                {{ $categories->firstItem() + $index }}
              </td>

              <td class="py-3.5 px-4">
                <div class="flex items-center gap-2.5">
                  <span class="inline-flex items-center rounded-lg border px-2.5 py-1 text-xs font-bold {{ $cat->badge_classes }}">
                    {{ $cat->name }}
                  </span>
                </div>
              </td>

              <td class="py-3.5 px-4">
                <code class="rounded bg-slate-100 px-2 py-1 text-[11px] text-slate-700 font-mono">
                  {{ $cat->slug }}
                </code>
              </td>

              <td class="py-3.5 px-4 max-w-xs">
                <p class="text-slate-600 truncate">
                  {{ $cat->description ?: '-' }}
                </p>
              </td>

              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <a 
                  href="{{ route('admin.berita.index', ['category_id' => $cat->id]) }}" 
                  class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700 hover:bg-blue-100 transition border border-blue-100"
                  title="Lihat berita dalam kategori ini"
                >
                  <i data-lucide="newspaper" class="h-3.5 w-3.5"></i>
                  <span>{{ $cat->beritas_count }} Berita</span>
                </a>
              </td>

              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <div class="inline-flex items-center gap-1">
                  <button 
                    type="button" 
                    data-id="{{ $cat->id }}"
                    data-name="{{ $cat->name }}"
                    data-slug="{{ $cat->slug }}"
                    data-description="{{ $cat->description ?? '' }}"
                    data-color="{{ $cat->badge_color ?? 'blue' }}"
                    onclick="openEditBeritaCategoryModal(this)"
                    class="rounded-lg p-1.5 text-slate-500 hover:bg-amber-50 hover:text-amber-700 transition"
                    title="Edit Kategori"
                  >
                    <i data-lucide="edit-3" class="h-4 w-4"></i>
                  </button>

                  <button 
                    type="button" 
                    data-url="{{ route('admin.berita-categories.destroy', $cat) }}"
                    data-name="{{ $cat->name }}"
                    data-count="{{ $cat->beritas_count }}"
                    onclick="openDeleteBeritaCategoryModal(this)"
                    class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-50 hover:text-rose-700 transition"
                    title="Hapus Kategori"
                  >
                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="py-12 text-center text-slate-400">
                <div class="flex flex-col items-center justify-center">
                  <i data-lucide="folder-kanban" class="h-10 w-10 text-slate-300 mb-2"></i>
                  <p class="font-bold text-slate-600">Tidak ada kategori berita ditemukan</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($categories->hasPages())
      <div class="border-t border-slate-100 p-4 bg-slate-50/50">
        {{ $categories->links() }}
      </div>
    @endif
  </div>

</div>

<!-- Modal: Tambah Kategori Berita -->
<div id="addBeritaCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" role="dialog" aria-modal="true">
  <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl transition transform">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
      <h3 class="text-base font-extrabold text-[#082b62]">Tambah Kategori Berita</h3>
      <button type="button" onclick="closeAddBeritaCategoryModal()" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100">
        <i data-lucide="x" class="h-5 w-5"></i>
      </button>
    </div>

    <form action="{{ route('admin.berita-categories.store') }}" method="POST" class="space-y-4">
      @csrf

      <div>
        <label for="add_bc_name" class="block text-xs font-bold text-slate-700 mb-1.5">
          Nama Kategori <span class="text-rose-500">*</span>
        </label>
        <input 
          type="text" 
          name="name" 
          id="add_bc_name" 
          required 
          placeholder="Contoh: Rilis Statistik"
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
      </div>

      <div>
        <label for="add_bc_slug" class="block text-xs font-bold text-slate-700 mb-1.5">
          Slug URL (Opsional / Otomatis)
        </label>
        <input 
          type="text" 
          name="slug" 
          id="add_bc_slug" 
          placeholder="rilis-statistik"
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-mono text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
      </div>

      <div>
        <label for="add_bc_color" class="block text-xs font-bold text-slate-700 mb-1.5">
          Warna Label Badge
        </label>
        <select 
          name="badge_color" 
          id="add_bc_color" 
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
          @foreach(\App\Models\BeritaCategory::BADGE_COLORS as $key => $label)
            <option value="{{ $key }}">{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="add_bc_desc" class="block text-xs font-bold text-slate-700 mb-1.5">
          Deskripsi Kategori (Opsional)
        </label>
        <textarea 
          name="description" 
          id="add_bc_desc" 
          rows="3" 
          placeholder="Jelaskan jenis berita dalam kategori ini..."
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        ></textarea>
      </div>

      <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
        <button 
          type="button" 
          onclick="closeAddBeritaCategoryModal()" 
          class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50"
        >
          Batal
        </button>
        <button 
          type="submit" 
          class="inline-flex items-center gap-1.5 rounded-xl bg-[#082b62] px-5 py-2 text-xs font-bold text-white shadow-xs hover:bg-blue-900"
        >
          <i data-lucide="plus" class="h-3.5 w-3.5 text-yellow-400"></i>
          <span>Simpan Kategori</span>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Edit Kategori Berita -->
<div id="editBeritaCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" role="dialog" aria-modal="true">
  <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl transition transform">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
      <h3 class="text-base font-extrabold text-[#082b62]">Edit Kategori Berita</h3>
      <button type="button" onclick="closeEditBeritaCategoryModal()" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100">
        <i data-lucide="x" class="h-5 w-5"></i>
      </button>
    </div>

    <form id="editBeritaCategoryForm" method="POST" action="" class="space-y-4">
      @csrf
      @method('PUT')

      <div>
        <label for="edit_bc_name" class="block text-xs font-bold text-slate-700 mb-1.5">
          Nama Kategori <span class="text-rose-500">*</span>
        </label>
        <input 
          type="text" 
          name="name" 
          id="edit_bc_name" 
          required 
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
      </div>

      <div>
        <label for="edit_bc_slug" class="block text-xs font-bold text-slate-700 mb-1.5">
          Slug URL
        </label>
        <input 
          type="text" 
          name="slug" 
          id="edit_bc_slug" 
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-mono text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
      </div>

      <div>
        <label for="edit_bc_color" class="block text-xs font-bold text-slate-700 mb-1.5">
          Warna Label Badge
        </label>
        <select 
          name="badge_color" 
          id="edit_bc_color" 
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
          @foreach(\App\Models\BeritaCategory::BADGE_COLORS as $key => $label)
            <option value="{{ $key }}">{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="edit_bc_desc" class="block text-xs font-bold text-slate-700 mb-1.5">
          Deskripsi Kategori
        </label>
        <textarea 
          name="description" 
          id="edit_bc_desc" 
          rows="3" 
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        ></textarea>
      </div>

      <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
        <button 
          type="button" 
          onclick="closeEditBeritaCategoryModal()" 
          class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50"
        >
          Batal
        </button>
        <button 
          type="submit" 
          class="inline-flex items-center gap-1.5 rounded-xl bg-[#082b62] px-5 py-2 text-xs font-bold text-white shadow-xs hover:bg-blue-900"
        >
          <i data-lucide="check" class="h-3.5 w-3.5"></i>
          <span>Simpan Perubahan</span>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Hapus Kategori Berita -->
<div id="deleteBeritaCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" role="dialog" aria-modal="true">
  <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl transition transform">
    <div class="flex items-center gap-3 text-rose-600 mb-4">
      <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50">
        <i data-lucide="alert-triangle" class="h-5 w-5"></i>
      </span>
      <h3 class="text-base font-extrabold text-slate-900">Konfirmasi Hapus Kategori</h3>
    </div>

    <p id="deleteBcMessage" class="text-xs text-slate-600 leading-relaxed"></p>

    <div class="my-4 rounded-xl bg-slate-50 border border-slate-200 p-3">
      <p id="deleteBcName" class="text-xs font-bold text-slate-800"></p>
    </div>

    <form id="deleteBeritaCategoryForm" method="POST" action="">
      @csrf
      @method('DELETE')
      <div class="flex items-center justify-end gap-2.5">
        <button 
          type="button" 
          onclick="closeDeleteBeritaCategoryModal()" 
          class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition"
        >
          Batal
        </button>
        <button 
          id="confirmDeleteBcBtn"
          type="submit" 
          class="inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white shadow-xs hover:bg-rose-700 transition"
        >
          <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
          <span>Ya, Hapus Kategori</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function toCategorySlug(text) {
    return text
      .toString()
      .toLowerCase()
      .replace(/[^a-z0-9\s-]/g, '')
      .trim()
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-');
  }

  function openAddBeritaCategoryModal() {
    const modal = document.getElementById('addBeritaCategoryModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (typeof lucide !== 'undefined') lucide.createIcons();
  }

  function closeAddBeritaCategoryModal() {
    const modal = document.getElementById('addBeritaCategoryModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  function openEditBeritaCategoryModal(btn) {
    const modal = document.getElementById('editBeritaCategoryModal');
    const form = document.getElementById('editBeritaCategoryForm');
    form.action = `{{ url('/admin/berita-categories') }}/${btn.dataset.id}`;

    document.getElementById('edit_bc_name').value = btn.dataset.name;
    document.getElementById('edit_bc_slug').value = btn.dataset.slug;
    document.getElementById('edit_bc_desc').value = btn.dataset.description || '';
    document.getElementById('edit_bc_color').value = btn.dataset.color || 'blue';

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (typeof lucide !== 'undefined') lucide.createIcons();
  }

  function closeEditBeritaCategoryModal() {
    const modal = document.getElementById('editBeritaCategoryModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  function openDeleteBeritaCategoryModal(btn) {
    const modal = document.getElementById('deleteBeritaCategoryModal');
    const form = document.getElementById('deleteBeritaCategoryForm');
    const nameEl = document.getElementById('deleteBcName');
    const msgEl = document.getElementById('deleteBcMessage');
    const submitBtn = document.getElementById('confirmDeleteBcBtn');

    const count = parseInt(btn.dataset.count || '0', 10);
    form.action = btn.dataset.url;
    nameEl.textContent = btn.dataset.name;

    if (count > 0) {
      msgEl.innerHTML = `<span class="text-rose-600 font-bold">Tidak Dapat Dihapus:</span> Kategori ini masih digunakan oleh <strong>${count} berita</strong>. Pindahkan atau ubah kategori berita tersebut terlebih dahulu.`;
      submitBtn.disabled = true;
      submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
    } else {
      msgEl.textContent = 'Apakah Anda yakin ingin menghapus kategori berita ini?';
      submitBtn.disabled = false;
      submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (typeof lucide !== 'undefined') lucide.createIcons();
  }

  function closeDeleteBeritaCategoryModal() {
    const modal = document.getElementById('deleteBeritaCategoryModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  document.addEventListener('DOMContentLoaded', () => {
    const addName = document.getElementById('add_bc_name');
    const addSlug = document.getElementById('add_bc_slug');
    let addSlugManual = false;

    if (addName && addSlug) {
      addName.addEventListener('input', () => {
        if (!addSlugManual) {
          addSlug.value = toCategorySlug(addName.value);
        }
      });
      addSlug.addEventListener('input', () => {
        addSlugManual = addSlug.value.trim() !== '';
      });
    }

    ['addBeritaCategoryModal', 'editBeritaCategoryModal', 'deleteBeritaCategoryModal'].forEach((id) => {
      const el = document.getElementById(id);
      if (el) {
        el.addEventListener('click', (e) => {
          if (e.target === el) {
            el.classList.add('hidden');
            el.classList.remove('flex');
          }
        });
      }
    });
  });
</script>
@endpush
