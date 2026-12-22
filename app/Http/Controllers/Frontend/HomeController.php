<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\AiFaq;
use App\Models\CustomPage;
use App\Models\HeroSlide;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $heroType = Setting::get('hero_type', 'slider');
        $heroSlides = HeroSlide::where('is_active', true)->orderBy('sort_order')->get();
        $heroVideoUrl = Setting::get('hero_video_url', '');
        $heroStaticImage = Setting::get('hero_static_image', '');
        $heroOverlayOpacity = Setting::get('hero_overlay_opacity', '0.7');

        $services = Service::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->get();

        $portfolioDisplayMode = Setting::get('portfolio_display_mode', 'gallery_only');
        $portfolioCount = (int) Setting::get('homepage_portfolio_count', 8);
        $portfolioSource = Setting::get('homepage_portfolio_source', 'featured');
        $portfolioLayout = Setting::get('homepage_portfolio_layout', 'grid');

        $portfolioQuery = Portfolio::with(['service', 'attachments'])
            ->where('is_active', true);

        if ($portfolioSource === 'featured') {
            $portfolioQuery->where('is_featured', true);
        }

        $featuredPortfolios = $portfolioQuery->orderBy('sort_order')->latest()->get();

        // Fallback: If featured portfolios are empty, fetch all active ones
        if ($featuredPortfolios->isEmpty() && $portfolioSource === 'featured') {
            $featuredPortfolios = Portfolio::with(['service', 'attachments'])
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->latest()
                ->get();
        }

        // Collect all individual photos from projects for the gallery view
        $galleryPhotos = collect();
        foreach ($featuredPortfolios as $portfolio) {
            if ($portfolio->main_image) {
                $galleryPhotos->push([
                    'image_url' => $portfolio->main_image_url,
                    'portfolio_id' => $portfolio->id,
                    'project_title' => $portfolio->title,
                    'service_title' => $portfolio->service?->title,
                    'slug' => $portfolio->slug,
                ]);
            }
            foreach ($portfolio->images as $attachment) {
                $imgUrl = $attachment->url;
                if ($imgUrl !== $portfolio->main_image_url) {
                    $galleryPhotos->push([
                        'image_url' => $imgUrl,
                        'portfolio_id' => $portfolio->id,
                        'project_title' => $portfolio->title,
                        'service_title' => $portfolio->service?->title,
                        'slug' => $portfolio->slug,
                    ]);
                }
            }
        }

        // Shuffle randomly as requested!
        $galleryPhotos = $galleryPhotos->shuffle();

        // Limit the number of photos shown on homepage to the setting
        if ($portfolioCount > 0) {
            $galleryPhotos = $galleryPhotos->take($portfolioCount);
        }

        $story = AboutSection::where('section_key', 'story')->first();
        $vision = AboutSection::where('section_key', 'vision_mission')->first();
        $stats = AboutSection::where('section_key', 'stats')->first();

        $testimonials = Testimonial::where('is_active', true)->orderBy('sort_order')->get();
        $faqs = AiFaq::where('is_active', true)->orderBy('id')->get();

        return view('frontend.home', compact(
            'heroType',
            'heroSlides',
            'heroVideoUrl',
            'heroStaticImage',
            'heroOverlayOpacity',
            'services',
            'featuredPortfolios',
            'galleryPhotos',
            'portfolioDisplayMode',
            'portfolioLayout',
            'story',
            'vision',
            'stats',
            'testimonials',
            'faqs'
        ));
    }
}
