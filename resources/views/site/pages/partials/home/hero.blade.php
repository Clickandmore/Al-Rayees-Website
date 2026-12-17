<header class="hero" id="top">
  <img class="hero-bg" src="{{ asset('site/assets/img/hero-skyscraper.jpg') }}" alt="" width="2200" height="1233" fetchpriority="high">
  <img class="hero-bg mirror" aria-hidden="true" src="{{ asset('site/assets/img/hero-skyscraper.jpg') }}" alt="" width="2200" height="1233">
  <span class="hero-fade" aria-hidden="true"></span>
  <span class="hero-grad" aria-hidden="true"></span>
  <div class="wrap">
    <div class="hero-mark" aria-hidden="true">
      <svg viewBox="0 0 298.545 298.545"><polygon points="149.27,0.49 298.055,149.27 149.27,298.055 0.49,149.27" style="stroke-opacity:0.32"/><polygon points="149.27,20.13 278.415,149.27 149.27,278.415 20.13,149.27" style="stroke-opacity:0.15"/><polygon points="149.27,0.49 298.055,149.27 149.27,298.055 0.49,149.27" style="stroke-opacity:0.73"/><polygon points="149.27,20.13 278.415,149.27 149.27,278.415 20.13,149.27" style="stroke-opacity:0.43"/></svg>
      <img src="{{ asset('site/assets/svg/logo-gold.svg') }}" alt="" width="95" height="168">
    </div>
    <div class="hero-content">
      <h1>{!! __('site.home.hero.h1') !!}</h1>
      <p class="hero-sub">{!! __('site.home.hero.hero_sub') !!}</p>
      <p class="hero-lead">{!! __('site.home.hero.hero_lead') !!}</p>
      <div class="hero-actions">
        <a class="btn-gold wide" href="#companies">{!! __('site.home.hero.btn_gold') !!}</a>
        <a class="btn-ghost" href="#about">{!! __('site.home.hero.btn_ghost') !!}</a>
      </div>
    </div>
  </div>
</header>

<!-- 02 · STATS -->
