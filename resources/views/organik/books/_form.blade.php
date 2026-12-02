@php
  $isEdit = isset($book) && $book->exists;
  $currentStatus = old('status', $isEdit ? $book->status : 'draft');
@endphp

<!-- Judul Buku -->
<div>
  <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">
    Judul Publikasi / Buku <span class="text-rose-500">*</span>
  </label>
  <input 
    type="text" 
    name="name" 
    id="name" 
    value="{{ old('name', $isEdit ? $book->name : '') }}" 
    required 
    placeholder="Contoh: Kabupaten Jember Dalam Angka 2026"
    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none"
  >
  @error('name')
    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
  @enderror
</div>

<!-- 2 Columns: Penulis & Penerbit -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
  <div>
    <label for="author" class="block text-xs font-bold text-slate-700 mb-1.5">
      Penulis / Tim Penyusun
    </label>
    <input 
      type="text" 
      name="author" 
      id="author" 
      value="{{ old('author', $isEdit ? $book->author : 'BPS Kabupaten Jember') }}" 
      placeholder="BPS Kabupaten Jember"
      class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
    >
    @error('author')
      <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="publisher" class="block text-xs font-bold text-slate-700 mb-1.5">
      Penerbit
    </label>
    <input 
      type="text" 
      name="publisher" 
      id="publisher" 
      value="{{ old('publisher', $isEdit ? $book->publisher : 'Badan Pusat Statistik Kabupaten Jember') }}" 
      placeholder="Badan Pusat Statistik Kabupaten Jember"
      class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
    >
    @error('publisher')
      <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
    @enderror
  </div>
</div>

<!-- 3 Columns: Kategori, Tahun Terbit, ISBN -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
  <div>
    <label for="category_id" class="block text-xs font-bold text-slate-700 mb-1.5">
      Kategori Publikasi <span class="text-rose-500">*</span>
    </label>
    <select 
      name="category_id" 
      id="category_id" 
      required 
      class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
    >
      <option value="">-- Pilih Kategori --</option>
      @foreach($categories as $cat)
        <option value="{{ $cat->id }}" {{ old('category_id', $isEdit ? $book->category_id : '') == $cat->id ? 'selected' : '' }}>
          {{ $cat->name }}
        </option>
      @endforeach
    </select>
    @error('category_id')
      <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="published_year" class="block text-xs font-bold text-slate-700 mb-1.5">
      Tahun Terbit <span class="text-rose-500">*</span>
    </label>
    <input 
      type="number" 
      name="published_year" 
      id="published_year" 
      value="{{ old('published_year', $isEdit ? $book->published_year : date('Y')) }}" 
      min="1900" 
      max="{{ date('Y') + 1 }}" 
      required 
      class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
    >
    @error('published_year')
      <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="isbn" class="block text-xs font-bold text-slate-700 mb-1.5">
      Nomor ISBN / No Publikasi
    </label>
    <input 
      type="text" 
      name="isbn" 
      id="isbn" 
      value="{{ old('isbn', $isEdit ? $book->isbn : '') }}" 
      placeholder="978-602-5412-xx-x"
      class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
    >
    @error('isbn')
      <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
    @enderror
  </div>
</div>

<!-- Deskripsi / Sinopsis -->
<div>
  <label for="describe" class="block text-xs font-bold text-slate-700 mb-1.5">
    Deskripsi &amp; Sinopsis Buku <span class="text-rose-500">*</span>
  </label>
  <textarea 
    name="describe" 
    id="describe" 
    rows="4" 
    required 
    placeholder="Jelaskan ringkasan isi buku, cakupan data statistik, metodologi, dan tujuan penerbitan publikasi..."
    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none"
  >{{ old('describe', $isEdit ? $book->describe : '') }}</textarea>
  @error('describe')
    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
  @enderror
</div>

<!-- Status Publikasi -->
<div>
  <label class="block text-xs font-bold text-slate-700 mb-2">
    Status Publikasi <span class="text-rose-500">*</span>
  </label>
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
    <label class="flex items-center gap-3 cursor-pointer select-none rounded-xl border border-slate-200 bg-slate-50/40 p-3.5 hover:border-amber-300 transition has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50/50">
      <input 
        type="radio" 
        name="status" 
        value="draft" 
        {{ $currentStatus === 'draft' ? 'checked' : '' }}
        class="text-amber-600 focus:ring-amber-500"
      >
      <div>
        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-900">
          <span class="h-2 w-2 rounded-full bg-amber-500"></span>
          Draft (Simpan Sementara)
        </span>
        <p class="text-[11px] text-slate-500 mt-0.5">Belum tampil di katalog publik hingga dipublikasikan.</p>
      </div>
    </label>

    <label class="flex items-center gap-3 cursor-pointer select-none rounded-xl border border-slate-200 bg-slate-50/40 p-3.5 hover:border-emerald-300 transition has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50/50">
      <input 
        type="radio" 
        name="status" 
        value="published" 
        {{ $currentStatus === 'published' ? 'checked' : '' }}
        class="text-emerald-600 focus:ring-emerald-500"
      >
      <div>
        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800">
          <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
          Published (Tampil Publik)
        </span>
        <p class="text-[11px] text-slate-500 mt-0.5">Langsung ditampilkan di katalog publik untuk pembaca.</p>
      </div>
    </label>
  </div>
  @error('status')
    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
  @enderror
</div>

<!-- Upload Sampul & Upload File PDF -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2 border-t border-slate-100">
  <div>
    <label for="cover" class="block text-xs font-bold text-slate-700 mb-1.5">
      {{ $isEdit ? 'Ganti Gambar Sampul (Opsional)' : 'Unggah Gambar Sampul (Cover)' }}
    </label>
    <div class="flex items-start gap-4">
      <div class="h-24 w-16 rounded-lg border border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden shrink-0">
        <img id="coverPreview" src="{{ $isEdit ? $book->cover_url : asset('assets/images/cover-buku1.jpg') }}" alt="Preview" class="h-full w-full object-cover">
      </div>
      <div class="flex-1">
        <input 
          type="file" 
          name="cover" 
          id="cover" 
          accept="image/jpeg,image/png,image/webp"
          onchange="previewCoverImage(this)"
          class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-[#082b62] hover:file:bg-blue-100 cursor-pointer"
        >
        <p class="text-[11px] text-slate-400 mt-1">
          {{ $isEdit ? 'Kosongkan jika tidak ingin mengubah sampul.' : 'Format: JPG, PNG, atau WEBP. Maks 4MB.' }}
        </p>
      </div>
    </div>
    @error('cover')
      <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="file_book" class="block text-xs font-bold text-slate-700 mb-1.5">
      {{ $isEdit ? 'Ganti Berkas PDF / E-Book (Opsional)' : 'Unggah Berkas PDF / Dokumen E-Book' }}
    </label>
    <div class="rounded-xl border {{ $isEdit ? 'border-slate-200' : 'border-dashed border-slate-300 text-center' }} p-4 bg-slate-50/50">
      @if($isEdit)
        <div class="flex items-center justify-between text-xs text-slate-700 mb-2">
          <span class="flex items-center gap-1 font-semibold">
            <i data-lucide="file-check" class="h-4 w-4 text-emerald-600"></i>
            Berkas PDF Saat Ini
          </span>
          <a href="{{ $book->pdf_url }}" target="_blank" class="text-blue-700 font-bold hover:underline">
            Buka / Unduh
          </a>
        </div>
      @else
        <i data-lucide="file-text" class="mx-auto h-8 w-8 text-blue-600 mb-1"></i>
      @endif
      <input 
        type="file" 
        name="file_book" 
        id="file_book" 
        accept=".pdf,application/pdf"
        class="block w-full text-xs text-slate-500 file:mr-auto file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#082b62] file:text-white hover:file:bg-blue-900 cursor-pointer"
      >
      <p class="text-[11px] text-slate-400 mt-1">Format dokumen: PDF (Maksimal 50MB).</p>
    </div>
    @error('file_book')
      <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
    @enderror
  </div>
</div>

@push('scripts')
<script>
  function previewCoverImage(input) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('coverPreview').src = e.target.result;
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
@endpush
