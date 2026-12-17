<?php

use Illuminate\Support\Str;

if (! function_exists('seoBaseUrl')) {
    /** أصل الموقع العام بدون شرطة في النهاية. */
    function seoBaseUrl(): string
    {
        $base = trim((string) config('seo.canonical_base', ''));

        return rtrim($base !== '' ? $base : (string) config('app.url'), '/');
    }
}

if (! function_exists('seoLocalePrefix')) {
    /** '/en' للإنجليزية، و'' للغة الافتراضية (التي تعيش على الرابط المجرّد). */
    function seoLocalePrefix(?string $locale): string
    {
        if ($locale === null || $locale === config('seo.default_locale', 'ar')) {
            return '';
        }

        if (! array_key_exists($locale, config('app.supported_locales', []))) {
            return '';
        }

        return '/'.$locale;
    }
}

if (! function_exists('seoStripLocalePrefix')) {
    /** '/en/companies/x' ← '/companies/x'، و'/en' ← '/'. */
    function seoStripLocalePrefix(string $path): string
    {
        $path = '/'.ltrim($path, '/');

        foreach (array_keys(config('app.supported_locales', [])) as $locale) {
            $prefix = '/'.$locale;

            if ($path === $prefix) {
                return '/';
            }

            if (Str::startsWith($path, $prefix.'/')) {
                return substr($path, strlen($prefix));
            }
        }

        return $path;
    }
}

if (! function_exists('seoPath')) {
    /** المسار المُطبَّع للطلب الحالي (بلا سابقة لغة). */
    function seoPath(): string
    {
        $path = trim(request()->path(), '/');

        return $path === '' ? '/' : '/'.$path;
    }
}

if (! function_exists('seoUrl')) {
    /** الرابط المطلق لمسارٍ ما بلغة معيّنة (canonical / hreflang). */
    function seoUrl(string $path = '/', ?string $locale = null): string
    {
        $path = seoStripLocalePrefix('/'.trim($path, '/'));
        $prefix = seoLocalePrefix($locale);

        if ($path === '/') {
            return seoBaseUrl().($prefix === '' ? '/' : $prefix);
        }

        return seoBaseUrl().$prefix.$path;
    }
}

if (! function_exists('localeSwitchUrl')) {
    /** الصفحة الحالية بلغة أخرى، كرابط نسبي من الجذر لمبدّل اللغة. */
    function localeSwitchUrl(string $locale): string
    {
        $path = seoPath();
        $prefix = seoLocalePrefix($locale);
        $url = $prefix.($path === '/' ? ($prefix === '' ? '/' : '') : $path);

        $query = request()->query();
        unset($query['lang']);

        return request()->getBaseUrl().$url.(empty($query) ? '' : '?'.http_build_query($query));
    }
}

if (! function_exists('arrowPath')) {
    /**
     * مسار أيقونة السهم "إلى الأمام": يشير يسارًا في العربية ويمينًا في
     * الإنجليزية. يُستخدم داخل <svg> في الأزرار.
     */
    function arrowPath(): string
    {
        return data_get(config('app.supported_locales'), app()->getLocale().'.dir', 'rtl') === 'ltr'
            ? '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>'
            : '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>';
    }
}
