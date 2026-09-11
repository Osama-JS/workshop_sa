<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $query = Portfolio::where('is_active', true)->with(['service', 'attachments']);

        if ($request->filled('service')) {
            $serviceSlug = $request->service;
            $query->whereHas('service', function ($q) use ($serviceSlug) {
                $q->where('slug', $serviceSlug);
            });
        }

        $allActivePortfolios = $query->orderBy('sort_order')->latest()->get();
        $portfolios = $query->paginate(12)->withQueryString();
        $services = Service::where('is_active', true)->get();
        $portfolioDisplayMode = \App\Models\Setting::get('portfolio_display_mode', 'gallery_only');

        // Extract individual photos from all active projects
        $galleryPhotos = collect();
        foreach ($allActivePortfolios as $portfolio) {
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

        // Shuffle randomly for dynamic gallery display
        $galleryPhotos = $galleryPhotos->shuffle();

        return view('frontend.portfolio.index', compact(
            'portfolios',
            'services',
            'portfolioDisplayMode',
            'allActivePortfolios',
            'galleryPhotos'
        ));
    }

    public function show($slug)
    {
        $portfolio = Portfolio::where('slug', $slug)
            ->where('is_active', true)
            ->with(['service', 'attachments'])
            ->firstOrFail();

        $relatedPortfolios = Portfolio::where('is_active', true)
            ->where('id', '!=', $portfolio->id)
            ->when($portfolio->service_id, function ($q) use ($portfolio) {
                $q->where('service_id', $portfolio->service_id);
            })
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.portfolio.show', compact('portfolio', 'relatedPortfolios'));
    }
}
