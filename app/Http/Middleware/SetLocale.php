<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @return Response
     */
    public function handle(Request $request, Closure $next)
    {
        $supportedLocales = array_keys(config('app.supported_locales', []));
        $defaultLocale = config('seo.default_locale', config('app.locale'));
        $fallbackLocale = config('app.fallback_locale', $defaultLocale);

        // اللغة جزء من العنوان (LocalePathPrefix): ‎/en/...‎ إنجليزية، والمسار
        // المجرّد هو اللغة الافتراضية. رابط واحد، لغة واحدة — وهو ما يعتمد
        // عليه hreflang والسايت ماب.
        $locale = $request->attributes->get(LocalePathPrefix::ATTRIBUTE);

        if (is_string($locale) && in_array($locale, $supportedLocales, true)) {
            if ($request->hasSession() && $request->session()->get('locale') !== $locale) {
                $request->session()->put('locale', $locale);
            }
        } elseif ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            // تحميل صفحة على رابط بلا سابقة هو دائمًا اللغة الافتراضية مهما
            // اختار الزائر سابقًا — وإلا لعاد العنوان الواحد يقدّم لغتين.
            $locale = $defaultLocale;
        } else {
            // إرسال نموذج أو نداء AJAX يكتب مسارًا مجرّدًا يجب أن يُجيب بلغة
            // الصفحة التي أُرسل منها.
            $locale = $request->hasSession()
                ? $request->session()->get('locale', $defaultLocale)
                : $defaultLocale;
        }

        if (! in_array($locale, $supportedLocales, true)) {
            $locale = in_array($fallbackLocale, $supportedLocales, true) ? $fallbackLocale : $defaultLocale;
        }

        app()->setLocale($locale);

        if ($request->hasSession()) {
            $request->session()->put('locale', $locale);
        }

        return $next($request);
    }
}
