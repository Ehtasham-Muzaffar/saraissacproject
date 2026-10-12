<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate dynamic XML sitemap for Google Search Console and other crawlers.
     */
    public function index(): Response
    {
        $host = request()->getHost();
        $scheme = request()->getScheme() ?: 'https';

        if ($host && !in_array($host, ['localhost', '127.0.0.1'])) {
            $baseUrl = $scheme . '://' . $host;
        } else {
            $configUrl = rtrim(config('app.url', 'https://designbymeenu.com'), '/');
            $baseUrl = ($configUrl === 'http://localhost' || empty($configUrl))
                ? 'https://designbymeenu.com'
                : $configUrl;
        }

        $staticUrls = [
            ['loc' => $baseUrl . '/', 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => $baseUrl . '/shop', 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/about-us', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/contact-us', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/frequently-asked-questions', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => $baseUrl . '/return-exchange-policy', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => $baseUrl . '/shipping-information', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => $baseUrl . '/privacy-policy', 'changefreq' => 'yearly', 'priority' => '0.5'],
            ['loc' => $baseUrl . '/terms-of-service', 'changefreq' => 'yearly', 'priority' => '0.5'],
        ];

        try {
            $categories = Category::where('is_active', true)->select('slug', 'updated_at')->get();
        } catch (\Throwable $e) {
            $categories = collect();
        }

        try {
            $products = Product::where('is_active', true)->select('slug', 'updated_at')->get();
        } catch (\Throwable $e) {
            $products = collect();
        }

        $xml = view('store.sitemap-xml', [
            'baseUrl' => $baseUrl,
            'staticUrls' => $staticUrls,
            'categories' => $categories,
            'products' => $products,
        ])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
