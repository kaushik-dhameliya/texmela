<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Design;
use App\Models\VendorProfile;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [
            ['loc' => url('/')],
            ['loc' => route('designs.index')],
            ['loc' => route('faq.index')],
            ...collect(['terms', 'privacy', 'licensing', 'refund-policy', 'seller-guidelines', 'buyer-guidelines', 'contact'])
                ->map(fn (string $page): array => ['loc' => route('content.page', ['page' => $page])])
                ->all(),
        ];

        Category::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get(['slug', 'updated_at'])
            ->each(function (Category $category) use (&$urls): void {
                $urls[] = [
                    'loc' => route('designs.index', ['category' => $category->slug]),
                    'lastmod' => $category->updated_at?->toAtomString(),
                ];
            });

        Design::query()
            ->where('status', 'approved')
            ->whereHas('files')
            ->whereHas('category', fn ($category) => $category->where('is_active', true))
            ->whereHas('vendor.vendorProfile', fn ($profile) => $profile->where('status', 'approved'))
            ->latest('updated_at')
            ->get(['slug', 'updated_at'])
            ->each(function (Design $design) use (&$urls): void {
                $urls[] = [
                    'loc' => route('designs.show', ['design' => $design->slug]),
                    'lastmod' => $design->updated_at?->toAtomString(),
                ];
            });

        VendorProfile::query()
            ->where('status', 'approved')
            ->latest('updated_at')
            ->get(['slug', 'updated_at'])
            ->each(function (VendorProfile $profile) use (&$urls): void {
                $urls[] = [
                    'loc' => route('vendors.show', ['vendorProfile' => $profile->slug]),
                    'lastmod' => $profile->updated_at?->toAtomString(),
                ];
            });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= "    <url>\n";
            $xml .= '        <loc>'.$this->escapeXml($url['loc'])."</loc>\n";

            if (! empty($url['lastmod'])) {
                $xml .= '        <lastmod>'.$this->escapeXml($url['lastmod'])."</lastmod>\n";
            }

            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    private function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
    }
}
