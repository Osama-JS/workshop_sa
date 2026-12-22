<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\CustomPage;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public static function buildSitemapXml(): array
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $portfolios = Portfolio::where('is_active', true)->orderBy('sort_order')->get();
        $pages = CustomPage::where('is_active', true)->orderBy('sort_order')->get();

        $latestService = $services->max('updated_at');
        $latestPortfolio = $portfolios->max('updated_at');
        $latestAbout = AboutSection::max('updated_at');
        $latestContact = Setting::where('group', 'contact')->max('updated_at');

        $toIso = fn ($dt): string => ($dt ? Carbon::parse($dt) : now())->toAtomString();

        $homeMax = collect([$latestService, $latestPortfolio, $latestAbout])->filter()->max();

        $dates = [
            'home' => $toIso($homeMax),
            'services' => $toIso($latestService),
            'portfolio' => $toIso($latestPortfolio),
            'about' => $toIso($latestAbout),
            'contact' => $toIso($latestContact),
            'order' => $toIso($latestService),
        ];

        $xml = view('frontend.seo.sitemap', compact('services', 'portfolios', 'pages', 'dates'))->render();

        $urlCount = 6 + $services->count() + $portfolios->count() + $pages->count();

        return [
            'xml' => $xml,
            'count' => $urlCount,
        ];
    }

    public function sitemap(): Response
    {
        $built = self::buildSitemapXml();

        return response($built['xml'], 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $siteUrl = url('/');
        $robots = "User-agent: *\n";
        $robots .= "Disallow: /admin/\n";
        $robots .= "Disallow: /api/\n";
        $robots .= "Allow: /\n\n";
        $robots .= "Sitemap: {$siteUrl}/sitemap.xml\n";

        return response($robots, 200)
            ->header('Content-Type', 'text/plain');
    }
}
