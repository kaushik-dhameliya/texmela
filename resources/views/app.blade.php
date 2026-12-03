<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" type="image/png" href="{{ asset('image/favicon.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('image/favicon.png') }}" />
    <meta name="application-name" content="TexMela" />
    <meta name="theme-color" content="#0e7067" />
    <meta name="description"
        content="Buy and sell digital embroidery, Kurti, Saree, Lehenga and Jacquard textile designs." />
    <meta name="robots" content="index, follow" />
    <meta property="og:site_name" content="TexMela" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="TexMela | Digital Embroidery &amp; Textile Design Marketplace" />
    <meta property="og:description"
        content="Buy and sell digital embroidery, Kurti, Saree, Lehenga and Jacquard textile designs." />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="TexMela | Digital Embroidery &amp; Textile Design Marketplace" />
    <meta name="twitter:description"
        content="Buy and sell digital embroidery, Kurti, Saree, Lehenga and Jacquard textile designs." />
    <link rel="canonical" href="{{ url()->current() }}" />
    <title>TexMela | Digital Embroidery &amp; Textile Design Marketplace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>

<body>
    @inertia
</body>

</html>
