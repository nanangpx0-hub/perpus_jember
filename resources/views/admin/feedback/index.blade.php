@extends('admin.layouts.app')

@section('title', 'Feedback Pengunjung')
@section('header_title', 'Manajemen Feedback Pengunjung')
@section('header_subtitle', 'Pantau masukan, penilaian, dan saran dari pengunjung website untuk peningkatan layanan.')

@section('content')
<div class="space-y-6">

  <!-- Header Banner & Summary Stats -->
  <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs flex items-center justify-between">
      <div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Feedback</p>
        <p class="mt-1 text-2xl font-black text-[#082b62]">{{ number_format($totalFeedback) }}</p>
      </div>
      <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
        <i data-lucide="message-square" class="h-5 w-5"></i>
      </span>
    </div>

    <div class="rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs flex items-center justify-between">
      <div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Belum Dibaca</p>
        <p class="mt-1 text-2xl font-black text-amber-600">{{ number_format($unreadCount) }}</p>
      </div>
      <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
        <i data-lucide="mail-warning" class="h-5 w-5"></i>
      </span>
    </div>

    <div class="rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs flex items-center justify-between">
      <div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Ditindaklanjuti</p>
        <p class="mt-1 text-2xl font-black text-emerald-600">{{ number_format($resolvedCount) }}</p>
      </div>
      <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
        <i data-lucide="check-check" class="h-5 w-5"></i>
      </span>
    </div>

    <div class="rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs flex items-center justify-between">
      <div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Rating</p>
        <p class="mt-1 text-2xl font-black text-[#082b62]">{{ number_format($averageRating, 1) }} <span class="text-xs font-bold text-slate-400">/ 5</span></p>
      </div>
      <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-yellow-50 text-amber-500">
        <i data-lucide="star" class="h-5 w-5 fill-amber-400"></i>
      </span>
    </div>
  </div>

  <!-- Search & Filter Card -->
  <div class="rounded-2xl bg-white p-5 border border-slate-200/90 shadow-xs">
    <form action="{{ route('admin.feedback.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
      <!-- Search Input -->
      <div class="lg:col-span-4 relative flex items-center">
        <i data-lucide="search" class="absolute left-3.5 h-4 w-4 text-slate-400"></i>
        <input
          type="search"
          name="search"
          value="{{ $search }}"
          placeholder="Cari nama, email, atau isi feedback..."
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
      </div>

      <!-- Filter Status -->
      <div class="lg:col-span-3">
        <select
          name="status"
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
          <option value="all">Semua Status</option>
          @foreach($statuses as $key => $label)
            <option value="{{ $key }}" {{ $selectedStatus === $key ? 'selected' : '' }}>
              {{ $label }}
            </option>
          @endforeach
        </select>
      </div>

      <!-- Filter Category -->
      <div class="lg:col-span-3">
        <select
          name="category"
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
          <option value="all">Semua Kategori</option>
          @foreach($categories as $key => $label)
            <option value="{{ $key }}" {{ $selectedCategory === $key ? 'selected' : '' }}>
              {{ $label }}
            </option>
          @endforeach
        </select>
      </div>

      <!-- Filter Rating & Submit -->
      <div class="lg:col-span-2 flex items-center gap-2">
        <select
          name="rating"
          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
        >
          <option value="all">Rating</option>
          @for($r = 5; $r >= 1; $r--)
            <option value="{{ $r }}" {{ (string) $selectedRating === (string) $r ? 'selected' : '' }}>
              {{ $r }} Bintang
            </option>
          @endfor
        </select>

        <button
          type="submit"
          class="rounded-xl bg-[#082b62] p-2.5 text-white hover:bg-blue-900 transition shrink-0"
          title="Terapkan Filter"
        >
          <i data-lucide="filter" class="h-4 w-4"></i>
        </button>

        @if(!empty($search) || $selectedStatus !== 'all' || $selectedCategory !== 'all' || $selectedRating !== 'all')
          <a
            href="{{ route('admin.feedback.index') }}"
            class="rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-slate-600 hover:bg-slate-100 transition shrink-0"
            title="Reset Filter"
          >
            <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
          </a>
        @endif
      </div>
    </form>
  </div>

  <!-- Feedback Table -->
  <div class="overflow-hidden rounded-2xl bg-white border border-slate-200/90 shadow-xs">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs text-slate-600">
        <thead class="bg-slate-50 text-[11px] font-extrabold uppercase tracking-wider text-slate-700 border-b border-slate-200">
          <tr>
            <th class="py-3.5 px-4 w-12 text-center">No</th>
            <th class="py-3.5 px-4">Pengirim</th>
            <th class="py-3.5 px-4">Kategori</th>
            <th class="py-3.5 px-4">Rating</th>
            <th class="py-3.5 px-4">Pesan Masukan</th>
            <th class="py-3.5 px-4 text-center">Status</th>
            <th class="py-3.5 px-4">Tanggal</th>
            <th class="py-3.5 px-4 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 font-medium">
          @forelse($feedbacks as $index => $item)
            <tr class="hover:bg-blue-50/20 transition {{ $item->status === \App\Models\Feedback::STATUS_UNREAD ? 'bg-amber-50/20' : '' }}">
              <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">
                {{ $feedbacks->firstItem() + $index }}
              </td>

              <td class="py-3.5 px-4">
                <div>
                  <span class="font-extrabold text-slate-900 text-sm block">{{ $item->name }}</span>
                  <span class="text-[11px] text-slate-500 block">{{ $item->email ?: 'Tanpa email' }}</span>
                </div>
              </td>

              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-700">
                  {{ $item->category_label }}
                </span>
              </td>

              <td class="py-3.5 px-4 whitespace-nowrap">
                <div class="inline-flex items-center gap-0.5 text-amber-500" title="{{ $item->rating }} dari 5 bintang">
                  @for($s = 1; $s <= 5; $s++)
                    <i data-lucide="star" class="h-3.5 w-3.5 {{ $s <= $item->rating ? 'fill-amber-400 text-amber-500' : 'text-slate-300' }}"></i>
                  @endfor
                </div>
              </td>

              <td class="py-3.5 px-4 max-w-xs">
                <p class="text-slate-700 line-clamp-2 leading-relaxed">
                  {{ $item->message }}
                </p>
                @if($item->admin_note)
                  <p class="mt-1 text-[11px] text-blue-700 font-semibold truncate">
                    Catatan: {{ $item->admin_note }}
                  </p>
                @endif
              </td>

              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $item->status_badge_classes }}">
                  {{ $item->status_label }}
                </span>
              </td>

              <td class="py-3.5 px-4 whitespace-nowrap text-[11px] text-slate-500">
                {{ $item->created_at->format('d M Y, H:i') }}
              </td>

              <td class="py-3.5 px-4 text-center whitespace-nowrap">
                <div class="inline-flex items-center gap-1">
                  <button
                    type="button"
                    data-update-url="{{ route('admin.feedback.update', $item) }}"
                    data-name="{{ $item->name }}"
                    data-email="{{ $item->email ?: '-' }}"
                    data-category="{{ $item->category_label }}"
                    data-rating="{{ $item->rating }}"
                    data-message="{{ $item->message }}"
                    data-status="{{ $item->status }}"
                    data-admin-note="{{ $item->admin_note ?? '' }}"
                    data-date="{{ $item->created_at->format('d M Y, H:i') }}"
                    data-ip="{{ $item->ip_address ?: '-' }}"
                    onclick="openFeedbackDetailModal(this)"
                    class="rounded-lg p-1.5 text-slate-500 hover:bg-blue-50 hover:text-blue-700 transition"
                    title="Lihat &amp; Tindak Lanjuti"
                  >
                    <i data-lucide="eye" class="h-4 w-4"></i>
                  </button>

                  <button
                    type="button"
                    data-delete-url="{{ route('admin.feedback.destroy', $item) }}"
                    data-name="{{ $item->name }}"
                    onclick="openDeleteFeedbackModal(this)"
                    class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-50 hover:text-rose-700 transition"
                    title="Hapus Feedback"
                  >
                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="py-12 text-center text-slate-400">
                <div class="flex flex-col items-center justify-center">
                  <i data-lucide="inbox" class="h-10 w-10 text-slate-300 mb-2"></i>
                  <p class="font-bold text-slate-600">Belum ada feedback yang ditemukan</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($feedbacks->hasPages())
      <div class="border-t border-slate-100 px-4 py-3">
        {{ $feedbacks->links() }}
      </div>
    @endif
  </div>
</div>

<!-- Modal: Detail & Tindak Lanjut Feedback -->
<div id="feedbackDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
      <div>
        <h3 class="text-base font-extrabold text-[#082b62]">Detail &amp; Tindak Lanjut Feedback</h3>
        <p id="fb_modal_meta" class="text-[11px] text-slate-400 mt-0.5"></p>
      </div>
      <button type="button" onclick="closeFeedbackDetailModal()" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100">
        <i data-lucide="x" class="h-5 w-5"></i>
      </button>
    </div>

    <div class="space-y-4">
      <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-2 text-xs">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <span class="font-extrabold text-slate-900 text-sm" id="fb_modal_name"></span>
            <span class="block text-[11px] text-slate-500" id="fb_modal_email"></span>
          </div>
          <div class="flex items-center gap-2">
            <span id="fb_modal_category" class="rounded-lg bg-blue-50 border border-blue-100 px-2.5 py-1 text-[11px] font-bold text-blue-700"></span>
            <span id="fb_modal_rating" class="rounded-lg bg-amber-50 border border-amber-200 px-2.5 py-1 text-[11px] font-bold text-amber-700"></span>
          </div>
        </div>

        <div class="pt-2 border-t border-slate-200/80">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Isi Masukan</p>
          <p id="fb_modal_message" class="text-slate-700 leading-relaxed whitespace-pre-line"></p>
        </div>
      </div>

      <form id="feedbackUpdateForm" method="POST" action="" class="space-y-4">
        @csrf
        @method('PATCH')

        <div>
          <label for="fb_modal_status" class="block text-xs font-bold text-slate-700 mb-1.5">
            Status Penanganan
          </label>
          <select
            name="status"
            id="fb_modal_status"
            required
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
          >
            @foreach($statuses as $key => $label)
              <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="fb_modal_admin_note" class="block text-xs font-bold text-slate-700 mb-1.5">
            Catatan Tindak Lanjut Admin (Opsional)
          </label>
          <textarea
            name="admin_note"
            id="fb_modal_admin_note"
            rows="3"
            maxlength="1000"
            placeholder="Catat hasil peninjauan atau tindakan yang sudah dilakukan..."
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 px-3.5 text-xs font-medium text-slate-800 focus:border-blue-600 focus:bg-white focus:outline-none"
          ></textarea>
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
          <button
            type="button"
            onclick="closeFeedbackDetailModal()"
            class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50"
          >
            Tutup
          </button>
          <button
            type="submit"
            class="inline-flex items-center gap-1.5 rounded-xl bg-[#082b62] px-5 py-2 text-xs font-bold text-white shadow-xs hover:bg-blue-900"
          >
            <i data-lucide="check" class="h-3.5 w-3.5"></i>
            <span>Simpan Status</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal: Hapus Feedback -->
<div id="deleteFeedbackModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
    <div class="flex items-center gap-3 text-rose-600 mb-4">
      <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50">
        <i data-lucide="alert-triangle" class="h-5 w-5"></i>
      </span>
      <h3 class="text-base font-extrabold text-slate-900">Konfirmasi Hapus Feedback</h3>
    </div>

    <p class="text-xs text-slate-600 leading-relaxed">
      Apakah Anda yakin ingin menghapus feedback dari pengirim berikut?
    </p>

    <div class="my-4 rounded-xl bg-slate-50 border border-slate-200 p-3">
      <p id="deleteFeedbackName" class="text-xs font-bold text-slate-800"></p>
    </div>

    <form id="deleteFeedbackForm" method="POST" action="">
      @csrf
      @method('DELETE')
      <div class="flex items-center justify-end gap-2.5">
        <button
          type="button"
          onclick="closeDeleteFeedbackModal()"
          class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition"
        >
          Batal
        </button>
        <button
          type="submit"
          class="inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white shadow-xs hover:bg-rose-700 transition"
        >
          <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
          <span>Ya, Hapus Feedback</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openFeedbackDetailModal(button) {
    const modal = document.getElementById('feedbackDetailModal');
    const form = document.getElementById('feedbackUpdateForm');

    form.action = button.dataset.updateUrl;
    document.getElementById('fb_modal_name').textContent = button.dataset.name || '';
    document.getElementById('fb_modal_email').textContent = button.dataset.email || '-';
    document.getElementById('fb_modal_category').textContent = button.dataset.category || '';
    document.getElementById('fb_modal_rating').textContent = (button.dataset.rating || '5') + ' / 5 Bintang';
    document.getElementById('fb_modal_message').textContent = button.dataset.message || '';
    document.getElementById('fb_modal_status').value = button.dataset.status || 'unread';
    document.getElementById('fb_modal_admin_note').value = button.dataset.adminNote || '';
    document.getElementById('fb_modal_meta').textContent = `Dikirim ${button.dataset.date || ''} • IP: ${button.dataset.ip || '-'}`;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (typeof lucide !== 'undefined') lucide.createIcons();
  }

  function closeFeedbackDetailModal() {
    const modal = document.getElementById('feedbackDetailModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  function openDeleteFeedbackModal(button) {
    const modal = document.getElementById('deleteFeedbackModal');
    const form = document.getElementById('deleteFeedbackForm');

    form.action = button.dataset.deleteUrl;
    document.getElementById('deleteFeedbackName').textContent = button.dataset.name || '';

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (typeof lucide !== 'undefined') lucide.createIcons();
  }

  function closeDeleteFeedbackModal() {
    const modal = document.getElementById('deleteFeedbackModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
</script>
@endpush
