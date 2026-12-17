<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="description" content="@yield('meta_description', __('site.home.meta.description'))">

{{-- رابط واحد لكل لغة: canonical للصفحة الحالية و hreflang لكل اللغات --}}
<link rel="canonical" href="{{ seoUrl(seoPath(), $currentLocale) }}">
@foreach (array_keys(config('app.supported_locales', [])) as $hrefLocale)
<link rel="alternate" hreflang="{{ $hrefLocale }}" href="{{ seoUrl(seoPath(), $hrefLocale) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ seoUrl(seoPath(), config('seo.default_locale', 'ar')) }}">
