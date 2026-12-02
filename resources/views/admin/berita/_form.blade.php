@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
  .ql-toolbar.ql-snow {
    border-color: #e2e8f0;
    border-top-left-radius: 0.75rem;
    border-top-right-radius: 0.75rem;
    background-color: #f8fafc;
    font-family: 'Plus Jakarta Sans', sans-serif;
  }
  .ql-container.ql-snow {
    border-color: #e2e8f0;
    border-bottom-left-radius: 0.75rem;
    border-bottom-right-radius: 0.75rem;
    background-color: #ffffff;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.875rem;
    min-height: 280px;
  }
  .ql-editor {
    min-height: 280px;
    line-height: 1.7;
    color: #1e293b;
  }
</style>
@endpush

@php
  $isEdit = isset($berita) && $berita->exists;
  $defaultStatus = auth()->user()?->isOrganik() ? 'draft' : 'published';
  $currentStatus = old('status', $isEdit ? $berita->status : $defaultStatus);
  $currentCategory = old('berita_category_id', $isEdit ? $berita->berita_category_id : '');
  $currentSlug = old('slug', $isEdit ? $berita->slug : '');
  $currentTitle = old('nama_kegiatan', $isEdit ? $berita->nama_kegiatan : '');
  $currentDate = old('tanggal_kegiatan', $isEdit && $berita->tanggal_kegiatan ? $berita->tanggal_kegiatan->format('Y-m-d') : date('Y-m-d'));
  $currentExcerpt = old('excerpt', $isEdit ? $berita->excerpt : '');
  $currentContent = old('narasi', $isEdit ? $berita->safe_content : '');
@endphp

<!-- Judul Berita -->
<div>
  <label for="nama_kegiatan" class="block text-xs font-bold text-slate-700 mb-1.5">
    Judul Berita <span class="text-rose-500">*</span>
  </label>
  <input 
    type="text" 
    name="nama_kegiatan" 
    id="nama_kegiatan" 
    value="{{ $currentTitle }}" 
    required 
    placeholder="Contoh: Rilis Berita Resmi Statistik (BRS) Inflasi Kabupaten Jember"
    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none"
  >
  @error('nama_kegiatan')
    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
  @enderror
</div>

<!-- Slug URL Otomatis -->
<div>
  <div class="flex items-center justify-between mb-1.5">
    <label for="slug" class="block text-xs font-bold text-slate-700">
      Slug URL
    </label>
    <button 
      type="button" 
      id="resetSlugBtn"
      class="text-[11px] font-bold text-blue-700 hover:underline inline-flex items-center gap-1"
    >
      <i data-lucide="refresh-cw" class="h-3 w-3"></i>
      <span>Buat Otomatis dari Judul</span>
    </button>
  </div>
  <div class="flex items-center rounded-xl border border-slate-200 bg-slate-50/50 focus-within:border-blue-600 focus-within:bg-white overflow-hidden">
    <span class="px-3 py-2.5 bg-slate-100 border-r border-slate-200 text-[11px] font-mono text-slate-500 shrink-0">
      /berita/
    </span>
    <input 
      type="text" 
      name="slug" 
      id="slug" 
      value="{{ $currentSlug }}" 
      placeholder="otomatis-dari-judul-berita"
      class="w-full bg-transparent py-2.5 px-3 text-xs font-mono text-slate-800 placeholder:text-slate-400 focus:outline-none"
    >
  </div>
  <p class="mt-1 text-[10px] text-slate-400">
    URL publik: <span id="slugPreview" class="font-mono text-slate-600">{{ url('/berita') }}/{{ $currentSlug ?: 'judul-berita' }}</span>
  </p>
  @error('slug')
    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
  @enderror
</div>

<!-- Kategori, Tanggal Publikasi, Status -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
  <!-- Kategori Berita -->
  <div>
    <div class="flex items-center justify-between mb-1.5">
      <label for="berita_category_id" class="block text-xs font-bold text-slate-700">
        Kategori Berita
      </label>
      @if(auth()->user()?->isAdmin())
        <a href="{{ route('admin.berita-categories.index') }}" class="text-[11px] font-bold text-blue-700 hover:underline">
          Kelola Kategori &rarr;
        </a>
      @endif
    </div>
    <select 
      name="berita_category_id" 
      id="berita_category_id" 
      class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
    >
      <option value="">-- Pilih Kategori Berita --</option>
      @foreach($categories as $cat)
        <option value="{{ $cat->id }}" {{ (string) $currentCategory === (string) $cat->id ? 'selected' : '' }}>
          {{ $cat->name }}
        </option>
      @endforeach
    </select>
    @error('berita_category_id')
      <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
    @enderror
  </div>

  <!-- Tanggal Publikasi -->
  <div>
    <label for="tanggal_kegiatan" class="block text-xs font-bold text-slate-700 mb-1.5">
      Tanggal Publikasi <span class="text-rose-500">*</span>
    </label>
    <input 
      type="date" 
      name="tanggal_kegiatan" 
      id="tanggal_kegiatan" 
      value="{{ $currentDate }}" 
      required 
      class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
    >
    @error('tanggal_kegiatan')
      <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
    @enderror
  </div>
</div>

<!-- Status Publikasi -->
<div>
  <label class="block text-xs font-bold text-slate-700 mb-2">
    Status Publikasi <span class="text-rose-500">*</span>
  </label>
  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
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
          Published
        </span>
        <p class="text-[11px] text-slate-500 mt-0.5">Tampil di halaman publik dan dapat dibaca pengunjung.</p>
      </div>
    </label>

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
          Draft
        </span>
        <p class="text-[11px] text-slate-500 mt-0.5">Disimpan sementara, tersembunyi dari pengunjung publik.</p>
      </div>
    </label>
  </div>
  @error('status')
    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
  @enderror
</div>

<!-- Thumbnail / Gambar Utama -->
<div>
  <label for="foto_kegiatan" class="block text-xs font-bold text-slate-700 mb-1.5">
    {{ $isEdit ? 'Ganti Thumbnail / Gambar Utama (Opsional)' : 'Thumbnail / Gambar Utama Berita' }}
  </label>
  <input 
    type="file" 
    name="foto_kegiatan" 
    id="foto_kegiatan" 
    accept="image/jpeg,image/png,image/webp"
    onchange="previewImage(event)"
    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2 px-3 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:py-1.5 file:px-3 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100"
  >
  <p class="mt-1 text-[10px] text-slate-400">
    Format didukung: JPG, JPEG, PNG, WEBP. Maksimal 4MB. Disarankan rasio 16:9.
  </p>
  @error('foto_kegiatan')
    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
  @enderror

  <div class="mt-3 flex flex-wrap items-start gap-4">
    @if($isEdit)
      <div>
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Thumbnail Saat Ini:</p>
        <div class="h-28 w-44 overflow-hidden rounded-xl border border-slate-200 shadow-2xs bg-slate-100">
          <img src="{{ $berita->foto_url }}" alt="Thumbnail Saat Ini" class="h-full w-full object-cover" onerror="this.onerror=null;this.src='{{ asset('assets/images/bg-berita.webp') }}';">
        </div>
        @if($berita->foto_kegiatan && !str_starts_with($berita->foto_kegiatan, 'assets/'))
          <label class="mt-2 inline-flex items-center gap-1.5 text-[11px] font-semibold text-rose-600 cursor-pointer">
            <input type="checkbox" name="remove_foto" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
            <span>Hapus thumbnail & gunakan gambar default</span>
          </label>
        @endif
      </div>
    @endif

    <div id="imagePreviewContainer" class="hidden">
      <p class="text-[10px] font-bold text-blue-600 uppercase tracking-wider mb-1">{{ $isEdit ? 'Thumbnail Baru:' : 'Pratinjau Thumbnail:' }}</p>
      <div class="h-28 w-44 overflow-hidden rounded-xl border-2 border-blue-500 shadow-2xs">
        <img id="imagePreview" src="" alt="Pratinjau Thumbnail" class="h-full w-full object-cover">
      </div>
    </div>
  </div>
</div>

<!-- Ringkasan Berita (Excerpt) -->
<div>
  <div class="flex items-center justify-between mb-1.5">
    <label for="excerpt" class="block text-xs font-bold text-slate-700">
      Ringkasan Berita (Excerpt)
    </label>
    <span id="excerptCounter" class="text-[10px] font-semibold text-slate-400">
      {{ mb_strlen((string) $currentExcerpt) }} / 500
    </span>
  </div>
  <textarea 
    name="excerpt" 
    id="excerpt" 
    rows="3" 
    maxlength="500"
    placeholder="Ringkasan singkat berita yang ditampilkan pada kartu daftar berita (opsional; otomatis diambil dari isi berita jika dikosongkan)..."
    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 p-3 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none leading-relaxed"
  >{{ $currentExcerpt }}</textarea>
  @error('excerpt')
    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
  @enderror
</div>

<!-- Isi Berita (Rich Text Editor) -->
<div>
  <label for="narasi" class="block text-xs font-bold text-slate-700 mb-1.5">
    Isi Berita Lengkap <span class="text-rose-500">*</span>
  </label>

  <div id="quillEditorWrapper">
    <div id="quill-editor"></div>
  </div>

  <textarea 
    name="narasi" 
    id="narasi" 
    rows="10" 
    class="hidden w-full rounded-xl border border-slate-200 bg-slate-50/50 p-3.5 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none leading-relaxed"
  >{{ $currentContent }}</textarea>

  <p class="mt-1 text-[10px] text-slate-400">
    Gunakan editor untuk memformat paragraf, subjudul, daftar poin, kutipan, atau tautan referensi.
  </p>
  @error('narasi')
    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
  @enderror
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
  function toSlug(text) {
    return text
      .toString()
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/[^a-z0-9\s-]/g, '')
      .trim()
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-');
  }

  function previewImage(event) {
    const input = event.target;
    const container = document.getElementById('imagePreviewContainer');
    const preview = document.getElementById('imagePreview');

    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
        container.classList.remove('hidden');
      };
      reader.readAsDataURL(input.files[0]);
    } else {
      container.classList.add('hidden');
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    // 1. Slug auto-generator
    const titleInput = document.getElementById('nama_kegiatan');
    const slugInput = document.getElementById('slug');
    const slugPreview = document.getElementById('slugPreview');
    const resetSlugBtn = document.getElementById('resetSlugBtn');
    const baseBeritaUrl = @json(url('/berita'));

    let manualSlugEdited = {{ $isEdit ? 'true' : ($currentSlug !== '' ? 'true' : 'false') }};

    const updateSlugPreview = (val) => {
      if (slugPreview) {
        slugPreview.textContent = baseBeritaUrl + '/' + (val || 'judul-berita');
      }
    };

    if (titleInput && slugInput) {
      titleInput.addEventListener('input', () => {
        if (!manualSlugEdited) {
          const generated = toSlug(titleInput.value);
          slugInput.value = generated;
          updateSlugPreview(generated);
        }
      });

      slugInput.addEventListener('input', () => {
        manualSlugEdited = slugInput.value.trim() !== '';
        const cleaned = toSlug(slugInput.value);
        updateSlugPreview(cleaned);
      });

      slugInput.addEventListener('blur', () => {
        if (slugInput.value.trim() !== '') {
          slugInput.value = toSlug(slugInput.value);
          updateSlugPreview(slugInput.value);
        }
      });
    }

    if (resetSlugBtn && titleInput && slugInput) {
      resetSlugBtn.addEventListener('click', () => {
        manualSlugEdited = false;
        const generated = toSlug(titleInput.value);
        slugInput.value = generated;
        updateSlugPreview(generated);
      });
    }

    // 2. Excerpt character counter
    const excerptInput = document.getElementById('excerpt');
    const excerptCounter = document.getElementById('excerptCounter');
    if (excerptInput && excerptCounter) {
      excerptInput.addEventListener('input', () => {
        excerptCounter.textContent = excerptInput.value.length + ' / 500';
      });
    }

    // 3. Quill Rich Text Editor
    const hiddenTextarea = document.getElementById('narasi');
    const editorEl = document.getElementById('quill-editor');
    const wrapperEl = document.getElementById('quillEditorWrapper');

    if (typeof Quill !== 'undefined' && editorEl && hiddenTextarea) {
      const quill = new Quill('#quill-editor', {
        theme: 'snow',
        placeholder: 'Tuliskan isi berita lengkap, latar belakang kegiatan, poin penting, dan informasi statistik...',
        modules: {
          toolbar: [
            [{ header: [2, 3, 4, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['blockquote', 'link'],
            ['clean']
          ]
        }
      });

      if (hiddenTextarea.value.trim() !== '') {
        quill.clipboard.dangerouslyPasteHTML(hiddenTextarea.value);
      }

      const syncContent = () => {
        const plain = quill.getText().trim();
        hiddenTextarea.value = plain === '' ? '' : quill.root.innerHTML;
      };

      quill.on('text-change', syncContent);

      const form = hiddenTextarea.closest('form');
      if (form) {
        form.addEventListener('submit', () => {
          syncContent();
        });
      }
    } else if (hiddenTextarea && wrapperEl) {
      // Fallback to standard textarea if Quill CDN fails to load
      wrapperEl.classList.add('hidden');
      hiddenTextarea.classList.remove('hidden');
      hiddenTextarea.required = true;
    }
  });
</script>
@endpush
