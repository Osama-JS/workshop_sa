<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Setting;
use App\Models\SlugRedirect;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        return view('frontend.services.index', compact('services'));
    }

    public function show($slug)
    {
        $service = Service::where('slug', $slug)->where('is_active', true)->first();

        if (!$service) {
            $redirect = SlugRedirect::where('entity_type', 'service')
                ->where('old_slug', $slug)
                ->first();
            if ($redirect) {
                return redirect()->to(localized_route('services.show', $redirect->new_slug), $redirect->status_code ?: 301);
            }
            abort(404);
        }
        
        // Get all active portfolios related to this specific service
        $relatedPortfolios = Portfolio::where('service_id', $service->id)
            ->where('is_active', true)
            ->with(['attachments', 'service'])
            ->latest()
            ->get();

        // Extract individual photos from all related projects
        $galleryPhotos = collect();
        foreach ($relatedPortfolios as $portfolio) {
            if ($portfolio->main_image) {
                $galleryPhotos->push([
                    'portfolio_id'  => $portfolio->id,
                    'project_title' => $portfolio->title,
                    'image_url'     => $portfolio->main_image_url,
                    'slug'          => $portfolio->slug,
                ]);
            }
            foreach ($portfolio->images as $attachment) {
                $imgUrl = $attachment->url;
                if ($imgUrl !== $portfolio->main_image_url) {
                    $galleryPhotos->push([
                        'portfolio_id'  => $portfolio->id,
                        'project_title' => $portfolio->title,
                        'image_url'     => $imgUrl,
                        'slug'          => $portfolio->slug,
                    ]);
                }
            }
        }

        // 10 random photos from projects linked to this service
        $serviceGalleryPhotos = $galleryPhotos->shuffle()->take(10);

        $allServices = Service::where('is_active', true)->where('id', '!=', $service->id)->orderBy('sort_order')->get();
        $portfolioDisplayMode = Setting::get('portfolio_display_mode', 'gallery_only');

        return view('frontend.services.show', compact('service', 'relatedPortfolios', 'serviceGalleryPhotos', 'allServices', 'portfolioDisplayMode'));
    }
}
