<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // LocalePathPrefix ينزع سابقة اللغة قبل التوجيه؛ هنا تُعاد إلى كل رابط
        // مُولَّد (route()/url()) فتبقى الروابط بلغة الصفحة الحالية. الأصول غير
        // متأثرة (asset() لا تمرّ بهذا المُنسّق).
        URL::formatPathUsing(function (string $path) {
            $prefix = seoLocalePrefix(app()->getLocale());

            if ($prefix === '' || $path === $prefix || str_starts_with($path, $prefix.'/')) {
                return $path;
            }

            $firstSegment = strtok(ltrim($path, '/'), '/');

            if ($firstSegment !== false && in_array($firstSegment, config('seo.unprefixed_paths', []), true)) {
                return $path;
            }

            return $path === '/' ? $prefix : $prefix.$path;
        });

        // متغيّرات يحتاجها الهيدر والفوتر في كل صفحة.
        View::composer('site.*', function ($view) {
            $locale = app()->getLocale();
            $locales = config('app.supported_locales', []);
            $altLocale = collect(array_keys($locales))->first(fn ($l) => $l !== $locale, $locale);
            $isHome = request()->routeIs('home');

            $view->with([
                'currentLocale' => $locale,
                'direction' => data_get($locales, $locale.'.dir', 'rtl'),
                'altLocale' => $altLocale,
                'altNative' => data_get($locales, $altLocale.'.native', strtoupper($altLocale)),
                'isHome' => $isHome,
                'homeUrl' => route('home'),
                // روابط أقسام الرئيسية: "#about" داخل الرئيسية، ورابط الرئيسية + "#about" خارجها.
                'homeHash' => $isHome ? '' : route('home'),
            ]);
        });
    }
}
