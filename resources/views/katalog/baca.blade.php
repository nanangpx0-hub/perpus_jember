@extends('guest.layouts.app')

@section('title', 'Membaca: ' . $book->name . ' - Perpustakaan Digital BPS Kabupaten Jember')

@push('styles')
<style>
  #pdfViewerShell {
    height: clamp(320px, 72vh, 680px);
    height: clamp(320px, 72dvh, 680px);
  }

  @media (max-height: 500px) and (max-width: 1023px) {
    #pdfViewerShell {
      height: clamp(260px, 76vh, 420px);
      height: clamp(260px, 76dvh, 420px);
    }
  }

  @media (min-width: 1024px) {
    #pdfViewerShell {
      height: clamp(540px, calc(100vh - 190px), 760px);
    }
  }

  #readerMainArea:fullscreen,
  #readerMainArea:-webkit-full-screen,
  #readerMainArea.is-reader-fullscreen {
    position: fixed;
    inset: 0;
    z-index: 60;
    width: 100%;
    height: 100vh;
    height: 100dvh;
    border-radius: 0;
    border: 0;
    background: #0f172a;
  }

  #readerMainArea:fullscreen #tabPdfContent,
  #readerMainArea:-webkit-full-screen #tabPdfContent,
  #readerMainArea.is-reader-fullscreen #tabPdfContent {
    height: 100%;
  }

  #readerMainArea:fullscreen #tabOverviewContent,
  #readerMainArea:-webkit-full-screen #tabOverviewContent,
  #readerMainArea.is-reader-fullscreen #tabOverviewContent {
    height: 100%;
    overflow-y: auto;
  }

  #readerMainArea:fullscreen #pdfViewerShell,
  #readerMainArea:-webkit-full-screen #pdfViewerShell,
  #readerMainArea.is-reader-fullscreen #pdfViewerShell {
    height: auto;
    flex: 1 1 0%;
    min-height: 0;
  }

  #mobilePdfScrollArea {
    -webkit-overflow-scrolling: touch;
    touch-action: pan-y pan-x;
    overscroll-behavior: contain;
  }
</style>
@endpush

@section('content')
<div class="bg-slate-900 text-white border-b border-slate-800 sticky top-[68px] z-30 shadow-md">
  <div class="site-width py-3 flex flex-wrap items-center justify-between gap-3">
    
    <!-- Left Navigation & Title -->
    <div class="flex items-center gap-3 min-w-0">
      <a 
        href="{{ route('katalog.index') }}" 
        class="inline-flex items-center gap-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 px-3 py-1.5 text-xs font-semibold text-slate-200 transition shrink-0"
        title="Kembali ke Daftar Katalog"
      >
        <i data-lucide="arrow-left" class="h-4 w-4"></i>
        <span class="hidden sm:inline">Katalog</span>
      </a>

      <div class="min-w-0">
        <div class="flex items-center gap-2">
          <span class="rounded bg-blue-600/80 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">
            {{ $book->category?->name ?? 'Statistik' }}
          </span>
          <span class="text-xs text-slate-400">Tahun {{ $book->published_year }}</span>
        </div>
        <h1 class="text-sm md:text-base font-bold text-white truncate max-w-md md:max-w-xl xl:max-w-3xl 2xl:max-w-4xl">
          {{ $book->name }}
        </h1>
      </div>
    </div>

    <!-- Right Controls Toolbar -->
    <div class="flex items-center gap-2">
      <!-- Tab Controls -->
      <div class="inline-flex rounded-lg bg-slate-800 p-1 border border-slate-700 text-xs font-medium">
        <button 
          id="btnTabPdf" 
          type="button" 
          onclick="switchReaderTab('pdf')" 
          class="rounded-md px-3 py-1 bg-blue-600 text-white font-bold transition flex items-center gap-1.5 shadow-xs"
        >
          <i data-lucide="file-text" class="h-3.5 w-3.5"></i>
          <span>Dokumen PDF</span>
        </button>
      </div>

      <!-- Fullscreen Toggle -->
      <button 
        type="button" 
        id="btnFullscreen" 
        onclick="toggleReaderFullscreen()" 
        class="rounded-lg bg-slate-800 hover:bg-slate-700 p-2 text-slate-200 transition" 
        title="Layar Penuh (Fullscreen)"
      >
        <i data-lucide="maximize" class="h-4 w-4"></i>
      </button>

      <!-- Download Button -->
      <a 
        href="{{ $book->pdf_url }}" 
        download="{{ \Illuminate\Support\Str::slug($book->name) }}.pdf"
        target="_blank"
        class="inline-flex items-center gap-1.5 rounded-lg bg-yellow-400 hover:bg-yellow-300 px-3 py-1.5 text-xs font-bold text-slate-900 transition shadow-xs"
        title="Download Publikasi Resmi"
      >
        <i data-lucide="download" class="h-3.5 w-3.5"></i>
        <span class="hidden md:inline">Unduh PDF</span>
      </a>
    </div>

  </div>
</div>

<div class="bg-slate-100 min-h-[calc(100vh-140px)] py-6">
  <div class="site-width">
    
    <!-- Grid Reader Shell -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      
      <!-- MAIN READER CONTAINER (Col 8/12 on lg, 9/12 on xl) -->
      <div id="readerMainArea" class="lg:col-span-8 xl:col-span-9 flex flex-col rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden transition-all duration-300">
        
        <!-- Reader PDF Tab -->
        <div id="tabPdfContent" class="w-full flex flex-col">
          <div class="bg-slate-50 px-4 py-2 border-b border-slate-200 flex items-center justify-between text-xs text-slate-600">
            <div class="flex items-center gap-2">
              <span class="inline-block h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
              <span class="font-semibold text-slate-700">Penampil Dokumen Digital BPS</span>
            </div>
            <div class="flex items-center gap-3">
              <a href="{{ $book->pdf_url }}" target="_blank" class="hover:text-blue-700 font-medium flex items-center gap-1">
                <i data-lucide="external-link" class="h-3 w-3"></i>
                <span>Buka di Tab Baru</span>
              </a>
            </div>
          </div>

          <!-- Embedded PDF Frame -->
          <div id="pdfViewerShell" class="relative w-full bg-slate-800 flex flex-col">
            <!-- Mobile & Tablet Scrollable PDF.js Viewer -->
            <div id="mobilePdfViewer" class="hidden w-full h-full flex-col min-h-0">
              <div id="mobilePdfControls" class="shrink-0 bg-slate-900/95 text-slate-200 px-3 py-2 border-b border-slate-700 flex items-center justify-between gap-2 text-xs">
                <span id="mobilePdfPageInfo" class="font-semibold text-slate-200 truncate">Memuat dokumen...</span>
                <div class="flex items-center gap-1.5 shrink-0">
                  <button type="button" id="mobileZoomOut" class="rounded-md bg-slate-800 hover:bg-slate-700 border border-slate-700 px-2.5 py-1 font-bold text-slate-200" aria-label="Perkecil PDF">-</button>
                  <button type="button" id="mobileZoomLabel" class="min-w-[46px] text-center text-[11px] font-semibold text-slate-300 hover:text-white" title="Reset Zoom 100%">100%</button>
                  <button type="button" id="mobileZoomIn" class="rounded-md bg-slate-800 hover:bg-slate-700 border border-slate-700 px-2.5 py-1 font-bold text-slate-200" aria-label="Perbesar PDF">+</button>
                  <button type="button" id="btnExitCssFullscreen" onclick="toggleReaderFullscreen()" class="hidden rounded-md bg-blue-600 hover:bg-blue-500 px-2.5 py-1 font-bold text-white" aria-label="Keluar Layar Penuh">Tutup</button>
                </div>
              </div>
              <div
                id="mobilePdfScrollArea"
                class="flex-1 min-h-0 w-full overflow-y-auto overflow-x-hidden bg-slate-800 p-2 sm:p-3"
              >
                <div id="mobilePdfPages" class="flex flex-col gap-3 w-full"></div>
              </div>
            </div>

            <!-- Mobile Fallback when inline PDF cannot be rendered -->
            <div id="mobilePdfFallback" class="hidden w-full h-full flex-col items-center justify-center p-6 text-center bg-slate-800 text-slate-100">
              <div class="max-w-sm rounded-2xl bg-slate-900/90 border border-slate-700 p-6 shadow-lg">
                <i data-lucide="file-text" class="h-10 w-10 text-yellow-400 mx-auto mb-3"></i>
                <h3 class="text-sm font-bold text-white mb-1.5">Dokumen Siap Dibuka</h3>
                <p class="text-xs text-slate-300 leading-relaxed mb-5">
                  Browser perangkat Anda tidak dapat menampilkan pratinjau PDF secara langsung di halaman ini. Silakan buka di tab baru atau unduh dokumen untuk membacanya dengan nyaman.
                </p>
                <div class="flex flex-col sm:flex-row gap-2.5 justify-center">
                  <a href="{{ $book->pdf_url }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2.5 text-xs font-bold text-white transition">
                    <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                    <span>Buka di Tab Baru</span>
                  </a>
                  <a href="{{ $book->pdf_url }}" download="{{ \Illuminate\Support\Str::slug($book->name) }}.pdf" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-yellow-400 hover:bg-yellow-300 px-4 py-2.5 text-xs font-bold text-slate-900 transition">
                    <i data-lucide="download" class="h-3.5 w-3.5"></i>
                    <span>Unduh PDF</span>
                  </a>
                </div>
              </div>
            </div>

            <!-- Desktop Native PDF Viewer & Fallback -->
            <div id="desktopPdfViewer" class="w-full h-full">
              <object 
                data="{{ $book->pdf_url }}#toolbar=1&navpanes=1&scrollbar=1" 
                type="application/pdf" 
                class="w-full h-full"
              >
                <!-- Fallback iframe -->
                <iframe 
                  src="{{ $book->pdf_url }}" 
                  class="w-full h-full border-0"
                  title="Penampil PDF {{ $book->name }}"
                >
                  <div class="p-8 text-center bg-white text-slate-700">
                    <p class="mb-4">Browser Anda tidak mendukung preview PDF langsung.</p>
                    <a href="{{ $book->pdf_url }}" target="_blank" class="rounded-xl bg-blue-700 px-4 py-2 text-white font-bold text-xs">
                      Unduh dan Buka PDF
                    </a>
                  </div>
                </iframe>
              </object>
            </div>
          </div>
        </div>
</div>

      <!-- SIDEBAR METADATA & RELATED (Col 4/12 on lg, 3/12 on xl) -->
      <div class="lg:col-span-4 xl:col-span-3 flex flex-col gap-6">
        
        <!-- Book Information Card -->
        <div class="rounded-2xl bg-white border border-slate-200/90 p-5 shadow-xs">
          <div class="flex gap-4 items-start mb-4">
            <div class="w-24 shrink-0 aspect-[3/4] rounded-xl overflow-hidden shadow-sm bg-slate-100 border border-slate-200">
              <img 
                src="{{ $book->cover_url }}" 
                alt="{{ $book->name }}" 
                class="w-full h-full object-cover"
                onerror="this.src='{{ asset('assets/images/cover-buku1.jpg') }}'"
              >
            </div>
            <div>
              <span class="rounded bg-blue-100 px-2 py-0.5 text-[10px] font-bold text-blue-800 uppercase">
                {{ $book->category?->name ?? 'Statistik' }}
              </span>
              <h3 class="text-sm font-bold text-slate-900 leading-snug mt-1">
                {{ $book->name }}
              </h3>
              <p class="text-xs text-slate-500 mt-1">Tahun Publikasi: <strong>{{ $book->published_year }}</strong></p>
            </div>
          </div>

          <div class="space-y-2.5 text-xs border-t border-slate-100 pt-3 text-slate-600">
            <div class="flex justify-between">
              <span class="text-slate-400">Penerbit:</span>
              <span class="font-semibold text-slate-700">BPS Kab. Jember</span>
            </div>
            <div class="flex justify-between">
              <span class="text-slate-400">Bahasa:</span>
              <span class="font-semibold text-slate-700">Bahasa Indonesia</span>
            </div>
            <div class="flex justify-between">
              <span class="text-slate-400">Format:</span>
              <span class="font-semibold text-slate-700">Digital PDF Resmi</span>
            </div>
            <div class="flex justify-between">
              <span class="text-slate-400">Akses:</span>
              <span class="font-semibold text-emerald-600">Publik Terbuka</span>
            </div>
          </div>

          <div class="mt-5 pt-3 border-t border-slate-100 flex flex-col gap-2">
            <a 
              href="{{ $book->pdf_url }}" 
              target="_blank" 
              class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition"
            >
              <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
              <span>Buka di Layar Penuh</span>
            </a>
            <a 
              href="{{ route('katalog.index') }}" 
              class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-slate-100 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-200 transition"
            >
              <i data-lucide="grid" class="h-3.5 w-3.5"></i>
              <span>Cari Publikasi Lain</span>
            </a>
          </div>
        </div>

        <!-- Related Books in Same Category -->
        @if(isset($relatedBooks) && $relatedBooks->count() > 0)
          <div class="rounded-2xl bg-white border border-slate-200/90 p-5 shadow-xs">
            <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3 flex items-center gap-1.5">
              <i data-lucide="bookmark" class="h-4 w-4 text-blue-600"></i>
              <span>Publikasi Terkait</span>
            </h3>

            <div class="space-y-3">
              @foreach($relatedBooks as $related)
                <a 
                  href="{{ route('katalog.baca', $related) }}" 
                  class="group flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition border border-transparent hover:border-slate-200"
                >
                  <div class="w-12 h-16 shrink-0 rounded-lg overflow-hidden bg-slate-100 border border-slate-200">
                    <img 
                      src="{{ $related->cover_url }}" 
                      alt="{{ $related->name }}" 
                      class="w-full h-full object-cover group-hover:scale-105 transition"
                      onerror="this.src='{{ asset('assets/images/cover-buku1.jpg') }}'"
                    >
                  </div>
                  <div class="min-w-0">
                    <span class="text-[10px] text-blue-600 font-bold block">{{ $related->published_year }}</span>
                    <h4 class="text-xs font-bold text-slate-800 truncate group-hover:text-blue-700 transition">
                      {{ $related->name }}
                    </h4>
                    <span class="text-[11px] text-slate-400 block truncate">
                      {{ $related->category?->name }}
                    </span>
                  </div>
                </a>
              @endforeach
            </div>
          </div>
        @endif

        <!-- Help / PST BPS Box -->
        <div class="rounded-2xl bg-[#082b62] text-white p-5 shadow-xs">
          <div class="flex items-center gap-2 mb-2 text-yellow-300 font-bold text-xs">
            <i data-lucide="headphones" class="h-4 w-4"></i>
            <span>Butuh Data Spesifik?</span>
          </div>
          <p class="text-xs text-blue-100 leading-relaxed">
            Kunjungi Pelayanan Statistik Terpadu (PST) BPS Kabupaten Jember di Jl. Kartini No. 19 atau akses portal online resmi BPS Jember.
          </p>
          <a 
            href="https://jemberkab.bps.go.id" 
            target="_blank" 
            class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-yellow-300 hover:text-yellow-200 underline underline-offset-4"
          >
            <span>Kunjungi Web Resmi BPS Jember</span>
            <i data-lucide="external-link" class="h-3 w-3"></i>
          </a>
        </div>

      </div>

    </div>

  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
  function switchReaderTab(tab) {
    const btnPdf = document.getElementById('btnTabPdf');
    const btnOverview = document.getElementById('btnTabOverview');
    const tabPdf = document.getElementById('tabPdfContent');
    const tabOverview = document.getElementById('tabOverviewContent');

    if (tab === 'pdf') {
      tabPdf.classList.remove('hidden');
      tabOverview.classList.add('hidden');
      btnPdf.classList.add('bg-blue-600', 'text-white', 'font-bold', 'shadow-xs');
      btnPdf.classList.remove('text-slate-300');
      btnOverview.classList.remove('bg-blue-600', 'text-white', 'font-bold', 'shadow-xs');
      btnOverview.classList.add('text-slate-300');
      window.dispatchEvent(new Event('reader:tab-pdf-shown'));
    } else {
      tabPdf.classList.add('hidden');
      tabOverview.classList.remove('hidden');
      btnOverview.classList.add('bg-blue-600', 'text-white', 'font-bold', 'shadow-xs');
      btnOverview.classList.remove('text-slate-300');
      btnPdf.classList.remove('bg-blue-600', 'text-white', 'font-bold', 'shadow-xs');
      btnPdf.classList.add('text-slate-300');
    }
  }

  function toggleReaderFullscreen() {
    const area = document.getElementById('readerMainArea');
    const isCssFs = area.classList.contains('is-reader-fullscreen');

    if (!document.fullscreenElement && !document.webkitFullscreenElement && !isCssFs) {
      if (area.requestFullscreen) {
        area.requestFullscreen().catch(() => {
          area.classList.add('is-reader-fullscreen');
          document.body.style.overflow = 'hidden';
          window.dispatchEvent(new Event('reader:fullscreen-changed'));
        });
      } else if (area.webkitRequestFullscreen) {
        area.webkitRequestFullscreen();
      } else {
        area.classList.add('is-reader-fullscreen');
        document.body.style.overflow = 'hidden';
        window.dispatchEvent(new Event('reader:fullscreen-changed'));
      }
    } else if (isCssFs) {
      area.classList.remove('is-reader-fullscreen');
      document.body.style.overflow = '';
      window.dispatchEvent(new Event('reader:fullscreen-changed'));
    } else if (document.exitFullscreen) {
      document.exitFullscreen();
    } else if (document.webkitExitFullscreen) {
      document.webkitExitFullscreen();
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    const pdfUrl = @json($book->pdf_url);
    const mobileViewer = document.getElementById('mobilePdfViewer');
    const mobileFallback = document.getElementById('mobilePdfFallback');
    const desktopViewer = document.getElementById('desktopPdfViewer');
    const scrollArea = document.getElementById('mobilePdfScrollArea');
    const pagesContainer = document.getElementById('mobilePdfPages');
    const pageInfo = document.getElementById('mobilePdfPageInfo');
    const zoomInBtn = document.getElementById('mobileZoomIn');
    const zoomOutBtn = document.getElementById('mobileZoomOut');
    const zoomLabel = document.getElementById('mobileZoomLabel');
    const exitCssFsBtn = document.getElementById('btnExitCssFullscreen');
    const readerMainArea = document.getElementById('readerMainArea');

    let pdfDoc = null;
    let zoomMultiplier = 1;
    let currentActivePage = 1;
    let mobileInitialized = false;
    let mobileFailed = false;
    let observer = null;
    let lastScrollWidth = 0;
    const renderedPages = new Map();

    const shouldUseMobileViewer = () => {
      const isMobileOrTabletUA =
        /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent) ||
        (navigator.maxTouchPoints > 1 && /Macintosh/i.test(navigator.userAgent));

      return window.matchMedia('(max-width: 1023px)').matches || isMobileOrTabletUA;
    };

    const getAvailableWidth = () => {
      const style = window.getComputedStyle(scrollArea);
      const padX = (parseFloat(style.paddingLeft) || 0) + (parseFloat(style.paddingRight) || 0);
      const rawWidth = scrollArea.clientWidth > 0
        ? scrollArea.clientWidth - padX
        : (readerMainArea.clientWidth || window.innerWidth - 32) - padX;

      return Math.max(Math.floor(rawWidth), 220);
    };

    const syncHorizontalOverflow = () => {
      if (zoomMultiplier > 1) {
        scrollArea.classList.remove('overflow-x-hidden');
        scrollArea.classList.add('overflow-x-auto');
      } else {
        scrollArea.classList.add('overflow-x-hidden');
        scrollArea.classList.remove('overflow-x-auto');
      }
    };

    const syncFullscreenLayout = () => {
      const isCssFs = readerMainArea.classList.contains('is-reader-fullscreen');
      if (exitCssFsBtn) {
        exitCssFsBtn.classList.toggle('hidden', !isCssFs);
      }

      if (shouldUseMobileViewer() && pdfDoc && scrollArea.clientWidth !== lastScrollWidth) {
        buildPageSlots(true);
      }
    };

    document.addEventListener('fullscreenchange', syncFullscreenLayout);
    document.addEventListener('webkitfullscreenchange', syncFullscreenLayout);
    window.addEventListener('reader:fullscreen-changed', syncFullscreenLayout);
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && readerMainArea.classList.contains('is-reader-fullscreen')) {
        readerMainArea.classList.remove('is-reader-fullscreen');
        document.body.style.overflow = '';
        syncFullscreenLayout();
      }
    });

    const showMobileFallback = () => {
      mobileFailed = true;
      mobileViewer.classList.add('hidden');
      mobileViewer.classList.remove('flex');
      desktopViewer.classList.add('hidden');
      mobileFallback.classList.remove('hidden');
      mobileFallback.classList.add('flex');
    };

    const updateCurrentPageLabel = () => {
      if (!pdfDoc) return;
      const slots = pagesContainer.querySelectorAll('[data-page-number]');
      const scrollTop = scrollArea.scrollTop + 40;
      let currentPage = 1;

      slots.forEach((slot) => {
        if (slot.offsetTop <= scrollTop) {
          currentPage = Number(slot.dataset.pageNumber);
        }
      });

      currentActivePage = currentPage;
      pageInfo.textContent = `Hal. ${currentPage} / ${pdfDoc.numPages}`;
    };

    const renderPageIntoSlot = async (pageNum, slot) => {
      if (!pdfDoc || renderedPages.get(pageNum) === zoomMultiplier) {
        return;
      }

      renderedPages.set(pageNum, zoomMultiplier);

      try {
        const page = await pdfDoc.getPage(pageNum);
        const baseViewport = page.getViewport({ scale: 1 });
        const availableWidth = getAvailableWidth();
        const fitScale = (availableWidth / baseViewport.width) * zoomMultiplier;
        const viewport = page.getViewport({ scale: fitScale });
        const outputScale = Math.min(window.devicePixelRatio || 1, 2);
        const renderWidth = Math.floor(viewport.width);
        const renderHeight = Math.floor(viewport.height);

        let canvas = slot.querySelector('canvas');
        if (!canvas) {
          canvas = document.createElement('canvas');
          canvas.className = 'block bg-white shadow-md rounded-sm';
          slot.innerHTML = '';
          slot.appendChild(canvas);
        }

        canvas.width = Math.floor(renderWidth * outputScale);
        canvas.height = Math.floor(renderHeight * outputScale);
        canvas.style.width = `${renderWidth}px`;
        canvas.style.height = `${renderHeight}px`;
        slot.style.width = `${renderWidth}px`;
        slot.style.height = `${renderHeight}px`;

        const context = canvas.getContext('2d');
        context.setTransform(outputScale, 0, 0, outputScale, 0, 0);

        await page.render({
          canvasContext: context,
          viewport,
        }).promise;
      } catch (err) {
        renderedPages.delete(pageNum);
      }
    };

    const buildPageSlots = async (preservePage = false) => {
      if (!pdfDoc) return;

      const targetPage = preservePage ? currentActivePage : 1;

      if (observer) {
        observer.disconnect();
      }
      renderedPages.clear();
      pagesContainer.innerHTML = '';
      syncHorizontalOverflow();

      const firstPage = await pdfDoc.getPage(1);
      const firstViewport = firstPage.getViewport({ scale: 1 });
      const availableWidth = getAvailableWidth();
      lastScrollWidth = scrollArea.clientWidth;
      const defaultWidth = Math.floor(availableWidth * zoomMultiplier);
      const defaultHeight = Math.floor((firstViewport.height / firstViewport.width) * defaultWidth);

      for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
        const slot = document.createElement('div');
        slot.dataset.pageNumber = String(pageNum);
        slot.className = 'mx-auto bg-slate-700/60 rounded-sm flex items-center justify-center text-xs text-slate-300 shrink-0';
        slot.style.width = `${defaultWidth}px`;
        slot.style.height = `${defaultHeight}px`;
        slot.textContent = `Memuat halaman ${pageNum}...`;
        pagesContainer.appendChild(slot);
      }

      observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const pageNum = Number(entry.target.dataset.pageNumber);
              renderPageIntoSlot(pageNum, entry.target);
            }
          });
        },
        {
          root: scrollArea,
          rootMargin: '400px 0px',
          threshold: 0.01,
        }
      );

      pagesContainer.querySelectorAll('[data-page-number]').forEach((slot) => {
        observer.observe(slot);
      });

      if (preservePage && targetPage > 1) {
        const targetSlot = pagesContainer.querySelector(`[data-page-number="${targetPage}"]`);
        if (targetSlot) {
          scrollArea.scrollTop = targetSlot.offsetTop - 8;
        }
      }

      updateCurrentPageLabel();
    };

    const initMobilePdfViewer = async () => {
      if (mobileInitialized) return;
      mobileInitialized = true;

      mobileFallback.classList.add('hidden');
      mobileFallback.classList.remove('flex');
      mobileViewer.classList.remove('hidden');
      mobileViewer.classList.add('flex');
      desktopViewer.classList.add('hidden');

      if (typeof window.pdfjsLib === 'undefined') {
        showMobileFallback();
        return;
      }

      window.pdfjsLib.GlobalWorkerOptions.workerSrc =
        'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

      try {
        pdfDoc = await window.pdfjsLib.getDocument({ url: pdfUrl }).promise;
        await buildPageSlots(false);
      } catch (err) {
        showMobileFallback();
      }
    };

    const applyViewerMode = () => {
      if (shouldUseMobileViewer()) {
        if (mobileFailed) {
          showMobileFallback();
        } else if (!mobileInitialized) {
          initMobilePdfViewer();
        } else if (pdfDoc) {
          mobileFallback.classList.add('hidden');
          mobileFallback.classList.remove('flex');
          mobileViewer.classList.remove('hidden');
          mobileViewer.classList.add('flex');
          desktopViewer.classList.add('hidden');
        }
      } else {
        mobileFallback.classList.add('hidden');
        mobileFallback.classList.remove('flex');
        mobileViewer.classList.add('hidden');
        mobileViewer.classList.remove('flex');
        desktopViewer.classList.remove('hidden');
      }
    };

    scrollArea.addEventListener('scroll', updateCurrentPageLabel, { passive: true });

    zoomInBtn.addEventListener('click', () => {
      if (zoomMultiplier >= 2) return;
      zoomMultiplier = Math.round((zoomMultiplier + 0.25) * 100) / 100;
      zoomLabel.textContent = `${Math.round(zoomMultiplier * 100)}%`;
      buildPageSlots(true);
    });

    zoomOutBtn.addEventListener('click', () => {
      if (zoomMultiplier <= 0.75) return;
      zoomMultiplier = Math.round((zoomMultiplier - 0.25) * 100) / 100;
      zoomLabel.textContent = `${Math.round(zoomMultiplier * 100)}%`;
      buildPageSlots(true);
    });

    zoomLabel.addEventListener('click', () => {
      if (zoomMultiplier === 1) return;
      zoomMultiplier = 1;
      zoomLabel.textContent = '100%';
      buildPageSlots(true);
    });

    window.addEventListener('reader:tab-pdf-shown', () => {
      applyViewerMode();
      if (shouldUseMobileViewer() && pdfDoc && scrollArea.clientWidth > 0 && scrollArea.clientWidth !== lastScrollWidth) {
        buildPageSlots(true);
      }
    });

    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        applyViewerMode();
        if (shouldUseMobileViewer() && pdfDoc && scrollArea.clientWidth > 0 && scrollArea.clientWidth !== lastScrollWidth) {
          buildPageSlots(true);
        }
      }, 200);
    });

    applyViewerMode();
  });
</script>
@endpush
