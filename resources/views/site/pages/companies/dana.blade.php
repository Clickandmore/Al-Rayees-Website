

<!-- Dana Roz. Content source: alrayees.com/dana-rose (description, 3 features, 4 target markets, WhatsApp).
     Photos are Figma AI placeholders until the client sends real product photos. -->

<!-- 01 · COMPANY HERO -->
<header class="cp-hero" id="top">
  <div class="cp-visual">
    <img class="cp-visual-img" src="{{ asset('site/assets/img/dana/hero-bedding.jpg') }}" alt="{!! __('site.dana.hero.alt') !!}" width="1024" height="1536" fetchpriority="high">
    <span class="cp-visual-shade" aria-hidden="true"></span>
    <img class="cp-index" src="{{ asset('site/assets/svg/index-02.svg') }}" alt="" width="119" height="89">
    <span class="cp-caption"><svg class="ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>{!! __('site.dana.hero.text') !!}</span>
  </div>
  <div class="wrap cp-hero-wrap">
    <div class="cp-hero-content">
      <nav class="crumbs" aria-label="{!! __('site.dana.crumbs.aria') !!}"><a href="{{ route('home') }}">{!! __('site.dana.crumbs.a') !!}</a><span aria-hidden="true">/</span><a href="{{ route('home') }}#companies">{!! __('site.dana.crumbs.a_2') !!}</a><span aria-hidden="true">/</span><span aria-current="page">{!! __('site.dana.crumbs.span') !!}</span></nav>
      <div class="cp-meta"><span class="cp-pill">{!! __('site.dana.crumbs.pill') !!}</span><span class="cp-count" dir="ltr">02 / 07</span></div>
      <h1>{!! __('site.dana.crumbs.span') !!}</h1>
      <span class="cp-en" dir="ltr">DANA ROZ</span>
      <p class="cp-sub">{!! __('site.dana.crumbs.sub') !!}</p>
      <p class="cp-lead">{!! __('site.dana.crumbs.lead') !!}</p>
      <ul class="cp-checks">
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.dana.crumbs.text') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.dana.crumbs.text_2') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.dana.crumbs.text_3') !!}</li>
        <li><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{!! __('site.dana.crumbs.text_4') !!}</li>
      </ul>
      <div class="cp-actions">
        <a class="btn-acc" href="#inquiry">{!! __('site.dana.crumbs.btn_acc') !!}<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! arrowPath() !!}</svg></a>
        <a class="btn-line" href="https://wa.me/201555663276" target="_blank" rel="noopener"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>{!! __('site.dana.crumbs.text_5') !!}</a>
      </div>
      <div class="cp-endorse"><img src="{{ asset('site/assets/svg/logo-mark-nav.svg') }}" alt="" width="14" height="25"><span>{!! __('site.dana.crumbs.span_2') !!}</span></div>
    </div>
  </div>
</header>

<!-- 02 · FACTS -->
<section class="cp-facts" aria-label="{!! __('site.dana.facts.aria') !!}">
  <div class="wrap" style="--n:4">
    <div class="cp-fact"><b>{!! __('site.dana.facts.b') !!}</b><span>{!! __('site.dana.facts.span') !!}</span></div>
    <div class="cp-fact"><b>{!! __('site.dana.facts.b_2') !!}</b><span>{!! __('site.dana.facts.span_2') !!}</span></div>
    <div class="cp-fact"><b data-count="2">2</b><span>{!! __('site.dana.facts.span_3') !!}</span></div>
    <div class="cp-fact"><b data-count="5">5</b><span>{!! __('site.dana.facts.span_4') !!}</span></div>
  </div>
</section>

<!-- 03 · ABOUT THE BRAND -->
<section class="cp-intro band" id="about-co" aria-labelledby="intro-h">
  <div class="wrap cp-intro-grid">
    <div class="cp-intro-content">
      <span class="eyebrow">{!! __('site.dana.intro.eyebrow') !!}</span>
      <h2 id="intro-h">{!! __('site.dana.intro.h2') !!}<br>{!! __('site.dana.intro.br') !!}</h2>
      <p class="cp-text">{!! __('site.dana.intro.text') !!}</p>
      <ul class="cp-points">
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/></svg></span><span><b>{!! __('site.dana.intro.b') !!}</b><span>{!! __('site.dana.intro.span') !!}</span></span></li>
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg></span><span><b>{!! __('site.dana.intro.b_2') !!}</b><span>{!! __('site.dana.intro.span_2') !!}</span></span></li>
        <li><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/></svg></span><span><b>{!! __('site.dana.intro.b_3') !!}</b><span>{!! __('site.dana.intro.span_3') !!}</span></span></li>
      </ul>
    </div>
    <div class="cp-media">
      <span class="cp-media-frame" aria-hidden="true"></span>
      <div class="cp-media-main"><img src="{{ asset('site/assets/img/dana/coverta-hands.jpg') }}" alt="{!! __('site.dana.intro.alt') !!}" width="1200" height="800" loading="lazy"></div>
      <div class="cp-media-inset"><img src="{{ asset('site/assets/img/dana/coverta-set.jpg') }}" alt="{!! __('site.dana.intro.alt_2') !!}" width="900" height="900" loading="lazy"></div>
      <span class="cp-media-cap"><svg class="ic" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>{!! __('site.dana.intro.text_2') !!}</span>
    </div>
  </div>
</section>

<!-- 04 · COLLECTIONS -->
<section class="cp-products band" id="products" aria-labelledby="prod-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.dana.products.eyebrow') !!}</span><h2 id="prod-h">{!! __('site.dana.products.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.dana.products.sec_lead') !!}</p>
    </div>
    <div class="cp-prod-grid">
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/dana/coverta-set.jpg') }}" alt="{!! __('site.dana.products.alt') !!}" width="900" height="900" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">01</span>
          <h3>{!! __('site.dana.products.h3') !!}</h3>
          <p>{!! __('site.dana.products.p') !!}</p>
          <div class="cp-tags"><span>{!! __('site.dana.products.span') !!}</span><span>{!! __('site.dana.products.span_2') !!}</span></div>
        </div>
      </article>
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/dana/carpet-printed.jpg') }}" alt="{!! __('site.dana.products.alt_2') !!}" width="900" height="900" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">02</span>
          <h3>{!! __('site.dana.products.h3_2') !!}</h3>
          <p>{!! __('site.dana.products.p_2') !!}</p>
          <div class="cp-tags"><span>{!! __('site.dana.products.span_3') !!}</span><span>{!! __('site.dana.products.span_4') !!}</span></div>
        </div>
      </article>
      <article class="cp-prod">
        <div class="cp-prod-img"><img src="{{ asset('site/assets/img/dana/carpet-modern.jpg') }}" alt="{!! __('site.dana.products.alt_3') !!}" width="1024" height="1024" loading="lazy"></div>
        <div class="cp-prod-body">
          <span class="cp-prod-n" dir="ltr">03</span>
          <h3>{!! __('site.dana.products.h3_3') !!}</h3>
          <p>{!! __('site.dana.products.p_3') !!}</p>
          <div class="cp-tags"><span>{!! __('site.dana.products.span_3') !!}</span><span>{!! __('site.dana.products.span_5') !!}</span></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- 05 · WHAT SETS US APART + MARKETS -->
<section class="cp-quality band" id="quality" aria-labelledby="qual-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.dana.quality.eyebrow') !!}</span><h2 id="qual-h">{!! __('site.dana.quality.h2') !!}</h2></div>
      <p class="sec-lead">{!! __('site.dana.quality.sec_lead') !!}</p>
    </div>
    <div class="cp-q-grid" style="--n:3">
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><path d="m3.3 7 7.703 4.734a2 2 0 0 0 1.994 0L20.7 7"/><path d="m7.5 4.27 9 5.15"/></svg></span><h3>{!! __('site.dana.quality.h3') !!}</h3><p>{!! __('site.dana.quality.p') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg></span><h3>{!! __('site.dana.quality.h3_2') !!}</h3><p>{!! __('site.dana.quality.p_2') !!}</p></article>
      <article class="cp-q"><span class="ibox cp-ibox"><svg class="ic" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"/><circle cx="12" cy="8" r="6"/></svg></span><h3>{!! __('site.dana.quality.h3_3') !!}</h3><p>{!! __('site.dana.quality.p_3') !!}</p></article>
    </div>
    <div class="cp-ship">
      <div class="cp-ship-terms">
        <span class="eyebrow">{!! __('site.dana.quality.eyebrow_2') !!}</span>
        <h3>{!! __('site.dana.quality.h3_4') !!}</h3>
        <dl>
          <div><dt>{!! __('site.dana.quality.dt') !!}</dt><dd><a href="https://wa.me/201555663276" target="_blank" rel="noopener" dir="ltr">+20 155 566 3276</a></dd></div>
          <div><dt>{!! __('site.dana.quality.dt_2') !!}</dt><dd><a href="mailto:AlraiyesCorporation@alrayees.com" dir="ltr">AlraiyesCorporation@alrayees.com</a></dd></div>
          <div><dt>{!! __('site.dana.quality.dt_3') !!}</dt><dd>{!! __('site.dana.quality.dd') !!}</dd></div>
        </dl>
      </div>
      <div class="cp-ship-markets">
        <span class="eyebrow">{!! __('site.dana.quality.eyebrow_3') !!}</span>
        <h3>{!! __('site.dana.quality.h3_5') !!}</h3>
        <div class="cp-mk"><span>{!! __('site.dana.quality.span') !!}</span><span>{!! __('site.dana.quality.span_2') !!}</span><span>{!! __('site.dana.quality.span_3') !!}</span><span>{!! __('site.dana.quality.span_4') !!}</span><span>{!! __('site.dana.quality.span_5') !!}</span></div>
      </div>
    </div>
  </div>
</section>

<!-- 06 · INQUIRY -->
<section class="cp-inquiry" id="inquiry" aria-labelledby="inq-h">
  <div class="wrap cp-inq-grid">
    <div class="cp-inq-text">
      <span class="eyebrow">{!! __('site.dana.inquiry.eyebrow') !!}</span>
      <h2 id="inq-h">{!! __('site.dana.inquiry.h2') !!}</h2>
      <p>{!! __('site.dana.inquiry.p') !!}</p>
      <ul class="cp-direct">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg><a href="https://wa.me/201555663276" target="_blank" rel="noopener" dir="ltr">+20 155 566 3276</a></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg><a href="mailto:AlraiyesCorporation@alrayees.com" dir="ltr">AlraiyesCorporation@alrayees.com</a></li>
      </ul>
    </div>
    <form class="cp-form" data-inquiry data-email="AlraiyesCorporation@alrayees.com" data-whatsapp="201555663276" data-subject="{!! __('site.dana.inquiry.data_subject') !!}" novalidate>
      <div class="f2">
        <div class="fld"><label for="q-name">{!! __('site.dana.inquiry.label') !!}</label><input id="q-name" name="name" autocomplete="name" required></div>
        <div class="fld"><label for="q-phone">{!! __('site.dana.inquiry.label_2') !!}</label><input id="q-phone" name="phone" type="tel" autocomplete="tel" dir="ltr"></div>
      </div>
      <div class="f2">
        <div class="fld"><label for="q-country">{!! __('site.dana.inquiry.label_3') !!}</label><input id="q-country" name="country" autocomplete="country-name" required></div>
        <div class="fld"><label for="q-prod">{!! __('site.dana.inquiry.label_4') !!}</label><select id="q-prod" name="product" required><option value="">{!! __('site.dana.inquiry.option') !!}</option><option>{!! __('site.dana.inquiry.option_2') !!}</option><option>{!! __('site.dana.inquiry.option_3') !!}</option><option>{!! __('site.dana.inquiry.option_4') !!}</option></select></div>
      </div>
      <div class="fld"><label for="q-qty">{!! __('site.dana.inquiry.label_5') !!}</label><input id="q-qty" name="qty" placeholder="{!! __('site.dana.inquiry.hint') !!}"></div>
      <fieldset class="fld cp-radios"><legend>{!! __('site.dana.inquiry.legend') !!}</legend>
        <label><input type="radio" name="use" value="{!! __('site.dana.inquiry.value') !!}" checked><span>{!! __('site.dana.inquiry.value') !!}</span></label>
        <label><input type="radio" name="use" value="{!! __('site.dana.inquiry.value_2') !!}"><span>{!! __('site.dana.inquiry.value_2') !!}</span></label>
        <label><input type="radio" name="use" value="{!! __('site.dana.inquiry.value_3') !!}"><span>{!! __('site.dana.inquiry.value_3') !!}</span></label>
      </fieldset>
      <div class="fld"><label for="q-note">{!! __('site.dana.inquiry.label_6') !!}</label><textarea id="q-note" name="note" rows="3" placeholder="{!! __('site.dana.inquiry.hint_2') !!}"></textarea></div>
      <p class="form-error" role="alert" hidden></p>
      <div class="cp-form-actions">
        <button class="btn-acc" type="submit" value="whatsapp"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>{!! __('site.dana.inquiry.text') !!}</button>
        <button class="btn-line" type="submit" value="mail"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>{!! __('site.dana.inquiry.text_2') !!}</button>
      </div>
    </form>
  </div>
</section>

<!-- 07 · OTHER COMPANIES -->
<section class="cp-others band" aria-labelledby="oth-h">
  <div class="wrap">
    <div class="sec-head">
      <div class="sec-title"><span class="eyebrow">{!! __('site.dana.others.eyebrow') !!}</span><h2 id="oth-h">{!! __('site.dana.others.h2') !!}</h2></div>
      <a class="link-acc" href="{{ route('home') }}#companies">{!! __('site.dana.others.link_acc') !!}<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! arrowPath() !!}</svg></a>
    </div>
    <div class="cp-oth-row">
      <a class="cp-oth" href="{{ route('company', 'charcoal') }}" style="--c:#F08A4B"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-charcoal.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.dana.others.b') !!}</b><small>{!! __('site.dana.others.small') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'amtech') }}" style="--c:#5FD3C3"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-amtech.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.dana.others.b_2') !!}</b><small>{!! __('site.dana.others.small_2') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'leadwell') }}" style="--c:#7FB2FF"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-leadwell.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.dana.others.b_3') !!}</b><small>{!! __('site.dana.others.small_3') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'mazhar') }}" style="--c:#8FD3A8"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-mazhar.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.dana.others.b_4') !!}</b><small>{!! __('site.dana.others.small_4') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'rays') }}" style="--c:#E9C580"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-rays.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.dana.others.b_5') !!}</b><small>{!! __('site.dana.others.small_5') !!}</small></span></a>
      <a class="cp-oth" href="{{ route('company', 'king') }}" style="--c:#5BAEFF"><span class="cp-oth-img"><img src="{{ asset('site/assets/img/co-king.jpg') }}" alt="" loading="lazy" width="400" height="300"></span><span class="cp-oth-body"><i></i><b>{!! __('site.dana.others.b_6') !!}</b><small>{!! __('site.dana.others.small_6') !!}</small></span></a>
    </div>
  </div>
</section>
