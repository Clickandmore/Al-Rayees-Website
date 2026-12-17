<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;
use Symfony\Component\HttpFoundation\Response;

/**
 * يعطي كل لغة غير افتراضية سابقة مسار خاصة بها: ‎/en/about-us‎ هي الصفحة
 * الإنجليزية، و‎/about-us‎ هي العربية.
 *
 * مُسجَّل في الطبقة العامة (GLOBAL)، أي قبل التوجيه. حين يبدأ الرابط بسابقة
 * لغة تُنزع السابقة ويُعاد بناء الطلب بالمسار المجرّد، فيطابقه جدول المسارات
 * العادي ويبقى كل ما يُبنى على مسار الطلب (request()->path()، routeIs()،
 * seoPath()، ...) يعمل دون تعديل. تُمرَّر اللغة عبر خاصية طلب يقرأها SetLocale.
 *
 * السابقة تُعاد إلى كل رابط مُولَّد عبر URL::formatPathUsing()‎ (انظر
 * AppServiceProvider)، فتبقى route()/url()/redirect() بلغة الصفحة الحالية دون
 * لمس أي موضع استدعاء.
 *
 * كما يتقاعد العنونة القديمة ‎?lang=xx‎ بتحويل دائم، فتنتقل الروابط المفهرسة
 * تحتها إلى صيغة المسار بدل أن تُعطي 404.
 */
class LocalePathPrefix
{
    public const ATTRIBUTE = 'locale.from_path';

    /**
     * @param  Closure(Request): (Response)  $next
     * @return Response
     */
    public function handle(Request $request, Closure $next)
    {
        $supported = array_keys(config('app.supported_locales', []));
        $default = config('seo.default_locale', 'ar');

        // العمل على الـ URI الخام: هو ما تشتق منه Symfony المسار، ويحافظ على
        // ترميز النسبة المئوية (روابط المقالات العربية) كما أُرسل تمامًا.
        [$path, $query] = array_pad(explode('?', $request->getRequestUri(), 2), 2, null);

        $base = $request->getBaseUrl();

        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }

        $path = $path === '' ? '/' : $path;

        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            $lang = $request->query('lang');
            if (is_string($lang) && in_array($lang, $supported, true)) {
                $params = $request->query();
                unset($params['lang']);
                $barePath = seoStripLocalePrefix($path);
                $prefix = seoLocalePrefix($lang);
                $target = $prefix.($barePath === '/' && $prefix !== '' ? '' : $barePath);

                return redirect()->to($this->absolute($request, $base.$target, empty($params) ? null : http_build_query($params)), 301);
            }
        }

        foreach ($supported as $locale) {
            $prefix = '/'.$locale;

            if ($path !== $prefix && ! str_starts_with($path, $prefix.'/')) {
                continue;
            }

            $rest = substr($path, strlen($prefix));
            $rest = ($rest === '' || $rest === false) ? '/' : $rest;

            // ‎/ar/...‎ ليس عنوانًا: اللغة الافتراضية تعيش على الرابط المجرّد.
            if ($locale === $default) {
                return redirect()->to($this->absolute($request, $base.$rest, $query), 301);
            }

            $server = $request->server->all();
            $server['REQUEST_URI'] = $base.$rest.($query !== null ? '?'.$query : '');
            unset($server['ORIG_PATH_INFO']);

            $localized = $request->duplicate(null, null, null, null, null, $server);
            $localized->attributes->set(self::ATTRIBUTE, $locale);

            // إبقاء الحاوية والـ facades ومولّد الروابط على الطلب الذي سيراه
            // الراوتر فعليًا.
            app()->instance('request', $localized);
            Facade::clearResolvedInstance('request');

            // Kernel::terminate()‎ ما زال يمسك الكائن الأصلي؛ دعه يجد المسار
            // المطابَق هناك أيضًا.
            $request->setRouteResolver(fn () => $localized->route());

            return $next($localized);
        }

        return $next($request);
    }

    private function absolute(Request $request, string $path, ?string $query): string
    {
        return $request->getSchemeAndHttpHost()
            .($path === '' ? '/' : $path)
            .($query !== null && $query !== '' ? '?'.$query : '');
    }
}
