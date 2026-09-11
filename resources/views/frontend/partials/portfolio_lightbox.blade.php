<!-- Luxury Portfolio Lightbox Modal Component -->
<div id="portfolioLightboxModal" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300 select-none" role="dialog" aria-modal="true">
    <!-- Dark Glassmorphic Backdrop -->
    <div class="fixed inset-0 bg-dark-950/95 backdrop-blur-2xl transition-opacity" onclick="closePortfolioLightbox()"></div>

    <div class="relative w-full h-full flex flex-col justify-between p-4 sm:p-6 z-10 pointer-events-none">
        <!-- Top Toolbar (Glass Card) -->
        <div class="w-full max-w-5xl mx-auto flex items-center justify-between glass-card px-5 py-3 rounded-2xl border border-white/10 pointer-events-auto shadow-2xl">
            <div class="flex items-center gap-3 overflow-hidden">
                <div class="w-8 h-8 rounded-lg bg-gold-500/20 text-gold-400 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-images"></i>
                </div>
                <div class="truncate">
                    <h3 id="lightboxProjectTitle" class="text-sm sm:text-base font-bold text-white truncate"></h3>
                    <p class="text-[11px] text-slate-400 flex items-center gap-2">
                        <span>{{ app()->getLocale() === 'ar' ? 'معرض صور المشروع' : 'Project Gallery' }}</span>
                        <span class="w-1 h-1 rounded-full bg-gold-500"></span>
                        <span id="lightboxImageCounter" class="font-mono text-gold-400 font-bold">1 / 1</span>
                    </p>
                </div>
            </div>

            <!-- Controls (Close, Fullscreen, etc.) -->
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" onclick="toggleLightboxZoom()" id="lightboxZoomBtn" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white flex items-center justify-center transition" title="{{ app()->getLocale() === 'ar' ? 'تكبير' : 'Zoom' }}">
                    <i class="fa-solid fa-magnifying-glass-plus text-xs"></i>
                </button>
                <button type="button" onclick="closePortfolioLightbox()" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-rose-500/20 text-slate-300 hover:text-rose-400 border border-white/5 hover:border-rose-500/30 flex items-center justify-center transition" title="{{ app()->getLocale() === 'ar' ? 'إغلاق (Esc)' : 'Close (Esc)' }}">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Main Display Stage (Image with Navigation) -->
        <div class="relative flex-1 flex items-center justify-center my-2 sm:my-4 overflow-hidden pointer-events-auto">
            <!-- Prev Button -->
            <button type="button" onclick="prevLightboxImage()" id="lightboxPrevBtn" class="absolute {{ app()->getLocale() === 'ar' ? 'right-2 sm:right-6' : 'left-2 sm:left-6' }} z-20 w-12 h-12 rounded-2xl glass-card text-white hover:text-gold-400 hover:border-gold-500/50 flex items-center justify-center transition-all duration-200 shadow-2xl hover:scale-110 active:scale-95">
                <i class="fa-solid fa-angle-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} text-lg"></i>
            </button>

            <!-- Active Large Image Container -->
            <div class="relative max-w-5xl max-h-[70vh] flex items-center justify-center overflow-hidden rounded-2xl transition-transform duration-300" id="lightboxImgWrapper">
                <img id="lightboxActiveImg" src="" alt="Project Photo" class="max-w-full max-h-[70vh] object-contain rounded-2xl shadow-2xl transition-all duration-300">
            </div>

            <!-- Next Button -->
            <button type="button" onclick="nextLightboxImage()" id="lightboxNextBtn" class="absolute {{ app()->getLocale() === 'ar' ? 'left-2 sm:left-6' : 'right-2 sm:right-6' }} z-20 w-12 h-12 rounded-2xl glass-card text-white hover:text-gold-400 hover:border-gold-500/50 flex items-center justify-center transition-all duration-200 shadow-2xl hover:scale-110 active:scale-95">
                <i class="fa-solid fa-angle-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} text-lg"></i>
            </button>
        </div>

        <!-- Bottom Thumbnails Strip -->
        <div class="w-full max-w-4xl mx-auto glass-card p-2 rounded-2xl border border-white/10 pointer-events-auto shadow-2xl overflow-x-auto no-scrollbar">
            <div id="lightboxThumbnails" class="flex items-center justify-center gap-2 min-w-max px-2">
                <!-- Dynamically populated via JS -->
            </div>
        </div>
    </div>
</div>

<script>
    let currentLightboxImages = [];
    let currentLightboxTitles = [];
    let currentLightboxIndex = 0;
    let isLightboxZoomed = false;

    function openPortfolioLightbox(images, titles, startIndex = 0) {
        if (!images || !images.length) return;
        currentLightboxImages = Array.isArray(images) ? images : [images];
        currentLightboxTitles = titles || [];
        currentLightboxIndex = startIndex >= 0 && startIndex < currentLightboxImages.length ? startIndex : 0;
        isLightboxZoomed = false;

        const modal = document.getElementById('portfolioLightboxModal');
        renderLightboxImage();
        renderLightboxThumbnails();

        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            modal.classList.add('opacity-100');
        });
        document.body.style.overflow = 'hidden';
    }

    function closePortfolioLightbox() {
        const modal = document.getElementById('portfolioLightboxModal');
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
            resetLightboxZoom();
        }, 300);
    }

    function renderLightboxImage() {
        const imgEl = document.getElementById('lightboxActiveImg');
        const titleEl = document.getElementById('lightboxProjectTitle');
        const counterEl = document.getElementById('lightboxImageCounter');
        const prevBtn = document.getElementById('lightboxPrevBtn');
        const nextBtn = document.getElementById('lightboxNextBtn');

        if (!imgEl) return;

        imgEl.style.opacity = '0.3';
        imgEl.style.transform = 'scale(0.97)';

        setTimeout(() => {
            imgEl.src = currentLightboxImages[currentLightboxIndex];
            imgEl.style.opacity = '1';
            imgEl.style.transform = 'scale(1)';
        }, 150);

        if (titleEl) {
            if (Array.isArray(currentLightboxTitles)) {
                titleEl.textContent = currentLightboxTitles[currentLightboxIndex] || '';
            } else {
                titleEl.textContent = currentLightboxTitles || '';
            }
        }

        if (counterEl) {
            counterEl.textContent = `${currentLightboxIndex + 1} / ${currentLightboxImages.length}`;
        }

        // Handle single image visibility for arrows
        if (currentLightboxImages.length <= 1) {
            if (prevBtn) prevBtn.classList.add('hidden');
            if (nextBtn) nextBtn.classList.add('hidden');
        } else {
            if (prevBtn) prevBtn.classList.remove('hidden');
            if (nextBtn) nextBtn.classList.remove('hidden');
        }

        updateActiveThumbnail();
    }

    function renderLightboxThumbnails() {
        const thumbsContainer = document.getElementById('lightboxThumbnails');
        if (!thumbsContainer) return;
        thumbsContainer.innerHTML = '';

        if (currentLightboxImages.length <= 1) {
            thumbsContainer.parentElement.classList.add('hidden');
            return;
        }
        thumbsContainer.parentElement.classList.remove('hidden');

        currentLightboxImages.forEach((imgUrl, idx) => {
            const thumb = document.createElement('button');
            thumb.type = 'button';
            thumb.className = `w-14 h-12 sm:w-16 sm:h-14 rounded-xl overflow-hidden border-2 transition-all duration-200 shrink-0 ${idx === currentLightboxIndex ? 'border-gold-500 scale-105 shadow-md shadow-gold-500/20' : 'border-transparent opacity-60 hover:opacity-100'}`;
            thumb.innerHTML = `<img src="${imgUrl}" class="w-full h-full object-cover" alt="Thumbnail">`;
            thumb.onclick = () => {
                currentLightboxIndex = idx;
                renderLightboxImage();
            };
            thumbsContainer.appendChild(thumb);
        });
    }

    function updateActiveThumbnail() {
        const thumbs = document.querySelectorAll('#lightboxThumbnails button');
        thumbs.forEach((t, idx) => {
            if (idx === currentLightboxIndex) {
                t.className = 'w-14 h-12 sm:w-16 sm:h-14 rounded-xl overflow-hidden border-2 border-gold-500 scale-105 shadow-md shadow-gold-500/20 transition-all duration-200 shrink-0';
                t.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            } else {
                t.className = 'w-14 h-12 sm:w-16 sm:h-14 rounded-xl overflow-hidden border-2 border-transparent opacity-60 hover:opacity-100 transition-all duration-200 shrink-0';
            }
        });
    }

    function nextLightboxImage() {
        if (!currentLightboxImages.length) return;
        currentLightboxIndex = (currentLightboxIndex + 1) % currentLightboxImages.length;
        renderLightboxImage();
    }

    function prevLightboxImage() {
        if (!currentLightboxImages.length) return;
        currentLightboxIndex = (currentLightboxIndex - 1 + currentLightboxImages.length) % currentLightboxImages.length;
        renderLightboxImage();
    }

    function toggleLightboxZoom() {
        const imgEl = document.getElementById('lightboxActiveImg');
        const zoomBtn = document.getElementById('lightboxZoomBtn');
        if (!imgEl) return;

        isLightboxZoomed = !isLightboxZoomed;
        if (isLightboxZoomed) {
            imgEl.style.maxHeight = 'none';
            imgEl.style.transform = 'scale(1.5)';
            imgEl.style.cursor = 'zoom-out';
            if (zoomBtn) zoomBtn.innerHTML = '<i class="fa-solid fa-magnifying-glass-minus text-xs"></i>';
        } else {
            resetLightboxZoom();
        }
    }

    function resetLightboxZoom() {
        const imgEl = document.getElementById('lightboxActiveImg');
        const zoomBtn = document.getElementById('lightboxZoomBtn');
        if (!imgEl) return;
        isLightboxZoomed = false;
        imgEl.style.maxHeight = '70vh';
        imgEl.style.transform = 'scale(1)';
        imgEl.style.cursor = 'default';
        if (zoomBtn) zoomBtn.innerHTML = '<i class="fa-solid fa-magnifying-glass-plus text-xs"></i>';
    }

    // Keyboard Navigation (Esc, Left, Right)
    document.addEventListener('keydown', (e) => {
        const modal = document.getElementById('portfolioLightboxModal');
        if (!modal || modal.classList.contains('hidden')) return;

        if (e.key === 'Escape') {
            closePortfolioLightbox();
        } else if (e.key === 'ArrowRight') {
            @if(app()->getLocale() === 'ar') prevLightboxImage(); @else nextLightboxImage(); @endif
        } else if (e.key === 'ArrowLeft') {
            @if(app()->getLocale() === 'ar') nextLightboxImage(); @else prevLightboxImage(); @endif
        }
    });
</script>
