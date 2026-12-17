@extends('site.layouts.app')

@section('title', __('site.' . $slug . '.meta.title'))
@section('meta_description', __('site.' . $slug . '.meta.description'))

{{-- ألوان الشركة تُضبط على <body> فيقرؤها company.css --}}
@section('body_attrs') data-company="{{ $slug }}" style="{{ $company['style'] }}" @endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('site/assets/css/company.css?v=1.0') }}">
@endsection

@section('content')
    @include('site.pages.companies.' . $slug)
@endsection

@section('js')
    <script src="{{ asset('site/assets/js/company.js?v=1.0') }}"></script>
@endsection
