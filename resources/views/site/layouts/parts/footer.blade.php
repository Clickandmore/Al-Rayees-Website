<footer class="footer">
  <div class="wrap">
    <div class="f-top">
      <div class="f-brand">
        <div class="f-logo"><img src="{{ asset('site/assets/svg/logo-mark-footer.svg') }}" alt="" width="32" height="56"><span><b>{!! __('layout.footer.footer.b') !!}</b><span>{!! __('layout.footer.footer.span') !!}</span></span></div>
        <p class="f-tag">{!! __('layout.footer.footer.tag') !!}<br>{!! __('layout.footer.footer.br') !!}</p>
      </div>
      <div class="f-col"><h4>{!! __('layout.footer.footer.h4') !!}</h4><a href="{{ $homeHash }}#co-charcoal" class="f-link"><span class="f-dot" style="background:#F08A4B"></span>{!! __('layout.footer.footer.text') !!}</a><a href="{{ $homeHash }}#co-dana" class="f-link"><span class="f-dot" style="background:#E7A9B0"></span>{!! __('layout.footer.footer.text_2') !!}</a><a href="{{ $homeHash }}#co-amtech" class="f-link"><span class="f-dot" style="background:#5FD3C3"></span>{!! __('layout.footer.footer.text_3') !!}</a><a href="{{ $homeHash }}#co-leadwell" class="f-link"><span class="f-dot" style="background:#7FB2FF"></span>{!! __('layout.footer.footer.text_4') !!}</a><a href="{{ $homeHash }}#co-mazhar" class="f-link"><span class="f-dot" style="background:#8FD3A8"></span>{!! __('layout.footer.footer.text_5') !!}</a><a href="{{ $homeHash }}#co-rays" class="f-link"><span class="f-dot" style="background:#E3B77A"></span>{!! __('layout.footer.footer.text_6') !!}</a></div>
      <div class="f-col"><h4>{!! __('layout.footer.footer.h4_2') !!}</h4>
        <a class="f-link" href="{{ $homeHash }}#about">{!! __('layout.footer.footer.link') !!}</a><a class="f-link" href="{{ $homeHash }}#presence">{!! __('layout.footer.footer.link_2') !!}</a><a class="f-link" href="{{ $homeHash }}#about">{!! __('layout.footer.footer.link_3') !!}</a><a class="f-link" href="#top">{!! __('layout.footer.footer.link_4') !!}</a><a class="f-link" href="{{ $homeHash }}#contact">{!! __('layout.footer.footer.link_5') !!}</a>
      </div>
      <div class="f-col"><h4>{!! __('layout.footer.footer.h4_3') !!}</h4>
        <span class="f-link"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg><span dir="ltr">AlraiyesCorporation@alrayees.com</span></span>
        <span class="f-link"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span><span dir="ltr">+962 78 299 0001</span>{!! __('layout.footer.footer.text_7') !!}</span></span>
        <span class="f-link"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span><span dir="ltr">+63 961 641 6818</span>{!! __('layout.footer.footer.text_8') !!}</span></span>
        <span class="f-link"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>{!! __('layout.footer.footer.text_9') !!}</span>
      </div>
    </div>
    <div class="f-bar">
      <span>{!! __('layout.footer.footer.span_2') !!}</span>
      <div class="f-legal">
        <a href="#top">{!! __('layout.footer.footer.a') !!}</a><a href="#top">{!! __('layout.footer.footer.a_2') !!}</a><a class="en" href="{{ localeSwitchUrl($altLocale) }}" lang="{{ $altLocale }}" hreflang="{{ $altLocale }}">{{ $altNative }}</a>
        <a class="to-top" href="#top" aria-label="{!! __('layout.footer.footer.aria') !!}"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg></a>
      </div>
    </div>
  </div>
</footer>
