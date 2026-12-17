<nav class="nav" id="nav" aria-label="{!! __('layout.header.nav.aria') !!}">
  <div class="nav-wrap">
    <a class="brand" href="{{ $isHome ? '#top' : $homeUrl }}" aria-label="{!! __('layout.header.nav.aria_2') !!}">
      <img src="{{ asset('site/assets/svg/logo-mark-nav.svg') }}" alt="" width="25" height="44">
      <span class="wordmark"><b>{!! __('layout.header.nav.b') !!}</b><span>{!! __('layout.header.nav.span') !!}</span></span>
    </a>
    <div class="links">
      <a class="nl{{ $isHome ? ' is-active' : '' }}" href="{{ $isHome ? '#top' : $homeUrl }}"><span class="lbl">{!! __('layout.header.nav.lbl') !!}</span><i></i></a>
      <a class="nl" href="{{ $homeHash }}#about"><span class="lbl">{!! __('layout.header.nav.lbl_2') !!}</span><i></i></a>
      <a class="nl{{ $isHome ? '' : ' is-active' }}" href="{{ $homeHash }}#companies"@if (! $isHome) aria-current="true"@endif><span class="lbl">{!! __('layout.header.nav.lbl_3') !!} <svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></span><i></i></a>
      <a class="nl" href="{{ $homeHash }}#presence"><span class="lbl">{!! __('layout.header.nav.lbl_4') !!}</span><i></i></a>
    </div>
    <div class="actions">
      <a class="btn-nav" href="{{ $isHome ? '#contact' : '#inquiry' }}">{!! __('layout.header.nav.btn_nav') !!}</a>
      <a class="lang" href="{{ localeSwitchUrl($altLocale) }}" lang="{{ $altLocale }}" hreflang="{{ $altLocale }}" aria-label="{{ $altNative }}">{{ strtoupper($altLocale) }}</a>
      <button class="menu-btn" id="menuBtn" type="button" aria-expanded="false" aria-controls="menuPanel" aria-label="{!! __('layout.header.nav.aria_3') !!}"><svg class="ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg></button>
    </div>
  </div>
  <div class="menu-panel" id="menuPanel">
    <a href="{{ $isHome ? '#top' : $homeUrl }}">{!! __('layout.header.nav.lbl') !!}</a><a href="{{ $homeHash }}#about">{!! __('layout.header.nav.lbl_2') !!}</a><a href="{{ $homeHash }}#companies">{!! __('layout.header.nav.lbl_3') !!}</a><a href="{{ $homeHash }}#presence">{!! __('layout.header.nav.lbl_4') !!}</a>
    <a class="btn-nav" href="{{ $isHome ? '#contact' : '#inquiry' }}">{!! __('layout.header.nav.btn_nav') !!}</a>
  </div>
</nav>
