

<!-- Leadwell International. Content source: alrayees.com/leadwell (about, POEA licence, 4 worker categories, 6 target markets,
     president, Manila contacts). Photos are Figma AI placeholders until the client sends real photos.
     The 4-step "how it works" flow is a generic description of the end-to-end support the old site mentions: confirm with the client. -->

<!-- 01 · COMPANY HERO -->
<header class="cp-hero" id="top">
  <div class="cp-visual">
    <img class="cp-visual-img" src="{{ asset('site/assets/img/leadwell/hero-office.jpg') }}" alt="{!! __('site.leadwell.hero.alt') !!}" width="733" height="1100" fetchpriority="high">
    <span class="cp-visual-shade" aria-hidden="true"></span>
    <img class="cp-index" src="{{ asset('site/assets/svg/index-04.svg') }}" alt="" width="119" height="89">
    <span class="cp-caption"><svg class="ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>{!! __('site.leadwell.hero.text') !!}</span>
  </div>
  <div class="wrap cp-hero-wrap">
    <div class="cp-hero-content">
      <nav class="crumbs" aria-label="{!! __('site.leadwell.crumbs.aria') !!}"><a href="{{ route('home') }}">{!! __('site.leadwell.crumbs.a') !!}</a><span aria-hidden="true">/</span><a href="{{ route('home') }}#companies">{!! __('site.leadwell.crumbs.a_2') !!}</a><span aria-hidden="true">/</span><span aria-current="page">{!! __('site.leadwell.crumbs.span') !!}</span></nav>
      <div class="cp-meta"><span class="cp-pill">{!! __('site.leadwell.crumbs.pill') !!}</span><span class="cp-count" dir="ltr">04 / 07</span></div>
      <h1>{!! __('site.leadwell.crumbs.span') !!}</h1>
      <span class="cp-en" dir="ltr">LEADWELL INTERNATIONAL</span>
      <p class="cp-sub">{!! __('site.leadwell.crumbs.sub') !!}</p>
      <p class="cp-lead">{!! __('site.leadwell.crumbs.lead') !!}</p>
      <ul class="cp-checks">
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.leadwell.crumbs.text') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.leadwell.crumbs.text_2') !!} <span dir="ltr">27</span> {!! __('site.leadwell.crumbs.text_3') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.leadwell.crumbs.text_4') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.leadwell.crumbs.text_5') !!}</li>
      </ul>
      <div class="cp-actions">
        <a class="btn-acc" href="#inquiry">{!! __('site.leadwell.crumbs.btn_acc') !!}<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! arrowPath() !!}</svg></a>
        <a class="btn-line" href="https://wa.me/939173143177" target="_blank" rel="noopener"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>{!! __('site.leadwell.crumbs.text_6') !!}</a>
      </div>
      <div class="cp-endorse"><img src="{{ asset('site/assets/svg/logo-mark-nav.svg') }}" alt="" width="14" height="25"><span>{!! __('site.leadwell.crumbs.span_2') !!}</span></div>
    </div>
  </div>
</header>

<!-- 02 · FACTS -->
<section class="cp-facts" aria-label="{!! __('site.leadwell.facts.aria') !!}">
  <div class="wrap" style="--n:4">
    <div class="cp-fact"><b dir="ltr">1996</b><span>{!! __('site.leadwell.facts.span') !!}</span></div>
    <div class="cp-fact"><b data-count="27" data-prefix="+" dir="ltr">+27</b><span>{!! __('site.leadwell.facts.span_2') !!}</span></div>
    <div class="cp-fact"><b data-count="4">4</b><span>{!! __('site.leadwell.facts.span_3') !!}</span></div>
    <div class="cp-fact"><b data-count="9">9</b><span>{!! __('site.leadwell.facts.span_4') !!}</span></div>
  </div>
</section>

<!-- 03 · ABOUT -->
<section class="cp-intro band" id="about-co" aria-labelledby="intro-h">
  <div class="wrap cp-intro-grid">
    <div class="cp-intro-content">
      <span class="eyebrow">{!! __('site.leadwell.intro.eyebrow') !!}</span>
      <h2 id="intro-h">{!! __('site.leadwell.intro.h2') !!}<br>{!! __('site.leadwell.intro.br') !!}</h2>
      <p class="cp-text">{!! __('site.leadwell.intro.text') !!}</p>
      <ul class="cp-points">
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg></span><span><b>{!! __('site.leadwell.intro.b') !!}</b><span>{!! __('site.leadwell.intro.span') !!}</span></span></li>
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg></span><span><b>{!! __('site.leadwell.intro.b_2') !!}</b><span>{!! __('site.leadwell.intro.span_2') !!}</span></span></li>
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg></span><span><b>{!! __('site.leadwell.intro.b_3') !!}</b><span>{!! __('site.leadwell.intro.span_3') !!}</span></span></li>
      </ul>
    </div>
    <div class="cp-media">
      <span class="cp-media-frame" aria-hidden="true"></span>
      <div class="cp-media-main"><img src="{{ asset('site/assets/img/leadwell/professional.jpg') }}" alt="{!! __('site.leadwell.intro.alt') !!}" width="1100" height="825" loading="lazy"></div>
      <div class="cp-media-inset"><img src="{{ asset('site/assets/img/leadwell/medical.jpg') }}" alt="{!! __('site.leadwell.intro.alt_2') !!}" width="1100" height="825" loading="lazy" style="object-position:30% 50%"></div>
      <span class="cp-media-cap"><svg class="ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>{!! __('site.leadwell.intro.text_2') !!}</span>
    </div>
  </div>
</section>

<!-- 04 · WORKER CATEGORIES -->
<section class="cp-products band" id="sectors" aria-labelledby="prod-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.leadwell.products.eyebrow') !!}</span><h2 id="prod-h">{!! __('site.leadwell.products.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.leadwell.products.sec_lead') !!}</p>
    </div>
    <div class="cp-prod-grid" style="--n:4">
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/leadwell/domestic.jpg') }}" alt="{!! __('site.leadwell.products.alt') !!}" width="1100" height="825" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">01</span>
          <h3>{!! __('site.leadwell.products.h3') !!}</h3>
          <p>{!! __('site.leadwell.products.p') !!}</p>
        </div>
      </article>
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/leadwell/trades.jpg') }}" alt="{!! __('site.leadwell.products.alt_2') !!}" width="1100" height="825" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">02</span>
          <h3>{!! __('site.leadwell.products.h3_2') !!}</h3>
          <p>{!! __('site.leadwell.products.p_2') !!}</p>
        </div>
      </article>
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/leadwell/medical.jpg') }}" alt="{!! __('site.leadwell.products.alt_3') !!}" width="1100" height="825" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">03</span>
          <h3>{!! __('site.leadwell.products.h3_3') !!}</h3>
          <p>{!! __('site.leadwell.products.p_3') !!}</p>
        </div>
      </article>
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/leadwell/professional.jpg') }}" alt="{!! __('site.leadwell.products.alt_4') !!}" width="1100" height="825" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">04</span>
          <h3>{!! __('site.leadwell.products.h3_4') !!}</h3>
          <p>{!! __('site.leadwell.products.p_4') !!}</p>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- 05 · HOW IT WORKS -->
<section class="cp-process band" id="process" aria-labelledby="proc-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.leadwell.process.eyebrow') !!}</span><h2 id="proc-h">{!! __('site.leadwell.process.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.leadwell.process.sec_lead') !!}</p>
    </div>
    <ol class="cp-steps" style="--n:4">
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></span><b>{!! __('site.leadwell.process.b') !!}</b><span>{!! __('site.leadwell.process.span') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg></span><b>{!! __('site.leadwell.process.b_2') !!}</b><span>{!! __('site.leadwell.process.span_2') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7"/><path d="m7.5 4.27 9 5.15"/></svg></span><b>{!! __('site.leadwell.process.b_3') !!}</b><span>{!! __('site.leadwell.process.span_3') !!}</span></li>
      <li class="cp-step"><span class="cp-step-n"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg></span><b>{!! __('site.leadwell.process.b_4') !!}</b><span>{!! __('site.leadwell.process.span_4') !!}</span></li>
    </ol>
  </div>
</section>

<!-- 06 · LICENCES + MARKETS -->
<section class="cp-quality band" id="quality" aria-labelledby="qual-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.leadwell.quality.eyebrow') !!}</span><h2 id="qual-h">{!! __('site.leadwell.quality.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.leadwell.quality.sec_lead') !!}</p>
    </div>
    <div class="cp-q-grid">
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></span><h3>{!! __('site.leadwell.quality.h3') !!}</h3><p>{!! __('site.leadwell.quality.p') !!} <span dir="ltr">121-LB-061918-R</span>.</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg></span><h3>{!! __('site.leadwell.quality.h3_2') !!}</h3><p>{!! __('site.leadwell.quality.p_2') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg></span><h3>{!! __('site.leadwell.quality.h3_3') !!}</h3><p>{!! __('site.leadwell.quality.p_3') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg></span><h3>{!! __('site.leadwell.quality.h3_4') !!}</h3><p>{!! __('site.leadwell.quality.p_4') !!}</p></article>
    </div>
    <div class="cp-ship">
      <div class="cp-ship-terms">
        <span class="eyebrow">{!! __('site.leadwell.quality.eyebrow_2') !!}</span>
        <h3>{!! __('site.leadwell.quality.h3_5') !!}</h3>
        <dl>
          <div><dt>{!! __('site.leadwell.quality.dt') !!}</dt><dd>{!! __('site.leadwell.quality.dd') !!}</dd></div>
          <div><dt>{!! __('site.leadwell.quality.dt_2') !!}</dt><dd><a href="tel:+6322444937" dir="ltr" style="display:block">(632) 244-4937</a><a href="tel:+6322439616" dir="ltr" style="display:block">(632) 243-9616</a><a href="tel:+639100000050" dir="ltr" style="display:block">+63 910 000 0050</a></dd></div>
          <div><dt>{!! __('site.leadwell.quality.dt_3') !!}</dt><dd><a href="mailto:leadwellinternational1996@gmail.com" dir="ltr">leadwellinternational1996@gmail.com</a></dd></div>
          <div><dt>{!! __('site.leadwell.quality.dt_4') !!}</dt><dd dir="ltr">Ms. Rojemaya L. Raiyes</dd></div>
        </dl>
      </div>
      <div class="cp-ship-markets">
        <span class="eyebrow">{!! __('site.leadwell.quality.eyebrow_3') !!}</span>
        <h3>{!! __('site.leadwell.quality.h3_6') !!}</h3>
        <div class="cp-mk"><span>{!! __('site.leadwell.quality.span') !!}</span><span>{!! __('site.leadwell.quality.span_2') !!}</span><span>{!! __('site.leadwell.quality.span_3') !!}</span><span>{!! __('site.leadwell.quality.span_4') !!}</span><span>{!! __('site.leadwell.quality.span_5') !!}</span><span>{!! __('site.leadwell.quality.span_6') !!}</span><span>{!! __('site.leadwell.quality.span_7') !!}</span><span>{!! __('site.leadwell.quality.span_8') !!}</span><span>{!! __('site.leadwell.quality.span_9') !!}</span></div>
      </div>
    </div>
  </div>
</section>

<!-- 07 · INQUIRY -->
<section class="cp-inquiry" id="inquiry" aria-labelledby="inq-h">
  <div class="wrap cp-inq-grid">
    <div class="cp-inq-text">
      <span class="eyebrow">{!! __('site.leadwell.inquiry.eyebrow') !!}</span>
      <h2 id="inq-h">{!! __('site.leadwell.inquiry.h2') !!}</h2>
      <p>{!! __('site.leadwell.inquiry.p') !!}</p>
      <ul class="cp-direct">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg><a href="mailto:leadwellinternational1996@gmail.com" dir="ltr">leadwellinternational1996@gmail.com</a></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><a href="tel:+6322444937" dir="ltr">(632) 244-4937</a></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><a href="tel:+6322439616" dir="ltr">(632) 243-9616</a></li>
      </ul>
    </div>
    <form class="cp-form" data-inquiry data-email="leadwellinternational1996@gmail.com" data-subject="{!! __('site.leadwell.inquiry.data_subject') !!}" novalidate>
      <div class="f2">
        <div class="fld"><label for="q-name">{!! __('site.leadwell.inquiry.label') !!}</label><input id="q-name" name="name" autocomplete="name" required></div>
        <div class="fld"><label for="q-co">{!! __('site.leadwell.inquiry.label_2') !!}</label><input id="q-co" name="company" autocomplete="organization" required></div>
      </div>
      <div class="f2">
        <div class="fld"><label for="q-country">{!! __('site.leadwell.inquiry.label_3') !!}</label><input id="q-country" name="country" autocomplete="country-name" required></div>
        <div class="fld"><label for="q-phone">{!! __('site.leadwell.inquiry.label_4') !!}</label><input id="q-phone" name="phone" type="tel" autocomplete="tel" dir="ltr"></div>
      </div>
      <div class="f2">
        <div class="fld"><label for="q-prod">{!! __('site.leadwell.inquiry.label_5') !!}</label><select id="q-prod" name="category" required><option value="">{!! __('site.leadwell.inquiry.option') !!}</option><option>{!! __('site.leadwell.inquiry.option_2') !!}</option><option>{!! __('site.leadwell.inquiry.option_3') !!}</option><option>{!! __('site.leadwell.inquiry.option_4') !!}</option><option>{!! __('site.leadwell.inquiry.option_5') !!}</option></select></div>
        <div class="fld"><label for="q-qty">{!! __('site.leadwell.inquiry.label_6') !!}</label><input id="q-qty" name="qty" inputmode="numeric" placeholder="{!! __('site.leadwell.inquiry.hint') !!}"></div>
      </div>
      <fieldset class="fld cp-radios"><legend>{!! __('site.leadwell.inquiry.legend') !!}</legend>
        <label><input type="radio" name="when" value="{!! __('site.leadwell.inquiry.value') !!}" checked><span>{!! __('site.leadwell.inquiry.value') !!}</span></label>
        <label><input type="radio" name="when" value="{!! __('site.leadwell.inquiry.value_2') !!}"><span>{!! __('site.leadwell.inquiry.value_2') !!}</span></label>
        <label><input type="radio" name="when" value="{!! __('site.leadwell.inquiry.value_3') !!}"><span>{!! __('site.leadwell.inquiry.value_3') !!}</span></label>
      </fieldset>
      <div class="fld"><label for="q-note">{!! __('site.leadwell.inquiry.label_7') !!}</label><textarea id="q-note" name="note" rows="3" placeholder="{!! __('site.leadwell.inquiry.hint_2') !!}"></textarea></div>
      <p class="form-error" role="alert" hidden></p>
      <div class="cp-form-actions">
        <button class="btn-acc" type="submit" value="mail"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>{!! __('site.leadwell.inquiry.text') !!}</button>
        <a class="btn-line" href="https://wa.me/939173143177" target="_blank" rel="noopener"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>{!! __('site.leadwell.inquiry.text_2') !!}</a>
      </div>
    </form>
  </div>
</section>

<!-- 08 · OTHER COMPANIES -->
<section class="cp-others band" aria-labelledby="oth-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.leadwell.others.eyebrow') !!}</span><h2 id="oth-h">{!! __('site.leadwell.others.h2') !!}</h2></div>
      <a class="link-acc" href="{{ route('home') }}#companies">{!! __('site.leadwell.others.link_acc') !!}<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! arrowPath() !!}</svg></a>
    </div>
    <div class="cp-oth-row">
      <a class="cp-oth" href="{{ route('company', 'charcoal') }}" style="--c:#F08A4B"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-charcoal.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.leadwell.others.b') !!}</b><small>{!! __('site.leadwell.others.small') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'dana') }}" style="--c:#E7A9B0"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-dana-bedding.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.leadwell.others.b_2') !!}</b><small>{!! __('site.leadwell.others.small_2') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'amtech') }}" style="--c:#5FD3C3"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-amtech.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.leadwell.others.b_3') !!}</b><small>{!! __('site.leadwell.others.small_3') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'mazhar') }}" style="--c:#8FD3A8"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-mazhar.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.leadwell.others.b_4') !!}</b><small>{!! __('site.leadwell.others.small_4') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'rays') }}" style="--c:#E9C580"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-rays.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.leadwell.others.b_5') !!}</b><small>{!! __('site.leadwell.others.small_5') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'king') }}" style="--c:#5BAEFF"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-king.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.leadwell.others.b_6') !!}</b><small>{!! __('site.leadwell.others.small_6') !!}</small></span></a>
    </div>
  </div>
</section>
