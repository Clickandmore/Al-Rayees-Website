@extends('site.layouts.app')

@section('title', __('site.home.meta.title'))
@section('meta_description', __('site.home.meta.description'))

@section('content')
    @include('site.pages.partials.home.intro')
    @include('site.pages.partials.home.hero')
    @include('site.pages.partials.home.stats')
    @include('site.pages.partials.home.companies')
    @include('site.pages.partials.home.about')
    @include('site.pages.partials.home.presence')
    @include('site.pages.partials.home.cta')
@endsection

@section('js')
    <script src="{{ asset('site/assets/js/motion.js?v=1.3') }}"></script>
@endsection
