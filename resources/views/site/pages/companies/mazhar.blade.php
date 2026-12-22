

<!-- Mazhar Al Rayees. Content source: the earlier concept site (clickandmore.github.io/Al-Rayees-Website/mazhar.html):
     services, available workers, 6-step method, vision and values. The concept lists phone, WhatsApp and address as
     "to be added later", so the form sends to the group's email and WhatsApp until Mazhar's own channels exist.
     Photos are Figma AI placeholders. -->

<!-- 01 · COMPANY HERO -->
<header class="cp-hero" id="top">
  <div class="cp-visual">
    <img class="cp-visual-img" src="{{ asset('site/assets/img/mazhar/hero-home.jpg') }}" alt="{!! __('site.mazhar.hero.alt') !!}" width="733" height="1100" fetchpriority="high">
    <span class="cp-visual-shade" aria-hidden="true"></span>
    <img class="cp-index" src="{{ asset('site/assets/svg/index-05.svg') }}" alt="" width="119" height="89">
    <span class="cp-caption"><svg class="ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>{!! __('site.mazhar.hero.text') !!}</span>
  </div>
  <div class="wrap cp-hero-wrap">
    <div class="cp-hero-content">
      <nav class="crumbs" aria-label="{!! __('site.mazhar.crumbs.aria') !!}"><a href="{{ route('home') }}">{!! __('site.mazhar.crumbs.a') !!}</a><span aria-hidden="true">/</span><a href="{{ route('home') }}#companies">{!! __('site.mazhar.crumbs.a_2') !!}</a><span aria-hidden="true">/</span><span aria-current="page">{!! __('site.mazhar.crumbs.span') !!}</span></nav>
      <div class="cp-meta"><span class="cp-pill">{!! __('site.mazhar.crumbs.pill') !!}</span><span class="cp-count" dir="ltr">05 / 07</span></div>
      <h1 class="is-long">{!! __('site.mazhar.crumbs.span') !!}</h1>
      <span class="cp-en" dir="ltr">MAZHAR AL RAYEES</span>
      <p class="cp-sub">{!! __('site.mazhar.crumbs.sub') !!}</p>
      <p class="cp-lead">{!! __('site.mazhar.crumbs.lead') !!}</p>
      <ul class="cp-checks">
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.mazhar.crumbs.text') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.mazhar.crumbs.text_2') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.mazhar.crumbs.text_3') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.mazhar.crumbs.text_4') !!}</li>
      </ul>
      <div class="cp-actions">
        <a class="btn-acc" href="#inquiry">{!! __('site.mazhar.crumbs.btn_acc') !!}<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! arrowPath() !!}</svg></a>
        <a class="btn-line" href="#process"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>{!! __('site.mazhar.crumbs.text_5') !!}</a>
      </div>
      <div class="cp-endorse"><img src="{{ asset('site/assets/svg/logo-mark-nav.svg') }}" alt="" width="14" height="25"><span>{!! __('site.mazhar.crumbs.span_2') !!}</span></div>
    </div>
  </div>
</header>

<!-- 02 · FACTS -->
<section class="cp-facts" aria-label="{!! __('site.mazhar.facts.aria') !!}">
  <div class="wrap" style="--n:4">
    <div class="cp-fact"><b data-count="2">2</b><span>{!! __('site.mazhar.facts.span') !!}</span></div>
    <div class="cp-fact"><b data-count="3">3</b><span>{!! __('site.mazhar.facts.span_2') !!}</span></div>
    <div class="cp-fact"><b data-count="6">6</b><span>{!! __('site.mazhar.facts.span_3') !!}</span></div>
    <div class="cp-fact"><b data-count="6">6</b><span>{!! __('site.mazhar.facts.span_4') !!}</span></div>
  </div>
</section>

<!-- 03 · VISION -->
<section class="cp-intro band" id="about-co" aria-labelledby="intro-h">
  <div class="wrap cp-intro-grid">
    <div class="cp-intro-content">
      <span class="eyebrow">{!! __('site.mazhar.intro.eyebrow') !!}</span>
      <h2 id="intro-h">{!! __('site.mazhar.intro.h2') !!}<br>{!! __('site.mazhar.intro.br') !!}</h2>
      <p class="cp-text">{!! __('site.mazhar.intro.text') !!}</p>
      <ul class="cp-points">
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg></span><span><b>{!! __('site.mazhar.intro.b') !!}</b><span>{!! __('site.mazhar.intro.span') !!}</span></span></li>
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></span><span><b>{!! __('site.mazhar.intro.b_2') !!}</b><span>{!! __('site.mazhar.intro.span_2') !!}</span></span></li>
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg></span><span><b>{!! __('site.mazhar.intro.b_3') !!}</b><span>{!! __('site.mazhar.intro.span_3') !!}</span></span></li>
      </ul>
    </div>
    <div class="cp-media">
      <span class="cp-media-frame" aria-hidden="true"></span>
      <div class="cp-media-main"><img src="{{ asset('site/assets/img/mazhar/childcare.jpg') }}" alt="{!! __('site.mazhar.intro.alt') !!}" width="1100" height="825" loading="lazy"></div>
      <div class="cp-media-inset"><img src="{{ asset('site/assets/img/mazhar/housework.jpg') }}" alt="{!! __('site.mazhar.intro.alt_2') !!}" width="1100" height="825" loading="lazy" style="object-position:35% 50%"></div>
      <span class="cp-media-cap"><svg class="ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>{!! __('site.mazhar.intro.text_2') !!}</span>
    </div>
  </div>
</section>

<!-- 04 · SERVICES -->
<section class="cp-products band" id="products" aria-labelledby="prod-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.mazhar.products.eyebrow') !!}</span><h2 id="prod-h">{!! __('site.mazhar.products.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.mazhar.products.sec_lead') !!}</p>
    </div>
    <div class="cp-prod-grid">
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/mazhar/housework.jpg') }}" alt="{!! __('site.mazhar.products.alt') !!}" width="1100" height="825" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">01</span>
          <h3>{!! __('site.mazhar.products.h3') !!}</h3>
          <p>{!! __('site.mazhar.products.p') !!}</p>
          <div class="cp-tags"><span>{!! __('site.mazhar.products.span') !!}</span><span>{!! __('site.mazhar.products.span_2') !!}</span></div>
        </div>
      </article>
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/mazhar/childcare.jpg') }}" alt="{!! __('site.mazhar.products.alt_2') !!}" width="1100" height="825" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">02</span>
          <h3>{!! __('site.mazhar.products.h3_2') !!}</h3>
          <p>{!! __('site.mazhar.products.p_2') !!}</p>
          <div class="cp-tags"><span>{!! __('site.mazhar.products.span_3') !!}</span><span>{!! __('site.mazhar.products.span_4') !!}</span></div>
        </div>
      </article>
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/mazhar/elderly.jpg') }}" alt="{!! __('site.mazhar.products.alt_3') !!}" width="1100" height="825" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">03</span>
          <h3>{!! __('site.mazhar.products.h3_3') !!}</h3>
          <p>{!! __('site.mazhar.products.p_3') !!}</p>
          <div class="cp-tags"><span>{!! __('site.mazhar.products.span_5') !!}</span><span>{!! __('site.mazhar.products.span_6') !!}</span></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- 05 · AVAILABLE WORKERS -->
<section class="cp-branches band" id="workers" aria-labelledby="br-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.mazhar.branches.eyebrow') !!}</span><h2 id="br-h">{!! __('site.mazhar.branches.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.mazhar.branches.sec_lead') !!}</p>
    </div>
    <div class="cp-br-grid" style="--n:2">
      <article class="cp-br">
        <header><h3>{!! __('site.mazhar.branches.h3') !!}</h3><span class="cp-br-role">{!! __('site.mazhar.branches.br_role') !!}</span></header>
        <ul>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>{!! __('site.mazhar.branches.span') !!}</span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>{!! __('site.mazhar.branches.span_2') !!}</span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>{!! __('site.mazhar.branches.span_3') !!}</span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>{!! __('site.mazhar.branches.span_4') !!}</span></li>
        </ul>
      </article>
      <article class="cp-br">
        <header><h3>{!! __('site.mazhar.branches.h3_2') !!}</h3><span class="cp-br-role">{!! __('site.mazhar.branches.br_role_2') !!}</span></header>
        <ul>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>{!! __('site.mazhar.branches.span_5') !!}</span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>{!! __('site.mazhar.branches.span_6') !!}</span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>{!! __('site.mazhar.branches.span_7') !!}</span></li>
          <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span>{!! __('site.mazhar.branches.span_8') !!}</span></li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- 06 · METHOD -->
<section class="cp-process band" id="process" aria-labelledby="proc-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.mazhar.process.eyebrow') !!}</span><h2 id="proc-h">{!! __('site.mazhar.process.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.mazhar.process.sec_lead') !!}</p>
    </div>
    <ol class="cp-steps" style="--n:6">
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg></span><b>{!! __('site.mazhar.process.b') !!}</b><span>{!! __('site.mazhar.process.span') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></span><b>{!! __('site.mazhar.process.b_2') !!}</b><span>{!! __('site.mazhar.process.span_2') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg></span><b>{!! __('site.mazhar.process.b_3') !!}</b><span>{!! __('site.mazhar.process.span_3') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg></span><b>{!! __('site.mazhar.process.b_4') !!}</b><span>{!! __('site.mazhar.process.span_4') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7"/><path d="m7.5 4.27 9 5.15"/></svg></span><b>{!! __('site.mazhar.process.b_5') !!}</b><span>{!! __('site.mazhar.process.span_5') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span><b>{!! __('site.mazhar.process.b_6') !!}</b><span>{!! __('site.mazhar.process.span_6') !!}</span></li>
    </ol>
  </div>
</section>

<!-- 07 · VALUES -->
<section class="cp-quality band" id="quality" aria-labelledby="qual-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.mazhar.quality.eyebrow') !!}</span><h2 id="qual-h">{!! __('site.mazhar.quality.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.mazhar.quality.sec_lead') !!}</p>
    </div>
    <div class="cp-q-grid" style="--n:3">
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg></span><h3>{!! __('site.mazhar.quality.h3') !!}</h3><p>{!! __('site.mazhar.quality.p') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span><h3>{!! __('site.mazhar.quality.h3_2') !!}</h3><p>{!! __('site.mazhar.quality.p_2') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></span><h3>{!! __('site.mazhar.quality.h3_3') !!}</h3><p>{!! __('site.mazhar.quality.p_3') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg></span><h3>{!! __('site.mazhar.quality.h3_4') !!}</h3><p>{!! __('site.mazhar.quality.p_4') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg></span><h3>{!! __('site.mazhar.quality.h3_5') !!}</h3><p>{!! __('site.mazhar.quality.p_5') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/></svg></span><h3>{!! __('site.mazhar.quality.h3_6') !!}</h3><p>{!! __('site.mazhar.quality.p_6') !!}</p></article>
    </div>
  </div>
</section>

<!-- 08 · INQUIRY -->
<section class="cp-inquiry" id="inquiry" aria-labelledby="inq-h">
  <div class="wrap cp-inq-grid">
    <div class="cp-inq-text">
      <span class="eyebrow">{!! __('site.mazhar.inquiry.eyebrow') !!}</span>
      <h2 id="inq-h">{!! __('site.mazhar.inquiry.h2') !!}</h2>
      <p>{!! __('site.mazhar.inquiry.p') !!}</p>
      <ul class="cp-direct">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg><a href="https://wa.me/962787000185" target="_blank" rel="noopener" dir="ltr">+962 78 700 0185</a></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg><a href="mailto:AlraiyesCorporation@alrayees.com" dir="ltr">AlraiyesCorporation@alrayees.com</a></li>
      </ul>
    </div>
    <form class="cp-form" data-inquiry data-email="AlraiyesCorporation@alrayees.com" data-whatsapp="962787000185" data-subject="{!! __('site.mazhar.inquiry.data_subject') !!}" novalidate>
      <div class="f2">
        <div class="fld"><label for="q-name">{!! __('site.mazhar.inquiry.label') !!}</label><input id="q-name" name="name" autocomplete="name" required></div>
        <div class="fld"><label for="q-phone">{!! __('site.mazhar.inquiry.label_2') !!}</label><input id="q-phone" name="phone" type="tel" autocomplete="tel" dir="ltr" required></div>
      </div>
      <div class="f2">
        <div class="fld"><label for="q-country">{!! __('site.mazhar.inquiry.label_3') !!}</label><input id="q-country" name="city" autocomplete="address-level2" required></div>
        <div class="fld"><label for="q-prod">{!! __('site.mazhar.inquiry.label_4') !!}</label><select id="q-prod" name="service" required><option value="">{!! __('site.mazhar.inquiry.option') !!}</option><option>{!! __('site.mazhar.inquiry.option_2') !!}</option><option>{!! __('site.mazhar.inquiry.option_3') !!}</option><option>{!! __('site.mazhar.inquiry.option_4') !!}</option></select></div>
      </div>
      <fieldset class="fld cp-radios"><legend>{!! __('site.mazhar.inquiry.legend') !!}</legend>
        <label><input type="radio" name="pref" value="{!! __('site.mazhar.inquiry.value') !!}" checked><span>{!! __('site.mazhar.inquiry.value') !!}</span></label>
        <label><input type="radio" name="pref" value="{!! __('site.mazhar.inquiry.value_2') !!}"><span>{!! __('site.mazhar.inquiry.value_2') !!}</span></label>
        <label><input type="radio" name="pref" value="{!! __('site.mazhar.inquiry.value_3') !!}"><span>{!! __('site.mazhar.inquiry.value_3') !!}</span></label>
      </fieldset>
      <div class="fld"><label for="q-note">{!! __('site.mazhar.inquiry.label_5') !!}</label><textarea id="q-note" name="note" rows="3" placeholder="{!! __('site.mazhar.inquiry.hint') !!}"></textarea></div>
      <p class="form-error" role="alert" hidden></p>
      <div class="cp-form-actions">
        <button class="btn-acc" type="submit" value="whatsapp"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>{!! __('site.mazhar.inquiry.text') !!}</button>
        <button class="btn-line" type="submit" value="mail"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>{!! __('site.mazhar.inquiry.text_2') !!}</button>
      </div>
    </form>
  </div>
</section>

<!-- 09 · OTHER COMPANIES -->
<section class="cp-others band" aria-labelledby="oth-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.mazhar.others.eyebrow') !!}</span><h2 id="oth-h">{!! __('site.mazhar.others.h2') !!}</h2></div>
      <a class="link-acc" href="{{ route('home') }}#companies">{!! __('site.mazhar.others.link_acc') !!}<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! arrowPath() !!}</svg></a>
    </div>
    <div class="cp-oth-row">
      <a class="cp-oth" href="{{ route('company', 'charcoal') }}" style="--c:#F08A4B"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-charcoal.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.mazhar.others.b') !!}</b><small>{!! __('site.mazhar.others.small') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'dana') }}" style="--c:#E7A9B0"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-dana-bedding.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.mazhar.others.b_2') !!}</b><small>{!! __('site.mazhar.others.small_2') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'amtech') }}" style="--c:#5FD3C3"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-amtech.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.mazhar.others.b_3') !!}</b><small>{!! __('site.mazhar.others.small_3') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'leadwell') }}" style="--c:#7FB2FF"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-leadwell.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.mazhar.others.b_4') !!}</b><small>{!! __('site.mazhar.others.small_4') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'rays') }}" style="--c:#E9C580"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-rays.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.mazhar.others.b_5') !!}</b><small>{!! __('site.mazhar.others.small_5') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'king') }}" style="--c:#5BAEFF"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-king.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.mazhar.others.b_6') !!}</b><small>{!! __('site.mazhar.others.small_6') !!}</small></span></a>
    </div>
  </div>
</section>
