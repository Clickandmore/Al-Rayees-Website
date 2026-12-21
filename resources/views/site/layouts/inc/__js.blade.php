{{-- عناوين الصفحات التي يحتاجها base.js (قائمة الأنشطة، بطاقات الشركات، روابط الفوتر) --}}
@php
    $arRoutes = ['home' => route('home')];
    foreach (array_keys(config('companies', [])) as $companySlug) {
        $arRoutes[$companySlug] = route('company', $companySlug);
    }
@endphp
<script>
    window.AR_ROUTES = @json($arRoutes);
</script>
<script src="{{ asset('site/assets/js/base.js?v=1.2') }}"></script>
<script src="{{ asset('site/assets/js/vendor/gsap.min.js') }}"></script>
<script src="{{ asset('site/assets/js/vendor/ScrollTrigger.min.js') }}"></script>
