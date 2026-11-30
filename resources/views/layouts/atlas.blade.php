<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="description" content="Interactive map of a Notion workspace — zoom from the whole workspace down to individual blocks.">
    <link rel="canonical" href="{{ config('atlas.url') }}">
    <title>{{ $pageTitle }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/atlas.css') }}?v={{ @filemtime(public_path('css/atlas.css')) ?: 1 }}">
    {{-- Google Analytics: the notionproviders.com GA4 web stream --}}
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-LTB4L7RLB3"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-LTB4L7RLB3');
        // tool_use: once per visit, on the first interaction with the map.
        (function () {
            var sent = false;
            function use() {
                if (sent) return;
                sent = true;
                gtag('event', 'tool_use', { tool_name: 'atlas' });
            }
            ['pointerdown', 'wheel', 'keydown'].forEach(function (type) {
                document.addEventListener(type, use, { capture: true, passive: true });
            });
        })();
    </script>
    @stack('head')
</head>
<body>
    @yield('content')
    @stack('scripts')
</body>
</html>
