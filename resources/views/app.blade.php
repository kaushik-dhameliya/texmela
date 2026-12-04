<!doctype html>
<html lang="en">

<head>
    @php
        $seoData = $seo ?? [];
        $routeDesign = request()->route('design');
        $seoDesign = $routeDesign instanceof \App\Models\Design ? $routeDesign : null;
        $seoSiteTitle = 'TexMela | Digital Embroidery & Textile Design Marketplace';
        $seoTitle = $seoData['title'] ?? $seoSiteTitle;
        $seoDescription = $seoData['description'] ?? 'Buy and sell digital embroidery designs for kurtis, sarees, lehengas, jacquard and ethnic wear. Discover machine-ready textile designs on TexMela.';
        $seoCanonical = $seoData['canonical'] ?? url()->current();
        $seoRobots = $seoData['robots'] ?? 'index, follow';
        $seoType = $seoData['type'] ?? 'website';
        $seoImage = $seoData['image'] ?? asset('image/logo.png');

        if ($seoDesign && ! array_key_exists('title', $seoData)) {
            $seoCategory = $seoDesign->category?->name ?: 'Digital embroidery design';
            $seoTitle = $seoDesign->title.' – '.$seoCategory.' | TexMela';
            $seoDescription = trim((string) preg_replace('/\s+/', ' ', strip_tags((string) ($seoDesign->description ?: ''))));
            $seoDescription = $seoDescription !== ''
                ? \Illuminate\Support\Str::limit($seoDescription, 157)
                : 'Download '.$seoCategory.' “'.$seoDesign->title.'” with machine-ready embroidery files on TexMela.';
            $seoType = 'product';

            if ($seoDesign->cover_image) {
                $seoImage = filter_var($seoDesign->cover_image, FILTER_VALIDATE_URL)
                    ? $seoDesign->cover_image
                    : asset(str_starts_with($seoDesign->cover_image, 'storage/')
                        ? $seoDesign->cover_image
                        : 'storage/'.$seoDesign->cover_image);
            }
        }
    @endphp
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/png" href="{{ asset('image/favicon.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('image/favicon.png') }}" />
    <meta name="application-name" content="TexMela" />
    <meta name="theme-color" content="#0e7067" />
    <meta name="description" content="{{ $seoDescription }}" />
    <meta name="robots" content="{{ $seoRobots }}" />
    <meta property="og:site_name" content="TexMela" />
    <meta property="og:type" content="{{ $seoType }}" />
    <meta property="og:title" content="{{ $seoTitle }}" />
    <meta property="og:description"
        content="{{ $seoDescription }}" />
    <meta property="og:url" content="{{ $seoCanonical }}" />
    <meta property="og:image" content="{{ $seoImage }}" />
    <meta property="og:image:alt" content="{{ $seoTitle }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $seoTitle }}" />
    <meta name="twitter:description"
        content="{{ $seoDescription }}" />
    <meta name="twitter:image" content="{{ $seoImage }}" />
    <meta name="twitter:image:alt" content="{{ $seoTitle }}" />
    <link rel="canonical" href="{{ $seoCanonical }}" />
    <title>{{ $seoTitle }}</title>
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-K8KHMWXV"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>

<body>
    @inertia
</body>

</html>
