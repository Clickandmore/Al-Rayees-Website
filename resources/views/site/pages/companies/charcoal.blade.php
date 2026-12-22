

<!-- 01 · COMPANY HERO -->
<header class="cp-hero" id="top">
  <div class="cp-visual">
    <img class="cp-visual-img" src="{{ asset('site/assets/img/charcoal/hero-cubes.jpg') }}" alt="{!! __('site.charcoal.hero.alt') !!}" width="1024" height="1536" fetchpriority="high">
    <span class="cp-visual-shade" aria-hidden="true"></span>
    <img class="cp-index" src="{{ asset('site/assets/svg/index-01.svg') }}" alt="" width="119" height="89">
    <span class="cp-caption"><svg class="ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>{!! __('site.charcoal.hero.text') !!}</span>
  </div>
  <div class="wrap cp-hero-wrap">
    <div class="cp-hero-content">
      <nav class="crumbs" aria-label="{!! __('site.charcoal.crumbs.aria') !!}"><a href="{{ route('home') }}">{!! __('site.charcoal.crumbs.a') !!}</a><span aria-hidden="true">/</span><a href="{{ route('home') }}#companies">{!! __('site.charcoal.crumbs.a_2') !!}</a><span aria-hidden="true">/</span><span aria-current="page">{!! __('site.charcoal.crumbs.span') !!}</span></nav>
      <div class="cp-meta"><span class="cp-pill">{!! __('site.charcoal.crumbs.pill') !!}</span><span class="cp-count" dir="ltr">01 / 07</span></div>
      <h1>{!! __('site.charcoal.crumbs.span') !!}</h1>
      <span class="cp-en" dir="ltr">AL RAYEES CHARCOAL</span>
      <p class="cp-sub">{!! __('site.charcoal.crumbs.sub') !!}</p>
      <p class="cp-lead">{!! __('site.charcoal.crumbs.lead') !!}</p>
      <ul class="cp-checks">
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.charcoal.crumbs.text') !!} <span dir="ltr">8%</span> {!! __('site.charcoal.crumbs.text_2') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.charcoal.crumbs.text') !!} <span dir="ltr">4%</span> {!! __('site.charcoal.crumbs.text_3') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.charcoal.crumbs.text_4') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.charcoal.crumbs.text_5') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.charcoal.crumbs.text_6') !!}</li>
      </ul>
      <div class="cp-actions">
        <a class="btn-acc" href="#inquiry">{!! __('site.charcoal.crumbs.btn_acc') !!}<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! arrowPath() !!}</svg></a>
        <a class="btn-line" href="https://wa.me/962787000180" target="_blank" rel="noopener"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>{!! __('site.charcoal.crumbs.text_7') !!}</a>
      </div>
      <div class="cp-endorse"><img src="{{ asset('site/assets/svg/logo-mark-nav.svg') }}" alt="" width="14" height="25"><span>{!! __('site.charcoal.crumbs.span_2') !!}</span></div>
    </div>
  </div>
</header>

<!-- 02 · FACTS -->
<section class="cp-facts" aria-label="{!! __('site.charcoal.facts.aria') !!}">
  <div class="wrap">
    <div class="cp-fact"><b data-count="4" data-prefix="+" dir="ltr">+4</b><span>{!! __('site.charcoal.facts.span') !!}</span></div>
    <div class="cp-fact"><b data-count="7">7</b><span>{!! __('site.charcoal.facts.span_2') !!}</span></div>
    <div class="cp-fact"><b dir="ltr">≤ 8%</b><span>{!! __('site.charcoal.facts.span_3') !!}</span></div>
    <div class="cp-fact"><b data-count="90" data-prefix="+" dir="ltr">+90</b><span>{!! __('site.charcoal.facts.span_4') !!}</span></div>
    <div class="cp-fact"><b dir="ltr">30–45</b><span>{!! __('site.charcoal.facts.span_5') !!}</span></div>
  </div>
</section>

<!-- 03 · ABOUT THE COMPANY -->
<section class="cp-intro band" id="about-co" aria-labelledby="intro-h">
  <div class="wrap cp-intro-grid">
    <div class="cp-intro-content">
      <span class="eyebrow">{!! __('site.charcoal.intro.eyebrow') !!}</span>
      <h2 id="intro-h">{!! __('site.charcoal.intro.h2') !!}<br>{!! __('site.charcoal.intro.br') !!}</h2>
      <p class="cp-text">{!! __('site.charcoal.intro.text') !!}</p>
      <ul class="cp-points">
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg></span><span><b>{!! __('site.charcoal.intro.b') !!}</b><span>{!! __('site.charcoal.intro.span') !!}</span></span></li>
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg></span><span><b>{!! __('site.charcoal.intro.b_2') !!}</b><span>{!! __('site.charcoal.intro.span_2') !!}</span></span></li>
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg></span><span><b>{!! __('site.charcoal.intro.b_3') !!}</b><span>{!! __('site.charcoal.intro.span_3') !!}</span></span></li>
      </ul>
    </div>
    <div class="cp-media">
      <span class="cp-media-frame" aria-hidden="true"></span>
      <div class="cp-media-main"><img src="{{ asset('site/assets/img/charcoal/factory-wide.jpg') }}" alt="{!! __('site.charcoal.intro.alt') !!}" width="1200" height="800" loading="lazy"></div>
      <div class="cp-media-inset"><img src="{{ asset('site/assets/img/charcoal/hand-cubes.jpg') }}" alt="{!! __('site.charcoal.intro.alt_2') !!}" width="720" height="1080" loading="lazy"></div>
      <span class="cp-media-cap"><svg class="ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>{!! __('site.charcoal.intro.text_2') !!}</span>
    </div>
  </div>
</section>

<!-- 04 · PRODUCTS -->
<section class="cp-products band" id="products" aria-labelledby="prod-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.charcoal.products.eyebrow') !!}</span><h2 id="prod-h">{!! __('site.charcoal.products.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.charcoal.products.sec_lead') !!}</p>
    </div>
    <div class="cp-prod-grid">
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/charcoal/product-shells-2.jpg') }}" alt="{!! __('site.charcoal.products.alt') !!}" width="720" height="601" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">01</span>
          <h3>{!! __('site.charcoal.products.h3') !!}</h3>
          <p>{!! __('site.charcoal.products.p') !!}</p>
          <div class="cp-tags"><span>{!! __('site.charcoal.products.span') !!} <span dir="ltr">≤ 8%</span></span><span>{!! __('site.charcoal.products.span_2') !!}</span></div>
        </div>
      </article>
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/charcoal/product-granules.jpg') }}" alt="{!! __('site.charcoal.products.alt_2') !!}" width="720" height="465" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">02</span>
          <h3>{!! __('site.charcoal.products.h3_2') !!}</h3>
          <p>{!! __('site.charcoal.products.p_2') !!}</p>
          <div class="cp-tags"><span>{!! __('site.charcoal.products.span') !!} <span dir="ltr">≤ 4%</span></span><span>{!! __('site.charcoal.products.span_3') !!}</span></div>
        </div>
      </article>
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/charcoal/product-carbonized.jpg') }}" alt="{!! __('site.charcoal.products.alt_3') !!}" width="720" height="655" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">03</span>
          <h3>{!! __('site.charcoal.products.h3_3') !!}</h3>
          <p>{!! __('site.charcoal.products.p_3') !!}</p>
          <div class="cp-tags"><span>{!! __('site.charcoal.products.span_4') !!}</span><span>{!! __('site.charcoal.products.span_5') !!}</span><span><span dir="ltr">+90</span> {!! __('site.charcoal.products.text') !!}</span></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- 05 · SHAPES & SIZES -->
<section class="cp-shapes band" id="shapes" aria-labelledby="shape-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.charcoal.shapes.eyebrow') !!}</span><h2 id="shape-h">{!! __('site.charcoal.shapes.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.charcoal.shapes.sec_lead') !!}</p>
    </div>
    <div class="cp-shape-tabs" role="tablist" aria-label="{!! __('site.charcoal.shapes.aria') !!}" data-tabs>
      <button type="button" role="tab" id="t-cube" aria-controls="p-cube" aria-selected="true"><span>{!! __('site.charcoal.shapes.span') !!}</span><small dir="ltr">CUBE</small></button>
      <button type="button" role="tab" id="t-finger" aria-controls="p-finger" aria-selected="false"><span>{!! __('site.charcoal.shapes.span_2') !!}</span><small dir="ltr">FINGER</small></button>
      <button type="button" role="tab" id="t-hex" aria-controls="p-hex" aria-selected="false"><span>{!! __('site.charcoal.shapes.span_3') !!}</span><small dir="ltr">HEXAGONAL</small></button>
    </div>
    <div class="cp-shape-panel is-photo" role="tabpanel" id="p-cube" aria-labelledby="t-cube">
      <div class="cp-shape-img"><img src="{{ asset('site/assets/img/charcoal/shape-cube-2.jpg') }}" alt="{!! __('site.charcoal.shapes.alt') !!}" width="960" height="720" loading="lazy"></div>
      <table class="cp-table"><caption>{!! __('site.charcoal.shapes.caption') !!}</caption><thead><tr><th scope="col">{!! __('site.charcoal.shapes.th') !!}</th><th scope="col">{!! __('site.charcoal.shapes.th_2') !!}</th></tr></thead>
        <tbody><tr><td dir="ltr">20 × 20 × 20</td><td>120</td></tr><tr><td dir="ltr">22 × 22 × 22</td><td>96</td></tr><tr><td dir="ltr">25 × 25 × 25</td><td>72</td></tr><tr><td dir="ltr">26 × 26 × 26</td><td>64</td></tr><tr><td dir="ltr">27 × 27 × 27</td><td>56</td></tr></tbody></table>
    </div>
    <div class="cp-shape-panel is-photo" role="tabpanel" id="p-finger" aria-labelledby="t-finger">
      <div class="cp-shape-img"><img src="{{ asset('site/assets/img/charcoal/shape-finger-2.jpg') }}" alt="{!! __('site.charcoal.shapes.alt_2') !!}" width="960" height="720" loading="lazy"></div>
      <table class="cp-table"><caption>{!! __('site.charcoal.shapes.caption_2') !!}</caption><thead><tr><th scope="col">{!! __('site.charcoal.shapes.th') !!}</th><th scope="col">{!! __('site.charcoal.shapes.th_2') !!}</th></tr></thead>
        <tbody><tr><td dir="ltr">18 × 50</td><td>72</td></tr><tr><td dir="ltr">18 × 35</td><td>102</td></tr><tr><td dir="ltr">20 × 50</td><td>64</td></tr><tr><td dir="ltr">20 × 35</td><td>94</td></tr></tbody></table>
    </div>
    <div class="cp-shape-panel is-photo" role="tabpanel" id="p-hex" aria-labelledby="t-hex">
      <div class="cp-shape-img"><img src="{{ asset('site/assets/img/charcoal/shape-hex-2.jpg') }}" alt="{!! __('site.charcoal.shapes.alt_3') !!}" width="960" height="720" loading="lazy"></div>
      <table class="cp-table"><caption>{!! __('site.charcoal.shapes.caption_3') !!}</caption><thead><tr><th scope="col">{!! __('site.charcoal.shapes.th') !!}</th><th scope="col">{!! __('site.charcoal.shapes.th_2') !!}</th></tr></thead>
        <tbody><tr><td dir="ltr">20 × 35</td><td>64</td></tr><tr><td dir="ltr">20 × 50</td><td>94</td></tr></tbody></table>
    </div>
  </div>
</section>

<!-- 06 · PROCESS -->
<section class="cp-process band" id="process" aria-labelledby="proc-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.charcoal.process.eyebrow') !!}</span><h2 id="proc-h">{!! __('site.charcoal.process.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.charcoal.process.sec_lead') !!}</p>
    </div>
    <ol class="cp-steps">
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/></svg></span><b>{!! __('site.charcoal.process.b') !!}</b><span>{!! __('site.charcoal.process.span') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg></span><b>{!! __('site.charcoal.process.b_2') !!}</b><span>{!! __('site.charcoal.process.span_2') !!} <span dir="ltr">4%</span> {!! __('site.charcoal.process.text') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7"/><path d="m7.5 4.27 9 5.15"/></svg></span><b>{!! __('site.charcoal.process.b_3') !!}</b><span>{!! __('site.charcoal.process.span_3') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 10.189V14"/><path d="M12 2v3"/><path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/><path d="M19.38 20A11.6 11.6 0 0 0 21 14l-8.188-3.639a2 2 0 0 0-1.624 0L3 14a11.6 11.6 0 0 0 2.81 7.76"/><path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1s1.2 1 2.5 1c2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/></svg></span><b>{!! __('site.charcoal.process.b_4') !!}</b><span>{!! __('site.charcoal.process.span_4') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg></span><b>{!! __('site.charcoal.process.b_5') !!}</b><span>{!! __('site.charcoal.process.span_5') !!}</span></li>
    </ol>
  </div>
</section>

<!-- 07 · QUALITY & SHIPPING -->
<section class="cp-quality band" id="quality" aria-labelledby="qual-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.charcoal.quality.eyebrow') !!}</span><h2 id="qual-h">{!! __('site.charcoal.quality.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.charcoal.quality.sec_lead') !!}</p>
    </div>
    <div class="cp-q-grid">
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"/></svg></span><h3>{!! __('site.charcoal.quality.h3') !!}</h3><p>{!! __('site.charcoal.quality.p') !!} <span dir="ltr">8%</span> {!! __('site.charcoal.quality.text') !!}<span dir="ltr">4%</span> {!! __('site.charcoal.quality.text_2') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7"/><path d="m7.5 4.27 9 5.15"/></svg></span><h3>{!! __('site.charcoal.quality.h3_2') !!}</h3><p>{!! __('site.charcoal.quality.p_2') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg></span><h3>{!! __('site.charcoal.quality.h3_3') !!}</h3><p>{!! __('site.charcoal.quality.p_3') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg></span><h3>{!! __('site.charcoal.quality.h3_4') !!}</h3><p>{!! __('site.charcoal.quality.p_4') !!}</p></article>
    </div>
    <div class="cp-ship">
      <div class="cp-ship-terms">
        <span class="eyebrow">{!! __('site.charcoal.quality.eyebrow_2') !!}</span>
        <h3>{!! __('site.charcoal.quality.h3_5') !!}</h3>
        <dl>
          <div><dt dir="ltr">FOB</dt><dd>{!! __('site.charcoal.quality.dd') !!}</dd></div>
          <div><dt dir="ltr">CIF</dt><dd>{!! __('site.charcoal.quality.dd_2') !!}</dd></div>
          <div><dt>{!! __('site.charcoal.quality.dt') !!}</dt><dd>{!! __('site.charcoal.quality.dd_3') !!}</dd></div>
          <div><dt>{!! __('site.charcoal.quality.dt_2') !!}</dt><dd>{!! __('site.charcoal.quality.dd_4') !!}</dd></div>
        </dl>
      </div>
      <div class="cp-ship-markets">
        <span class="eyebrow">{!! __('site.charcoal.quality.eyebrow_3') !!}</span>
        <h3>{!! __('site.charcoal.quality.h3_6') !!}</h3>
        <div class="cp-mk"><span>{!! __('site.charcoal.quality.span') !!}</span><span>{!! __('site.charcoal.quality.span_2') !!}</span><span>{!! __('site.charcoal.quality.span_3') !!}</span><span>{!! __('site.charcoal.quality.span_4') !!}</span><span>{!! __('site.charcoal.quality.span_5') !!}</span><span>{!! __('site.charcoal.quality.span_6') !!}</span><span>{!! __('site.charcoal.quality.span_7') !!}</span></div>
      </div>
    </div>
  </div>
</section>

<!-- 08 · BRANCHES -->
<section class="cp-branches band" id="branches" aria-labelledby="br-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.charcoal.branches.eyebrow') !!}</span><h2 id="br-h">{!! __('site.charcoal.branches.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.charcoal.branches.sec_lead') !!}</p>
    </div>
    <div class="cp-br-grid">
      <article class="cp-br">
        <header><h3>{!! __('site.charcoal.branches.h3') !!}</h3><span class="cp-br-role">{!! __('site.charcoal.branches.br_role') !!}</span></header>
        <ul>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg><span><b>{!! __('site.charcoal.branches.br_role') !!}</b>{!! __('site.charcoal.branches.text') !!}</span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg><span><b>{!! __('site.charcoal.branches.b') !!}</b>{!! __('site.charcoal.branches.text_2') !!}</span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/></svg><span><b>{!! __('site.charcoal.branches.b_2') !!}</b>{!! __('site.charcoal.branches.text_3') !!}</span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span><b>{!! __('site.charcoal.branches.b_3') !!}</b><span class="cp-tel"><span>{!! __('site.charcoal.branches.span') !!}</span><a href="tel:+962782990001" dir="ltr">+962 78 299 0001</a></span><span class="cp-tel"><span>{!! __('site.charcoal.branches.span_2') !!}</span><a href="tel:+962782990003" dir="ltr">+962 78 299 0003</a></span><span class="cp-tel"><span>{!! __('site.charcoal.branches.b_2') !!}</span><a href="tel:+962782990029" dir="ltr">+962 78 299 0029</a></span></span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span><b>{!! __('site.charcoal.branches.b_4') !!}</b><a href="tel:+962787000180" dir="ltr">+962 78 700 0180</a></span></li>
        </ul>
        <a class="cp-pdf" href="https://alrayees.com/assets/files/%D8%A7%D9%84%D8%B1%D9%8A%D8%B3%20%D9%86%D8%B3%D8%AE%D8%A9%20%D8%A7%D9%84%D8%A7%D8%B1%D8%AF%D9%86%20%D9%85%D8%B9%D8%AF%D9%84%D8%A9.pdf" target="_blank" rel="noopener"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>{!! __('site.charcoal.branches.text_4') !!} <small>{!! __('site.charcoal.branches.small') !!}</small></a>
      </article>
      <article class="cp-br">
        <header><h3>{!! __('site.charcoal.branches.h3_2') !!}</h3><span class="cp-br-role">{!! __('site.charcoal.branches.br_role_2') !!}</span></header>
        <ul>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg><span><b>{!! __('site.charcoal.branches.b_5') !!}</b>{!! __('site.charcoal.branches.text_5') !!}</span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg><span><b>{!! __('site.charcoal.branches.b') !!}</b>{!! __('site.charcoal.branches.text_6') !!}</span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/></svg><span><b>{!! __('site.charcoal.branches.b_6') !!}</b>{!! __('site.charcoal.branches.text_7') !!} <a href="tel:+963940111750" dir="ltr">+963 940 111 750</a></span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg><span><b>{!! __('site.charcoal.branches.b_7') !!}</b>{!! __('site.charcoal.branches.text_8') !!} <a href="tel:+963944630136" dir="ltr">+963 944 630 136</a></span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg><span><b>{!! __('site.charcoal.branches.b_8') !!}</b><span dir="ltr">105548</span></span></li>
        </ul>
        <a class="cp-pdf" href="https://alrayees.com/assets/files/%D9%85%D9%84%D9%81%20%D8%A7%D9%84%D8%B1%D9%8A%D8%B3%20-%20%D8%B3%D9%88%D8%B1%D9%8A%D8%A7.pdf" target="_blank" rel="noopener"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>{!! __('site.charcoal.branches.text_9') !!} <small>{!! __('site.charcoal.branches.small_2') !!}</small></a>
      </article>
      <article class="cp-br">
        <header><h3>{!! __('site.charcoal.branches.h3_3') !!}</h3><span class="cp-br-role">{!! __('site.charcoal.branches.br_role_3') !!}</span></header>
        <ul>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg><span><b>{!! __('site.charcoal.branches.br_role_3') !!}</b>{!! __('site.charcoal.branches.h3_3') !!}</span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span><b>{!! __('site.charcoal.branches.b_9') !!}</b><a href="tel:+639616416818" dir="ltr" style="display:block">+63 961 641 6818</a><a href="tel:+63100000050" dir="ltr" style="display:block">+63 100 000 050</a></span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg><span><b>{!! __('site.charcoal.branches.b_10') !!}</b><a href="mailto:charcoal@alrayees.com" dir="ltr">charcoal@alrayees.com</a></span></li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- 09 · INQUIRY -->
<section class="cp-inquiry" id="inquiry" aria-labelledby="inq-h">
  <div class="wrap cp-inq-grid">
    <div class="cp-inq-text">
      <span class="eyebrow">{!! __('site.charcoal.inquiry.eyebrow') !!}</span>
      <h2 id="inq-h">{!! __('site.charcoal.inquiry.h2') !!}</h2>
      <p>{!! __('site.charcoal.inquiry.p') !!}</p>
      <ul class="cp-direct">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg><a href="mailto:charcoal@alrayees.com" dir="ltr">charcoal@alrayees.com</a></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><a href="tel:+962782990001" dir="ltr">+962 78 299 0001</a></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg><a href="https://wa.me/962787000180" target="_blank" rel="noopener" dir="ltr">+962 78 700 0180</a></li>
      </ul>
    </div>
    <form class="cp-form" data-inquiry data-email="charcoal@alrayees.com" data-whatsapp="962787000180" data-subject="{!! __('site.charcoal.inquiry.data_subject') !!}" novalidate>
      <div class="f2">
        <div class="fld"><label for="q-name">{!! __('site.charcoal.inquiry.label') !!}</label><input id="q-name" name="name" autocomplete="name" required></div>
        <div class="fld"><label for="q-co">{!! __('site.charcoal.inquiry.label_2') !!}</label><input id="q-co" name="company" autocomplete="organization" required></div>
      </div>
      <div class="f2">
        <div class="fld"><label for="q-country">{!! __('site.charcoal.inquiry.label_3') !!}</label><input id="q-country" name="country" autocomplete="country-name" required></div>
        <div class="fld"><label for="q-qty">{!! __('site.charcoal.inquiry.label_4') !!}</label><input id="q-qty" name="qty" placeholder="{!! __('site.charcoal.inquiry.hint') !!}"></div>
      </div>
      <div class="f2">
        <div class="fld"><label for="q-prod">{!! __('site.charcoal.inquiry.label_5') !!}</label><select id="q-prod" name="product" required><option value="">{!! __('site.charcoal.inquiry.option') !!}</option><option>{!! __('site.charcoal.inquiry.option_2') !!}</option><option>{!! __('site.charcoal.inquiry.option_3') !!}</option><option>{!! __('site.charcoal.inquiry.option_4') !!}</option></select></div>
        <div class="fld"><label for="q-shape">{!! __('site.charcoal.inquiry.label_6') !!}</label><select id="q-shape" name="shape"><option value="">{!! __('site.charcoal.inquiry.option_5') !!}</option><option>{!! __('site.charcoal.inquiry.option_6') !!}</option><option>{!! __('site.charcoal.inquiry.option_7') !!}</option><option>{!! __('site.charcoal.inquiry.option_8') !!}</option><option>{!! __('site.charcoal.inquiry.option_9') !!}</option></select></div>
      </div>
      <fieldset class="fld cp-radios"><legend>{!! __('site.charcoal.inquiry.legend') !!}</legend>
        <label><input type="radio" name="terms" value="FOB" checked><span dir="ltr">FOB</span></label>
        <label><input type="radio" name="terms" value="CIF"><span dir="ltr">CIF</span></label>
        <label><input type="radio" name="terms" value="{!! __('site.charcoal.inquiry.value') !!}"><span>{!! __('site.charcoal.inquiry.span') !!}</span></label>
      </fieldset>
      <div class="fld"><label for="q-note">{!! __('site.charcoal.inquiry.label_7') !!}</label><textarea id="q-note" name="note" rows="3" placeholder="{!! __('site.charcoal.inquiry.hint_2') !!}"></textarea></div>
      <p class="form-error" role="alert" hidden></p>
      <div class="cp-form-actions">
        <button class="btn-acc" type="submit" value="mail"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>{!! __('site.charcoal.inquiry.text') !!}</button>
        <button class="btn-line" type="submit" value="whatsapp"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>{!! __('site.charcoal.inquiry.text_2') !!}</button>
      </div>
    </form>
  </div>
</section>

<!-- 10 · OTHER COMPANIES -->
<section class="cp-others band" aria-labelledby="oth-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.charcoal.others.eyebrow') !!}</span><h2 id="oth-h">{!! __('site.charcoal.others.h2') !!}</h2></div>
      <a class="link-acc" href="{{ route('home') }}#companies">{!! __('site.charcoal.others.link_acc') !!}<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! arrowPath() !!}</svg></a>
    </div>
    <div class="cp-oth-row">
      <a class="cp-oth" href="{{ route('company', 'dana') }}" style="--c:#E7A9B0"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-dana-bedding.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.charcoal.others.b') !!}</b><small>{!! __('site.charcoal.others.small') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'amtech') }}" style="--c:#5FD3C3"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-amtech.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.charcoal.others.b_2') !!}</b><small>{!! __('site.charcoal.others.small_2') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'leadwell') }}" style="--c:#7FB2FF"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-leadwell.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.charcoal.others.b_3') !!}</b><small>{!! __('site.charcoal.others.small_3') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'mazhar') }}" style="--c:#8FD3A8"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-mazhar.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.charcoal.others.b_4') !!}</b><small>{!! __('site.charcoal.others.small_4') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'rays') }}" style="--c:#E9C580"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-rays.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.charcoal.others.b_5') !!}</b><small>{!! __('site.charcoal.others.small_5') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'king') }}" style="--c:#5BAEFF"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-king.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.charcoal.others.b_6') !!}</b><small>{!! __('site.charcoal.others.small_6') !!}</small></span></a>
    </div>
  </div>
</section>
