

<!-- Al Rayees Carpet. Content source: the earlier concept site (clickandmore.github.io/Al-Rayees-Website/rays-carpet.html):
     about, vision, mission, 5 manufacturing stages, 7 client sectors, 7 target markets, phone and email.
     "Egypt as the manufacturing base" comes from the approved homepage card. Photos are Figma AI placeholders. -->

<!-- 01 · COMPANY HERO -->
<header class="cp-hero" id="top">
  <div class="cp-visual">
    <img class="cp-visual-img" src="{{ asset('site/assets/img/rays/hero-factory.jpg') }}" alt="{!! __('site.rays.hero.alt') !!}" width="733" height="1100" fetchpriority="high">
    <span class="cp-visual-shade" aria-hidden="true"></span>
    <img class="cp-index" src="{{ asset('site/assets/svg/index-06.svg') }}" alt="" width="119" height="89">
    <span class="cp-caption"><svg class="ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>{!! __('site.rays.hero.text') !!}</span>
  </div>
  <div class="wrap cp-hero-wrap">
    <div class="cp-hero-content">
      <nav class="crumbs" aria-label="{!! __('site.rays.crumbs.aria') !!}"><a href="{{ route('home') }}">{!! __('site.rays.crumbs.a') !!}</a><span aria-hidden="true">/</span><a href="{{ route('home') }}#companies">{!! __('site.rays.crumbs.a_2') !!}</a><span aria-hidden="true">/</span><span aria-current="page">{!! __('site.rays.crumbs.span') !!}</span></nav>
      <div class="cp-meta"><span class="cp-pill">{!! __('site.rays.crumbs.pill') !!}</span><span class="cp-count" dir="ltr">06 / 07</span></div>
      <h1>{!! __('site.rays.crumbs.span') !!}</h1>
      <span class="cp-en" dir="ltr">AL RAYEES CARPET</span>
      <p class="cp-sub">{!! __('site.rays.crumbs.sub') !!}</p>
      <p class="cp-lead">{!! __('site.rays.crumbs.lead') !!}</p>
      <ul class="cp-checks">
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.rays.crumbs.text') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.rays.crumbs.text_2') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.rays.crumbs.text_3') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.rays.crumbs.text_4') !!}</li>
      </ul>
      <div class="cp-actions">
        <a class="btn-acc" href="#inquiry">{!! __('site.rays.crumbs.btn_acc') !!}<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! arrowPath() !!}</svg></a>
        <a class="btn-line" href="tel:+201094997916"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>{!! __('site.rays.crumbs.text_5') !!}</a>
      </div>
      <div class="cp-endorse"><img src="{{ asset('site/assets/svg/logo-mark-nav.svg') }}" alt="" width="14" height="25"><span>{!! __('site.rays.crumbs.span_2') !!}</span></div>
    </div>
  </div>
</header>

<!-- 02 · FACTS -->
<section class="cp-facts" aria-label="{!! __('site.rays.facts.aria') !!}">
  <div class="wrap" style="--n:4">
    <div class="cp-fact"><b>{!! __('site.rays.facts.b') !!}</b><span>{!! __('site.rays.facts.span') !!}</span></div>
    <div class="cp-fact"><b data-count="7">7</b><span>{!! __('site.rays.facts.span_2') !!}</span></div>
    <div class="cp-fact"><b data-count="3">3</b><span>{!! __('site.rays.facts.span_3') !!}</span></div>
    <div class="cp-fact"><b data-count="5">5</b><span>{!! __('site.rays.facts.span_4') !!}</span></div>
  </div>
</section>

<!-- 03 · ABOUT -->
<section class="cp-intro band" id="about-co" aria-labelledby="intro-h">
  <div class="wrap cp-intro-grid">
    <div class="cp-intro-content">
      <span class="eyebrow">{!! __('site.rays.intro.eyebrow') !!}</span>
      <h2 id="intro-h">{!! __('site.rays.intro.h2') !!}<br>{!! __('site.rays.intro.br') !!}</h2>
      <p class="cp-text">{!! __('site.rays.intro.text') !!}</p>
      <ul class="cp-points">
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg></span><span><b>{!! __('site.rays.intro.b') !!}</b><span>{!! __('site.rays.intro.span') !!}</span></span></li>
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg></span><span><b>{!! __('site.rays.intro.b_2') !!}</b><span>{!! __('site.rays.intro.span_2') !!}</span></span></li>
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg></span><span><b>{!! __('site.rays.intro.b_3') !!}</b><span>{!! __('site.rays.intro.span_3') !!}</span></span></li>
      </ul>
    </div>
    <div class="cp-media">
      <span class="cp-media-frame" aria-hidden="true"></span>
      <div class="cp-media-main"><img src="{{ asset('site/assets/img/rays/hotel.jpg') }}" alt="{!! __('site.rays.intro.alt') !!}" width="1100" height="825" loading="lazy"></div>
      <div class="cp-media-inset"><img src="{{ asset('site/assets/img/rays/home.jpg') }}" alt="{!! __('site.rays.intro.alt_2') !!}" width="1100" height="825" loading="lazy" style="object-position:55% 70%"></div>
      <span class="cp-media-cap"><svg class="ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>{!! __('site.rays.intro.text_2') !!}</span>
    </div>
  </div>
</section>

<!-- 04 · PRODUCTS -->
<section class="cp-products band" id="products" aria-labelledby="prod-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.rays.products.eyebrow') !!}</span><h2 id="prod-h">{!! __('site.rays.products.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.rays.products.sec_lead') !!}</p>
    </div>
    <div class="cp-prod-grid">
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/rays/home.jpg') }}" alt="{!! __('site.rays.products.alt') !!}" width="1100" height="825" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">01</span>
          <h3>{!! __('site.rays.products.h3') !!}</h3>
          <p>{!! __('site.rays.products.p') !!}</p>
          <div class="cp-tags"><span>{!! __('site.rays.products.span') !!}</span><span>{!! __('site.rays.products.span_2') !!}</span></div>
        </div>
      </article>
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/rays/commercial.jpg') }}" alt="{!! __('site.rays.products.alt_2') !!}" width="1100" height="825" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">02</span>
          <h3>{!! __('site.rays.products.h3_2') !!}</h3>
          <p>{!! __('site.rays.products.p_2') !!}</p>
          <div class="cp-tags"><span>{!! __('site.rays.products.span_3') !!}</span><span>{!! __('site.rays.products.span_4') !!}</span></div>
        </div>
      </article>
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/rays/hotel.jpg') }}" alt="{!! __('site.rays.products.alt_3') !!}" width="1100" height="825" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">03</span>
          <h3>{!! __('site.rays.products.h3_3') !!}</h3>
          <p>{!! __('site.rays.products.p_3') !!}</p>
          <div class="cp-tags"><span>{!! __('site.rays.products.span_5') !!}</span><span>{!! __('site.rays.products.span_6') !!}</span></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- 05 · MANUFACTURING -->
<section class="cp-process band" id="process" aria-labelledby="proc-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.rays.process.eyebrow') !!}</span><h2 id="proc-h">{!! __('site.rays.process.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.rays.process.sec_lead') !!}</p>
    </div>
    <ol class="cp-steps">
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg></span><b>{!! __('site.rays.process.b') !!}</b><span>{!! __('site.rays.process.span') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg></span><b>{!! __('site.rays.process.b_2') !!}</b><span>{!! __('site.rays.process.span_2') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span><b>{!! __('site.rays.process.b_3') !!}</b><span>{!! __('site.rays.process.span_3') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg></span><b>{!! __('site.rays.process.b_4') !!}</b><span>{!! __('site.rays.process.span_4') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 10.189V14"/><path d="M12 2v3"/><path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/><path d="M19.38 20A11.6 11.6 0 0 0 21 14l-8.188-3.639a2 2 0 0 0-1.624 0L3 14a11.6 11.6 0 0 0 2.81 7.76"/><path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1s1.2 1 2.5 1c2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/></svg></span><b>{!! __('site.rays.process.b_5') !!}</b><span>{!! __('site.rays.process.span_5') !!}</span></li>
    </ol>
  </div>
</section>

<!-- 06 · CLIENT SECTORS -->
<section class="cp-services band" id="sectors" aria-labelledby="svc-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.rays.services.eyebrow') !!}</span><h2 id="svc-h">{!! __('site.rays.services.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.rays.services.sec_lead') !!}</p>
    </div>
    <ol class="cp-svc">
      <li><b>{!! __('site.rays.services.b') !!}</b></li>
      <li><b>{!! __('site.rays.services.b_2') !!}</b></li>
      <li><b>{!! __('site.rays.services.b_3') !!}</b></li>
      <li><b>{!! __('site.rays.services.b_4') !!}</b></li>
      <li><b>{!! __('site.rays.services.b_5') !!}</b></li>
      <li><b>{!! __('site.rays.services.b_6') !!}</b></li>
      <li><b>{!! __('site.rays.services.b_7') !!}</b></li>
    </ol>
  </div>
</section>

<!-- 07 · PROMISE + MARKETS -->
<section class="cp-quality band" id="quality" aria-labelledby="qual-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.rays.quality.eyebrow') !!}</span><h2 id="qual-h">{!! __('site.rays.quality.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.rays.quality.sec_lead') !!}</p>
    </div>
    <div class="cp-q-grid" style="--n:3">
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg></span><h3>{!! __('site.rays.quality.h3') !!}</h3><p>{!! __('site.rays.quality.p') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg></span><h3>{!! __('site.rays.quality.h3_2') !!}</h3><p>{!! __('site.rays.quality.p_2') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7"/><path d="m7.5 4.27 9 5.15"/></svg></span><h3>{!! __('site.rays.quality.h3_3') !!}</h3><p>{!! __('site.rays.quality.p_3') !!}</p></article>
    </div>
    <div class="cp-ship">
      <div class="cp-ship-terms">
        <span class="eyebrow">{!! __('site.rays.quality.eyebrow_2') !!}</span>
        <h3>{!! __('site.rays.quality.h3_4') !!}</h3>
        <dl>
          <div><dt>{!! __('site.rays.quality.dt') !!}</dt><dd><a href="tel:+201094997916" dir="ltr" style="display:block">+20 109 499 7916</a><a href="tel:+201555663276" dir="ltr" style="display:block">+20 155 566 3276</a></dd></div>
          <div><dt>{!! __('site.rays.quality.dt_2') !!}</dt><dd><a href="https://wa.me/201555663276" target="_blank" rel="noopener" dir="ltr">+20 155 566 3276</a></dd></div>
          <div><dt>{!! __('site.rays.quality.dt_3') !!}</dt><dd><a href="mailto:rayescarpet@gmail.com" dir="ltr">rayescarpet@gmail.com</a></dd></div>
          <div><dt>{!! __('site.rays.quality.dt_4') !!}</dt><dd dir="ltr">Al Rayees Carpet</dd></div>
        </dl>
      </div>
      <div class="cp-ship-markets">
        <span class="eyebrow">{!! __('site.rays.quality.eyebrow_3') !!}</span>
        <h3>{!! __('site.rays.quality.h3_5') !!}</h3>
        <div class="cp-mk"><span>{!! __('site.rays.quality.span') !!}</span><span>{!! __('site.rays.quality.span_2') !!}</span><span>{!! __('site.rays.quality.span_3') !!}</span><span>{!! __('site.rays.quality.span_4') !!}</span><span>{!! __('site.rays.quality.span_5') !!}</span><span>{!! __('site.rays.quality.span_6') !!}</span><span>{!! __('site.rays.quality.span_7') !!}</span></div>
      </div>
    </div>
  </div>
</section>

<!-- 08 · INQUIRY -->
<section class="cp-inquiry" id="inquiry" aria-labelledby="inq-h">
  <div class="wrap cp-inq-grid">
    <div class="cp-inq-text">
      <span class="eyebrow">{!! __('site.rays.inquiry.eyebrow') !!}</span>
      <h2 id="inq-h">{!! __('site.rays.inquiry.h2') !!}</h2>
      <p>{!! __('site.rays.inquiry.p') !!}</p>
      <ul class="cp-direct">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg><a href="mailto:rayescarpet@gmail.com" dir="ltr">rayescarpet@gmail.com</a></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><a href="tel:+201094997916" dir="ltr">+20 109 499 7916</a></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><a href="tel:+201555663276" dir="ltr">+20 155 566 3276</a></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg><a href="https://wa.me/201555663276" target="_blank" rel="noopener" dir="ltr">+20 155 566 3276</a></li>
      </ul>
    </div>
    <form class="cp-form" data-inquiry data-email="rayescarpet@gmail.com" data-whatsapp="201555663276" data-subject="{!! __('site.rays.inquiry.data_subject') !!}" novalidate>
      <div class="f2">
        <div class="fld"><label for="q-name">{!! __('site.rays.inquiry.label') !!}</label><input id="q-name" name="name" autocomplete="name" required></div>
        <div class="fld"><label for="q-co">{!! __('site.rays.inquiry.label_2') !!}</label><input id="q-co" name="company" autocomplete="organization" required></div>
      </div>
      <div class="f2">
        <div class="fld"><label for="q-country">{!! __('site.rays.inquiry.label_3') !!}</label><input id="q-country" name="country" autocomplete="country-name" required></div>
        <div class="fld"><label for="q-qty">{!! __('site.rays.inquiry.label_4') !!}</label><input id="q-qty" name="qty" placeholder="{!! __('site.rays.inquiry.hint') !!}"></div>
      </div>
      <div class="f2">
        <div class="fld"><label for="q-prod">{!! __('site.rays.inquiry.label_5') !!}</label><select id="q-prod" name="product" required><option value="">{!! __('site.rays.inquiry.option') !!}</option><option>{!! __('site.rays.inquiry.option_2') !!}</option><option>{!! __('site.rays.inquiry.option_3') !!}</option><option>{!! __('site.rays.inquiry.option_4') !!}</option></select></div>
        <div class="fld"><label for="q-sector">{!! __('site.rays.inquiry.label_6') !!}</label><select id="q-sector" name="sector"><option value="">{!! __('site.rays.inquiry.option_5') !!}</option><option>{!! __('site.rays.inquiry.option_6') !!}</option><option>{!! __('site.rays.inquiry.option_7') !!}</option><option>{!! __('site.rays.inquiry.option_8') !!}</option><option>{!! __('site.rays.inquiry.option_9') !!}</option><option>{!! __('site.rays.inquiry.option_10') !!}</option><option>{!! __('site.rays.inquiry.option_11') !!}</option><option>{!! __('site.rays.inquiry.option_12') !!}</option></select></div>
      </div>
      <div class="fld"><label for="q-note">{!! __('site.rays.inquiry.label_7') !!}</label><textarea id="q-note" name="note" rows="3" placeholder="{!! __('site.rays.inquiry.hint_2') !!}"></textarea></div>
      <p class="form-error" role="alert" hidden></p>
      <div class="cp-form-actions">
        <button class="btn-acc" type="submit" value="mail"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>{!! __('site.rays.inquiry.text') !!}</button>
        <button class="btn-line" type="submit" value="whatsapp"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>{!! __('site.rays.inquiry.text_2') !!}</button>
        <a class="btn-line" href="tel:+201094997916"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>{!! __('site.rays.inquiry.text_3') !!}</a>
      </div>
    </form>
  </div>
</section>

<!-- 09 · OTHER COMPANIES -->
<section class="cp-others band" aria-labelledby="oth-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.rays.others.eyebrow') !!}</span><h2 id="oth-h">{!! __('site.rays.others.h2') !!}</h2></div>
      <a class="link-acc" href="{{ route('home') }}#companies">{!! __('site.rays.others.link_acc') !!}<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! arrowPath() !!}</svg></a>
    </div>
    <div class="cp-oth-row">
      <a class="cp-oth" href="{{ route('company', 'charcoal') }}" style="--c:#F08A4B"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-charcoal.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.rays.others.b') !!}</b><small>{!! __('site.rays.others.small') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'dana') }}" style="--c:#E7A9B0"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-dana-bedding.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.rays.others.b_2') !!}</b><small>{!! __('site.rays.others.small_2') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'amtech') }}" style="--c:#5FD3C3"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-amtech.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.rays.others.b_3') !!}</b><small>{!! __('site.rays.others.small_3') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'leadwell') }}" style="--c:#7FB2FF"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-leadwell.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.rays.others.b_4') !!}</b><small>{!! __('site.rays.others.small_4') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'mazhar') }}" style="--c:#8FD3A8"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-mazhar.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.rays.others.b_5') !!}</b><small>{!! __('site.rays.others.small_5') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'king') }}" style="--c:#5BAEFF"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-king.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.rays.others.b_6') !!}</b><small>{!! __('site.rays.others.small_6') !!}</small></span></a>
    </div>
  </div>
</section>
