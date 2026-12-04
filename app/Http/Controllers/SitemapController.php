<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Blog;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    
    public function index()
    {
       
        $xml = Cache::remember('sitemap_xml_v1', 60 * 60, function () {

            $urls = [];

            // ===================== Static Pages =====================
            $staticRoutes = [
                ['name' => 'index',           'priority' => '1.0', 'changefreq' => 'daily'],
                ['name' => 'all.courses',     'priority' => '0.9', 'changefreq' => 'daily'],
                ['name' => 'free.courses',    'priority' => '0.8', 'changefreq' => 'daily'],
                ['name' => 'ebook',           'priority' => '0.9', 'changefreq' => 'daily'],
                ['name' => 'shop',            'priority' => '0.9', 'changefreq' => 'daily'],
                ['name' => 'products',        'priority' => '0.8', 'changefreq' => 'daily'],
                ['name' => 'all-blogs',       'priority' => '0.7', 'changefreq' => 'daily'],
                ['name' => 'brands',          'priority' => '0.5', 'changefreq' => 'weekly'],
                ['name' => 'showrooms',       'priority' => '0.5', 'changefreq' => 'weekly'],
                ['name' => 'about',           'priority' => '0.5', 'changefreq' => 'monthly'],
                ['name' => 'sellers',         'priority' => '0.5', 'changefreq' => 'weekly'],
                ['name' => 'reviews',         'priority' => '0.4', 'changefreq' => 'weekly'],
                ['name' => 'contacts',        'priority' => '0.4', 'changefreq' => 'monthly'],
                ['name' => 'how.to.buy',      'priority' => '0.3', 'changefreq' => 'monthly'],
                ['name' => 'delivery-policy', 'priority' => '0.3', 'changefreq' => 'monthly'],
                ['name' => 'return-policy',   'priority' => '0.3', 'changefreq' => 'monthly'],
                ['name' => 'refund-policy',   'priority' => '0.3', 'changefreq' => 'monthly'],
                ['name' => 'warranty-policy', 'priority' => '0.3', 'changefreq' => 'monthly'],
                ['name' => 'privacy-policy',  'priority' => '0.3', 'changefreq' => 'monthly'],
            ];

            foreach ($staticRoutes as $r) {
                if (!\Illuminate\Support\Facades\Route::has($r['name'])) continue;

                $urls[] = [
                    'url'        => route($r['name']),
                    'lastmod'    => now()->toAtomString(),
                    'priority'   => $r['priority'],
                    'changefreq' => $r['changefreq'],
                ];
            }

            // ===================== Products (Shop / Ebook / Course) =====================
            // type অনুযায়ী route আলাদা: course -> course.single, shop/ebook -> product.single
            Product::where('status', 1)
                ->whereNotNull('slug')
                ->select('slug', 'updated_at', 'type')
                ->orderBy('updated_at', 'desc')
                ->chunk(200, function ($products) use (&$urls) {
                    foreach ($products as $product) {

                        $routeName = $product->type === 'course' ? 'course.single' : 'product.single';

                        if (!\Illuminate\Support\Facades\Route::has($routeName)) continue;

                        $urls[] = [
                            'url'        => route($routeName, $product->slug),
                            'lastmod'    => optional($product->updated_at)->toAtomString() ?? now()->toAtomString(),
                            'priority'   => '0.8',
                            'changefreq' => 'weekly',
                        ];
                    }
                });

            // ===================== Categories (Shop / Course / Preparation / Ebook) =====================
            Category::where('status', 1)
                ->whereNotNull('slug')
                ->select('slug', 'updated_at')
                ->chunk(200, function ($categories) use (&$urls) {
                    foreach ($categories as $category) {
                        $urls[] = [
                            'url'        => route('categories', $category->slug),
                            'lastmod'    => optional($category->updated_at)->toAtomString() ?? now()->toAtomString(),
                            'priority'   => '0.6',
                            'changefreq' => 'weekly',
                        ];
                    }
                });

            // ===================== Blogs =====================
            Blog::where('status', 1)
                ->whereNotNull('slug')
                ->select('slug', 'updated_at')
                ->chunk(200, function ($blogs) use (&$urls) {
                    foreach ($blogs as $blog) {
                        $urls[] = [
                            'url'        => route('blogs-single', $blog->slug),
                            'lastmod'    => optional($blog->updated_at)->toAtomString() ?? now()->toAtomString(),
                            'priority'   => '0.6',
                            'changefreq' => 'weekly',
                        ];
                    }
                });

            // ===================== Build XML =====================
            $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            foreach ($urls as $item) {
                $xml .= "  <url>\n";
                $xml .= "    <loc>" . htmlspecialchars($item['url'], ENT_QUOTES) . "</loc>\n";
                $xml .= "    <lastmod>" . $item['lastmod'] . "</lastmod>\n";
                $xml .= "    <changefreq>" . $item['changefreq'] . "</changefreq>\n";
                $xml .= "    <priority>" . $item['priority'] . "</priority>\n";
                $xml .= "  </url>\n";
            }

            $xml .= '</urlset>';

            return $xml;
        });

        return response($xml, 200)->header('Content-Type', 'text/xml; charset=UTF-8');
    }
}