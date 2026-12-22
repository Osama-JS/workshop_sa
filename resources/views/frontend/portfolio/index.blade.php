@extends('frontend.layouts.app')

@section('title', (app()->getLocale() === 'ar' ? 'معرض المشاريع والأعمال' : 'Portfolio Gallery') . ' - ' . \App\Models\Setting::get('site_name_' . app()->getLocale()))

@section('content')
<!-- Page Header -->
<div class="py-20 bg-dark-950 border-b border-white/10 text-center relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 space-y-4 relative z-10">
        <span class="text-xs font-bold uppercase tracking-widest text-gold-500 block">
            {{ app()->getLocale() === 'ar' ? 'أعمال نفتخر بإنجازها' : 'Our Masterpieces' }}
        </span>
        <h1 class="text-3xl sm:text-5xl font-black text-white">
            {{ app()->getLocale() === 'ar' ? 'معرض المشاريع والأعمال الخشبية' : 'Portfolio & Completed Projects' }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-400 max-w-xl mx-auto">
            {{ app()->getLocale() === 'ar' ? 'استكشف صور ومقاطع فيديو ومخططات المشاريع المنفذة لغرف النوم والمكاتب والبوثات.' : 'Explore photos, videos, and blueprints of our custom woodwork projects.' }}
        </p>
    </div>
</div>

<!-- Portfolio Grid & Filter Tabs -->
<div class="py-20 bg-dark-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        @if($portfolioDisplayMode === 'gallery_only')
            <!-- ================= GALLERY MODE: INDIVIDUAL SHUFFLED PHOTOS ================= -->
            @if($allActivePortfolios->count() > 0)
                <!-- Project Filter Tabs (Filter by Project Name) -->
                <div class="flex flex-wrap items-center justify-center gap-2">
                    <button type="button" onclick="filterPortfolioPageItems('all', this)" class="portfolio-page-filter-btn active px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-300 bg-gold-gradient text-slate-950 shadow-lg shadow-gold-500/20 scale-105">
                        {{ app()->getLocale() === 'ar' ? 'جميع الأعمال والصور' : 'All Works & Photos' }}
                    </button>
                    @foreach($allActivePortfolios as $pItem)
                        <button type="button" onclick="filterPortfolioPageItems('{{ $pItem->id }}', this)" class="portfolio-page-filter-btn px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-300 glass-card text-slate-300 hover:text-white hover:border-gold-500/40">
                            {{ $pItem->title }}
                        </button>
                    @endforeach
                </div>
            @endif

            @if($galleryPhotos->count() > 0)
                <!-- Gallery Photos Grid -->
                <div class="flex flex-wrap justify-center gap-6" id="portfolioGridContainer">
                    @foreach($galleryPhotos as $photoIndex => $photo)
                        <div class="portfolio-grid-item glass-card rounded-2xl overflow-hidden group hover:-translate-y-1.5 transition-all duration-300 w-full md:w-[calc(50%-0.85rem)] lg:w-[calc(33.333%-1.5rem)] max-w-sm cursor-pointer shadow-lg"
                             data-project-id="{{ $photo['portfolio_id'] }}"
                             onclick="openPortfolioPagePhoto({{ $photoIndex }})">

                            <div class="h-64 relative overflow-hidden bg-dark-950">
                                <img src="{{ $photo['image_url'] }}" alt="{{ $photo['project_title'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-dark-950/90 via-transparent to-transparent opacity-80 group-hover:opacity-100 transition-opacity"></div>

                                <!-- Hover Overlay with Zoom Icon & Title -->
                                <div class="absolute inset-0 bg-dark-950/50 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center p-4 text-center backdrop-blur-xs">
                                    <div class="w-12 h-12 rounded-2xl bg-gold-gradient text-slate-950 flex items-center justify-center text-lg shadow-2xl transform scale-75 group-hover:scale-100 transition-transform mb-2">
                                        <i class="fa-solid fa-expand"></i>
                                    </div>
                                    <span class="text-sm font-bold text-white leading-snug drop-shadow-md">{{ $photo['project_title'] }}</span>
                                    <span class="text-xs text-gold-400 mt-1 flex items-center gap-1">
                                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                                        <span>{{ app()->getLocale() === 'ar' ? 'عرض الصورة بالحجم الكامل' : 'View Full Image' }}</span>
                                    </span>
                                </div>

                                <!-- Badges Overlay -->
                                <div class="absolute bottom-3 inset-x-3 flex items-center justify-between z-10 pointer-events-none">
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-black/75 text-gold-400 backdrop-blur-md border border-white/10 shadow-sm truncate max-w-[80%]">
                                        {{ $photo['project_title'] }}
                                    </span>
                                    <span class="w-7 h-7 rounded-lg bg-black/75 text-white text-[10px] font-bold backdrop-blur-md flex items-center justify-center border border-white/10">
                                        <i class="fa-solid fa-camera text-gold-400 text-[10px]"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="w-full text-center py-16 text-slate-500 text-xs">
                    {{ app()->getLocale() === 'ar' ? 'لا توجد صور مضافة في المعرض حالياً' : 'No photos found in this gallery.' }}
                </div>
            @endif

        @else
            <!-- ================= FULL DETAILS MODE: PROJECT CARDS ================= -->
            <!-- Service Filter Buttons (Full Details Mode) -->
            <div class="flex flex-wrap items-center justify-center gap-2">
                <a href="{{ route('portfolio.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold transition {{ !request('service') ? 'bg-gold-gradient text-slate-950 shadow-md' : 'glass-card text-slate-300 hover:text-white' }}">
                    {{ app()->getLocale() === 'ar' ? 'جميع المشاريع' : 'All Projects' }}
                </a>
                @foreach($services as $s)
                    <a href="{{ route('portfolio.index', ['service' => $s->slug]) }}" class="px-5 py-2.5 rounded-xl text-xs font-bold transition {{ request('service') === $s->slug ? 'bg-gold-gradient text-slate-950 shadow-md' : 'glass-card text-slate-300 hover:text-white' }}">
                        {{ $s->title }}
                    </a>
                @endforeach
            </div>

            <!-- Projects Centered Flex Grid -->
            <div class="flex flex-wrap justify-center gap-8" id="portfolioGridContainer">
                @forelse($portfolios as $item)
                    <div class="portfolio-grid-item glass-card rounded-3xl overflow-hidden group hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between w-full md:w-[calc(50%-1.25rem)] lg:w-[calc(33.333%-1.5rem)] max-w-sm" data-project-id="{{ $item->id }}">
                        <div>
                            <div class="h-64 relative overflow-hidden bg-dark-950 cursor-pointer" onclick="window.location.href='{{ route('portfolio.show', $item->slug) }}'">
                                <img src="{{ $item->main_image_url }}" alt="{{ $item->image_alt }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-dark-950/85 via-transparent to-transparent"></div>

                                <div class="absolute bottom-3 inset-x-3 flex items-center justify-between z-10 pointer-events-none">
                                    @if($item->service)
                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-gold-500 text-slate-950 shadow-sm">
                                            {{ $item->service->title }}
                                        </span>
                                    @else
                                        <span></span>
                                    @endif
                                    <div class="flex items-center gap-1.5">
                                        @php $imgCount = count($item->all_images_urls); @endphp
                                        @if($imgCount > 0)
                                            <span class="px-2 py-1 rounded-lg bg-black/75 text-white text-[10px] font-bold backdrop-blur-md flex items-center gap-1 border border-white/10">
                                                <i class="fa-solid fa-camera text-gold-400"></i> {{ $imgCount }}
                                            </span>
                                        @endif
                                        @if($item->video_url)
                                            <span class="px-2 py-1 rounded-lg bg-black/75 text-red-400 text-[10px] font-bold backdrop-blur-md flex items-center gap-1 border border-white/10">
                                                <i class="fa-brands fa-youtube"></i> فيديو
                                            </span>
                                        @endif
                                        @if($item->pdfs->count() > 0)
                                            <span class="px-2 py-1 rounded-lg bg-black/70 text-amber-300 text-[10px] font-bold backdrop-blur-md">
                                                <i class="fa-solid fa-file-pdf"></i> PDF
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="p-6 space-y-2">
                                <h3 class="font-bold text-white text-base group-hover:text-gold-400 transition leading-snug">
                                    <a href="{{ route('portfolio.show', $item->slug) }}">{{ $item->title }}</a>
                                </h3>
                                @if($item->client_name || $item->location)
                                    <p class="text-xs text-slate-400 flex items-center gap-1.5 pt-1">
                                        @if($item->client_name)
                                            <i class="fa-solid fa-user-tie text-wood-500"></i>
                                            <span>{{ $item->client_name }}</span>
                                        @endif
                                        @if($item->location)
                                            <span>• {{ $item->location }}</span>
                                        @endif
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="px-6 py-4 border-t border-white/5 bg-white/[0.02] flex items-center justify-between">
                            <a href="{{ route('portfolio.show', $item->slug) }}" class="text-xs font-bold text-gold-400 hover:text-gold-300 flex items-center gap-1.5 transition">
                                <span>{{ app()->getLocale() === 'ar' ? 'عرض تفاصيل المشروع والألبوم' : 'View Project & Gallery' }}</span>
                                <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="w-full text-center py-16 text-slate-500 text-xs">
                        {{ app()->getLocale() === 'ar' ? 'لا توجد مشاريع مضافة في هذا القسم' : 'No projects found in this category.' }}
                    </div>
                @endforelse
            </div>

            @if($portfolios->hasPages())
                <div class="pt-8">
                    {{ $portfolios->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

@push('scripts')
<script>
    window.portfolioPagePhotos = @json($galleryPhotos ? $galleryPhotos->pluck('image_url')->toArray() : []);
    window.portfolioPageTitles = @json($galleryPhotos ? $galleryPhotos->pluck('project_title')->toArray() : []);

    function openPortfolioPagePhoto(index) {
        if (typeof openPortfolioLightbox === 'function' && window.portfolioPagePhotos && window.portfolioPagePhotos.length > 0) {
            openPortfolioLightbox(window.portfolioPagePhotos, window.portfolioPageTitles, index);
        }
    }

    function filterPortfolioPageItems(projectId, btn) {
        document.querySelectorAll('.portfolio-page-filter-btn').forEach(b => {
            b.className = 'portfolio-page-filter-btn px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-300 glass-card text-slate-300 hover:text-white hover:border-gold-500/40';
        });
        if (btn) {
            btn.className = 'portfolio-page-filter-btn active px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-300 bg-gold-gradient text-slate-950 shadow-lg shadow-gold-500/20 scale-105';
        }

        const items = document.querySelectorAll('.portfolio-grid-item');
        items.forEach(item => {
            const itemProjId = item.getAttribute('data-project-id');
            if (projectId === 'all' || itemProjId === String(projectId)) {
                item.classList.remove('hidden');
                requestAnimationFrame(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'scale(1)';
                });
            } else {
                item.style.opacity = '0';
                item.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    item.classList.add('hidden');
                }, 200);
            }
        });
    }
</script>
@endpush
@endsection
