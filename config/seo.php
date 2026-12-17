<?php

return [

    /*
    | النطاق العام المستخدم في <link rel="canonical"> وبدائل hreflang.
    */

    'canonical_base' => env('SEO_CANONICAL_BASE', env('APP_URL', 'http://localhost')),

    /*
    | اللغة التي تُقدَّم على الرابط المجرّد؛ كل لغة أخرى تُعنون تحت سابقة
    | مسارها (‎/en/companies/charcoal‎).
    */

    'default_locale' => env('SEO_DEFAULT_LOCALE', 'ar'),

    /*
    | المقاطع الأولى من المسار التي لا تأخذ سابقة ‎/en‎ عند توليد رابط إليها.
    */

    'unprefixed_paths' => ['robots.txt', 'build', 'site', 'storage', 'vendor'],

];
