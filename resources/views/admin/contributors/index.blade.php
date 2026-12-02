@extends('admin.layouts.app')

@section('title', 'Management Contributor')
@section('header_title', 'Management Contributor')
@section('header_subtitle', 'Kelola informasi kontributor pengembangan website')

@section('content')
<div class="space-y-6">

  <!-- Header Banner & Action Bar -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs">
    <div>
      <div class="flex items-center gap-2">
        <h2 class="text-lg font-black text-[#082b62]">Daftar Contributor</h2>
        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-blue-700">
          {{ number_format($totalContributor) }} Orang
        </span>
      </div>
      <p class="text-xs text-slate-500 mt-0.5">
        Contributor pengembangan website.
      </p>
    </div>

    <button
      type="button"
      onclick="openAddContributorModal()"
      class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#082b62] px-4 py-2.5 text-xs font-bold text-white shadow-xs hover:bg-[#0e3c82] transition transform hover:-translate-y-0.5">
      <i data-lucide="plus" class="h-4 w-4 text-yellow-400"></i>
      <span>Tambah Contributor Baru</span>
    </button>
  </div>

  <!-- Search Input -->
  <div class="rounded-2xl bg-white p-4 border border-slate-200/90 shadow-xs">
    <form action="{{ route('admin.contributor.index') }}" method="GET" class="flex items-center gap-2">
      <div class="relative flex-1">
        <i data-lucide="search" class="absolute left-3.5 top-3 h-4 w-4 text-slate-400"></i>
        <input
          type="search"
          name="search"
          value="{{ $search }}"
          placeholder="Cari nama atau email contributor..."
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none">
      </div>

      <button
        type="submit"
        class="rounded-xl bg-[#082b62] px-4 py-2.5 text-xs font-bold text-white hover:bg-blue-900 transition">
        Cari
      </button>

      @if(!empty($search))
      <a
        href="{{ route('admin.contributor.index') }}"
        class="rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-slate-600 hover:bg-slate-100 transition"
        title="Reset">
        <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
      </a>
      @endif
    </form>
  </div>

  <!-- Contributor Table -->
  <div class="overflow-hidden rounded-2xl bg-white border border-slate-200/90 shadow-xs">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs text-slate-600">
        <thead class="bg-slate-50 text-[11px] font-extrabold uppercase tracking-wider text-slate-700 border-b border-slate-200">
          <tr>
            <th class="py-3.5 px-4 w-12 text-center">No</th>
            <th class="py-3.5 px-4">Foto</th>
            <th class="py-3.5 px-4">Nama</th>
            <th class="py-3.5 px-4">Contact Person</th>
            <th class="py-3.5 px-4 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 font-medium">
          @forelse($contributor as $index => $c)
          <tr class="hover:bg-blue-50/20 transition">
            <!-- Number -->
            <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">
              {{ $index + 1 }}
            </td>

            <td class="py-3.5 px-4">
              <div class="flex items-start gap-3">
                <img
                  src="{{ asset('storage/' . $c->foto_url) }}"
                  alt="{{ $c->name }}"
                  onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($c->name) }}&background=082b62&color=fff';"
                  class="h-14 w-14 shrink-0 rounded-xl object-cover shadow-xs border border-slate-200">
              </div>
            </td>

            <!-- Name -->
            <td class="py-3.5 px-4">
              <div class="flex items-center gap-3">
                <div>
                  <span class="font-extrabold text-slate-900 text-sm block">
                    {{ $c->name }}
                  </span>
                </div>
              </div>
            </td>

            <td class="py-3.5 px-4 max-w-xs">
              <p class="text-slate-600 truncate">
                {{ $c->contact_person ?: '-' }}
              </p>
            </td>

            <!-- Actions -->
            <td class="py-3.5 px-4 text-center whitespace-nowrap">
              <div class="inline-flex items-center gap-1">
                <!-- Edit Contributor Button -->
                <button
                  type="button"
                  data-update-url="{{ route('admin.contributor.update', $c) }}"
                  data-name="{{ $c->name }}"
                  data-contact="{{ $c->contact_person }}"
                  data-foto="{{ asset('storage/' . $c->foto_url) }}"
                  onclick="openEditContributorModal(this)"
                  class="rounded-lg p-1.5 text-slate-500 hover:bg-amber-50 hover:text-amber-700 transition"
                  title="Edit Contributor">
                  <i data-lucide="edit-3" class="h-4 w-4"></i>
                </button>

                <!-- Delete Contributor Button -->
                <button
                  type="button"
                  data-delete-url="{{ route('admin.contributor.destroy', $c) }}"
                  data-name="{{ $c->name }}"
                  onclick="openDeleteContributorModal(this)"
                  class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-50 hover:text-rose-700 transition"
                  title="Hapus Contributor">
                  <i data-lucide="trash-2" class="h-4 w-4"></i>
                </button>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="py-12 text-center text-slate-400">
              <div class="flex flex-col items-center justify-center">
                <i data-lucide="users" class="h-10 w-10 text-slate-300 mb-2"></i>
                <p class="font-bold text-slate-600">Tidak ada contributor yang ditemukan</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Modal: Tambah Contributor -->
<div id="addContributorModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl transition transform">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
      <h3 class="text-base font-extrabold text-[#082b62]">Tambah Contributor Baru</h3>
      <button type="button" onclick="closeAddContributorModal()" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100">
        <i data-lucide="x" class="h-5 w-5"></i>
      </button>
    </div>

    <form action="{{ route('admin.contributor.store') }}" method="POST" class="space-y-4" enctype="multipart/form-data">
      @csrf

      <div class="space-y-4">

        <!-- Foto Contributor -->
        <div>
          <label for="con_foto" class="block text-xs font-bold text-slate-700 mb-1.5">
            Foto Contributor <span class="text-rose-500">*</span>
          </label>

          <input
            type="file"
            name="foto_url"
            id="con_foto"
            accept=".jpg,.jpeg,.webp"
            required
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100">

          <p class="mt-1.5 text-[11px] text-slate-500">
            Format foto: JPEG, JPG, atau WebP. Maksimal 20 MB.
          </p>
        </div>

        <!-- Nama Lengkap -->
        <div>
          <label for="con_name" class="block text-xs font-bold text-slate-700 mb-1.5">
            Nama Lengkap <span class="text-rose-500">*</span>
          </label>

          <input
            type="text"
            name="name"
            id="con_name"
            required
            placeholder="Masukkan nama lengkap"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none">
        </div>

        <!-- Contact Person -->
        <div>
          <label for="con_contact" class="block text-xs font-bold text-slate-700 mb-1.5">
            Contact Person <span class="text-rose-500">*</span>
          </label>

          <input
            type="email"
            name="contact_person"
            id="con_contact"
            required
            placeholder="Masukkan email contact person"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none">
        </div>

      </div>

      <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
        <button
          type="button"
          onclick="closeAddContributorModal()"
          class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
          Batal
        </button>
        <button
          type="submit"
          class="inline-flex items-center gap-1.5 rounded-xl bg-[#082b62] px-5 py-2 text-xs font-bold text-white shadow-xs hover:bg-blue-900">
          <i data-lucide="plus" class="h-3.5 w-3.5 text-yellow-400"></i>
          <span>Simpan Contributor</span>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Edit Contributor -->
<div id="editContributorModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl transition transform">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
      <h3 class="text-base font-extrabold text-[#082b62]">Edit Contributor</h3>
      <button type="button" onclick="closeEditContributorModal()" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100">
        <i data-lucide="x" class="h-5 w-5"></i>
      </button>
    </div>

    <form id="editContributorForm" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
      @csrf
      @method('PUT')

      <!-- Foto Contributor -->
      <div>
        <label for="edit_con_foto" class="block text-xs font-bold text-slate-700 mb-1.5">
          Foto Contributor (Opsional)
        </label>

        <div class="flex items-center gap-3 mb-2">
          <img
            id="edit_con_foto_preview"
            src=""
            alt="Preview Foto Contributor"
            class="h-14 w-14 shrink-0 rounded-xl object-cover border border-slate-200 bg-slate-100">
          <p class="text-[11px] text-slate-500">
            Kosongkan jika tidak ingin mengganti foto saat ini.
          </p>
        </div>

        <input
          type="file"
          name="foto_url"
          id="edit_con_foto"
          accept=".jpg,.jpeg,.webp"
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100">

        <p class="mt-1.5 text-[11px] text-slate-500">
          Format foto: JPEG, JPG, atau WebP. Maksimal 20 MB.
        </p>
      </div>

      <!-- Nama Lengkap -->
      <div>
        <label for="edit_con_name" class="block text-xs font-bold text-slate-700 mb-1.5">
          Nama Lengkap <span class="text-rose-500">*</span>
        </label>
        <input
          type="text"
          name="name"
          id="edit_con_name"
          required
          placeholder="Masukkan nama lengkap"
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none">
      </div>

      <!-- Contact Person -->
      <div>
        <label for="edit_con_contact" class="block text-xs font-bold text-slate-700 mb-1.5">
          Contact Person <span class="text-rose-500">*</span>
        </label>
        <input
          type="email"
          name="contact_person"
          id="edit_con_contact"
          required
          placeholder="Masukkan email contact person"
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none">
      </div>

      <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
        <button
          type="button"
          onclick="closeEditContributorModal()"
          class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
          Batal
        </button>
        <button
          type="submit"
          class="inline-flex items-center gap-1.5 rounded-xl bg-[#082b62] px-5 py-2 text-xs font-bold text-white shadow-xs hover:bg-blue-900">
          <i data-lucide="check" class="h-3.5 w-3.5"></i>
          <span>Simpan Perubahan</span>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Hapus Contributor -->
<div id="deleteContributorModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl transition transform">
    <div class="flex items-center gap-3 text-rose-600 mb-4">
      <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50">
        <i data-lucide="alert-triangle" class="h-5 w-5"></i>
      </span>
      <h3 class="text-base font-extrabold text-slate-900">Konfirmasi Hapus Contributor</h3>
    </div>

    <p id="deleteContributorMessage" class="text-xs text-slate-600 leading-relaxed"></p>

    <div class="my-4 rounded-xl bg-slate-50 border border-slate-200 p-3">
      <p id="deleteContributorName" class="text-xs font-bold text-slate-800"></p>
    </div>

    <form id="deleteContributorForm" method="POST" action="">
      @csrf
      @method('DELETE')
      <div class="flex items-center justify-end gap-2.5">
        <button
          type="button"
          onclick="closeDeleteContributorModal()"
          class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
          Batal
        </button>
        <button
          id="confirmDeleteContributorBtn"
          type="submit"
          class="inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white shadow-xs hover:bg-rose-700 transition">
          <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
          <span>Ya, Hapus Contributor</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openAddContributorModal() {
    const modal = document.getElementById('addContributorModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (typeof lucide !== 'undefined') lucide.createIcons();
  }

  function closeAddContributorModal() {
    const modal = document.getElementById('addContributorModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  function openEditContributorModal(button) {
    const modal = document.getElementById('editContributorModal');
    const form = document.getElementById('editContributorForm');

    form.action = button.dataset.updateUrl;
    document.getElementById('edit_con_name').value = button.dataset.name || '';
    document.getElementById('edit_con_contact').value = button.dataset.contact || '';
    document.getElementById('edit_con_foto_preview').src = button.dataset.foto || '';
    document.getElementById('edit_con_foto').value = '';

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    if (typeof lucide !== 'undefined') lucide.createIcons();
  }

  function closeEditContributorModal() {
    const modal = document.getElementById('editContributorModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  function openDeleteContributorModal(button) {
    const modal = document.getElementById('deleteContributorModal');
    const form = document.getElementById('deleteContributorForm');
    const nameEl = document.getElementById('deleteContributorName');
    const msgEl = document.getElementById('deleteContributorMessage');

    form.action = button.dataset.deleteUrl;
    nameEl.textContent = button.dataset.name || '';
    msgEl.textContent = 'Apakah Anda yakin ingin menghapus contributor ini?';

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (typeof lucide !== 'undefined') lucide.createIcons();
  }

  function closeDeleteContributorModal() {
    const modal = document.getElementById('deleteContributorModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  const editFotoInput = document.getElementById('edit_con_foto');
  if (editFotoInput) {
    editFotoInput.addEventListener('change', (e) => {
      const file = e.target.files?.[0];
      if (!file) return;
      const preview = document.getElementById('edit_con_foto_preview');
      preview.src = URL.createObjectURL(file);
    });
  }
</script>
@endpush
