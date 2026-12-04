<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Setting;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /**
     * Generate dynamic XML Sitemap
     */
    public function sitemap(): Response
    {
        $baseUrl = url('/');

        $pages = [
            ['url' => $baseUrl . '/', 'changefreq' => 'daily', 'priority' => '1.0'],
            ['url' => $baseUrl . '/menu', 'changefreq' => 'daily', 'priority' => '0.9'],
            ['url' => $baseUrl . '/about', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['url' => $baseUrl . '/contact', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['url' => $baseUrl . '/review', 'changefreq' => 'weekly', 'priority' => '0.6'],
        ];

        // Add menu categories
        $categories = Category::where('is_active', true)->get();
        foreach ($categories as $cat) {
            $pages[] = [
                'url' => $baseUrl . '/menu?category=' . $cat->slug,
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($pages as $p) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($p['url']) . "</loc>\n";
            $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
            $xml .= "    <changefreq>" . $p['changefreq'] . "</changefreq>\n";
            $xml .= "    <priority>" . $p['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    /**
     * Generate robots.txt
     */
    public function robots(): Response
    {
        $sitemapUrl = url('/sitemap.xml');
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /admin-login\n";
        $content .= "Disallow: /payment/\n\n";
        $content .= "Sitemap: {$sitemapUrl}\n";

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}

