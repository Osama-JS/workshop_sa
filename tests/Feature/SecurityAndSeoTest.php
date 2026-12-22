<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAndSeoTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_dynamic_sitemap_xml_generation(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"', false);
        $response->assertSee('xmlns:xhtml="http://www.w3.org/1999/xhtml"', false);
        $response->assertSee('hreflang="ar"', false);
        $response->assertSee('hreflang="en"', false);
        $response->assertSee('<loc>', false);
        $response->assertSee('/services', false);
        $response->assertSee('/portfolio', false);
    }

    public function test_dynamic_robots_txt_generation(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('User-agent: *');
        $response->assertSee('Disallow: /admin/');
        $response->assertSee('Sitemap:');
    }

    public function test_homepage_contains_opengraph_and_schema_markup(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('og:title', false);
        $response->assertSee('og:description', false);
        $response->assertSee('twitter:card', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('HomeAndConstructionBusiness', false);
        $response->assertSee('FAQPage', false);
        $response->assertSee('hreflang="ar"', false);
        $response->assertSee('hreflang="en"', false);
        $response->assertDontSee('بوابة الإدارة', false);
        $response->assertSee(\App\Models\Setting::get('seo_meta_title_ar'));
    }

    public function test_english_route_sets_locale_and_renders(): void
    {
        $response = $this->get('/en');
        $response->assertStatus(200);
        $response->assertSee('lang="en"', false);
        $response->assertSee('dir="ltr"', false);
    }

    public function test_service_page_has_service_schema_and_301_redirect(): void
    {
        $service = \App\Models\Service::first();
        \App\Models\SlugRedirect::record('service', 'old-wrong-slug', $service->slug, 301);

        $redirect = $this->get('/services/old-wrong-slug');
        $redirect->assertStatus(301);
        $redirect->assertRedirect(route('services.show', $service->slug));

        $page = $this->get('/services/' . $service->slug);
        $page->assertStatus(200);
        $page->assertSee('"@type":"Service"', false);
    }

    public function test_admin_can_generate_and_download_sitemap(): void
    {
        $admin = \App\Models\User::first();

        $gen = $this->actingAs($admin)->post(route('admin.settings.sitemap.generate'));
        $gen->assertRedirect();
        $this->assertFileExists(public_path('sitemap.xml'));

        $dl = $this->actingAs($admin)->get(route('admin.settings.sitemap.download'));
        $dl->assertStatus(200);
        $dl->assertDownload('sitemap.xml');
    }

    public function test_contact_page_uses_dynamic_contact_settings(): void
    {
        \App\Models\Setting::set('contact_phone', '+966 55 999 8888', 'contact');
        \App\Models\Setting::set('contact_email', 'hello@myworkshop.sa', 'contact');

        $response = $this->get('/contact');
        $response->assertStatus(200);
        $response->assertSee('+966 55 999 8888');
        $response->assertSee('hello@myworkshop.sa');
        $response->assertDontSee('+966 50 000 0000');
    }
}
