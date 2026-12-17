<!doctype html>
<html lang="{{ str_replace('_', '-', $currentLocale) }}" dir="{{ $direction }}">

<head>
    @include('site.layouts.inc.__meta')

    <title>@yield('title', __('site.home.meta.title'))</title>

    @include('site.layouts.inc.__css')

    @yield('css')

    {{-- الصفحات الإنجليزية: يعكس كل ما وُضع يدويًا للعربية. آخر ورقة أنماط لتتجاوز ما قبلها --}}
    @if ($direction === 'ltr')
        <link rel="stylesheet" href="{{ asset('site/assets/css/ltr.css?v=1.0') }}">
    @endif

    {{-- يخفي محتوى الهيرو قبل بدء الحركة فقط حين تكون الحركة مسموحة --}}
    <script>if(!matchMedia("(prefers-reduced-motion: reduce)").matches)document.documentElement.classList.add("m-pre")</script>
</head>

<body @yield('body_attrs')>

<div id="site">

@include('site.layouts.parts.header')

@yield('content')

@include('site.layouts.parts.footer')
</div>

@include('site.layouts.inc.__js')

@yield('js')
</body>

</html>
