{{-- Alexandria مستضاف محليًا (SIL OFL). يُحمَّل مسبقًا الوجه الذي تحتاجه لغة الصفحة --}}
<link rel="preload" href="{{ asset('site/assets/fonts/alexandria-' . ($direction === 'ltr' ? 'latin' : 'arabic') . '.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('site/assets/fonts/alexandria.css') }}">

{{-- نظام التصميم: الألوان والخطوط والمسافات كلها في site.css؛ motion.css لحالات الحركة --}}
<link rel="stylesheet" href="{{ asset('site/assets/css/site.css?v=1.0') }}">
<link rel="stylesheet" href="{{ asset('site/assets/css/motion.css?v=1.0') }}">
