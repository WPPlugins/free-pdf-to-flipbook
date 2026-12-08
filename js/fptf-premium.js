(function($){
  const fptfT = (key, fallback) => (window.FPTF_TEXTS_PREMIUM && window.FPTF_TEXTS_PREMIUM[key]) || fallback;
  const isPremium     = !!(window.FPTF_PREMIUM && (FPTF_PREMIUM.isPremium===1 || FPTF_PREMIUM.isPremium==='1' || FPTF_PREMIUM.isPremium===true));
  const logoUrl       = (window.FPTF_PREMIUM && FPTF_PREMIUM.logoUrl) || '';
  const hideFreeBadge = !!(window.FPTF_PREMIUM && (FPTF_PREMIUM.hideFreeBadge===1 || FPTF_PREMIUM.hideFreeBadge==='1'));
  const enableLogo    = !!(window.FPTF_PREMIUM && (FPTF_PREMIUM.enableLogo===1 || FPTF_PREMIUM.enableLogo==='1'));
  const showPagebar   = !!(window.FPTF_PREMIUM && (FPTF_PREMIUM.showPagebar===1 || FPTF_PREMIUM.showPagebar==='1'));
  const SEL          = (window.FPTF_PREMIUM && FPTF_PREMIUM.flipbookSelector) || '.fptf-magazine';

  function onReadyTurn($fb, cb, timeoutMs){
    const start = Date.now();
    const timer = setInterval(function(){
      try {
        if ($fb.length && typeof $fb.turn === 'function' && $fb.turn('pages')) {
          clearInterval(timer); cb($fb); return;
        }
      } catch(e){}
      if (Date.now() - start > (timeoutMs||12000)) { clearInterval(timer); cb($fb); }
    }, 200);
  }

  function ensureOverlay($fb){
    let $wrap = $fb.closest('.fptf-magazine-viewport');
    if (!$wrap.length) $wrap = $fb;
    if (!$wrap.css('position') || $wrap.css('position') === 'static') $wrap.css('position','relative');
    let $overlay = $wrap.find('.fptf-overlay-wrap').first();
    if (!$overlay.length) $overlay = $('<div class="fptf-overlay-wrap" aria-hidden="true"></div>').appendTo($wrap);
    return $overlay;
  }

  function buildBrandBadge(){
    const $b = $('<div class="fptf-brand-badge"></div>');
    if (!isPremium) {
      $b.text(fptfT('free_badge','Free PDF to Flipbook'));
      return $b;
    }
    if (enableLogo && logoUrl) {
      $b.addClass('fptf-brand-badge--logo');
      $b.append($('<img>').attr('src', logoUrl).attr('alt','Logo'));
      return $b;
    }
    if (hideFreeBadge) return $('<div></div>');
    $b.text(fptfT('free_badge','Free PDF to Flipbook'));
    return $b;
  }

  function buildPagebar(total){
    const $bar = $('<div class="fptf-pagebar"></div>');
    const $counter = $('<span class="fptf-counter">1/ '+(total||'?')+'</span>');
    const $inputWrap = $('<div class="fptf-jump-wrap"></div>');
    const $input = $('<input class="fptf-jump-input" type="number" min="1" step="1" inputmode="numeric" placeholder="Pag">');
     $input.attr('placeholder', fptfT('page_abbr', 'Pg'));
    if (total) $input.attr('max', String(total));
    const $btn = $('<button class="fptf-jump-btn" type="button">Go</button>');

    $btn.text(fptfT('go', 'Go'));
    function jumpToPage($fb){
      let p = parseInt($input.val(), 10);
      if (!isFinite(p)) return;
      const $wrap = $fb.closest('.fptf-magazine-viewport');
      const max = parseInt($wrap.attr('data-fptf-real-pages'), 10) || ($fb.turn && $fb.turn('pages')) || total || 1;
      p = Math.max(1, Math.min(p, max));
      try { $fb.turn('page', p); } catch(e) {}
    }

    $inputWrap.append($input, $btn);
    $bar.append($counter, $inputWrap);
    return { $bar, $counter, $input, $btn, jumpToPage };
  }

  function sizeLogo($overlay){
    try{
      const $img = $overlay.find('.fptf-brand-badge--logo img');
      if(!$img.length) return;
      const h = $overlay.height() || ($overlay[0] && $overlay[0].offsetHeight) || 0;
      const w = $overlay.width() || ($overlay[0] && $overlay[0].offsetWidth) || 0;
      if(!h || !w) return;
      const maxH = Math.round(h * 0.11);
      const maxW = Math.round(w * 0.18);
      $img.css({ 'max-height': maxH+'px', 'max-width': maxW+'px' });
    }catch(e){}
  }

  function initOne($fb){
    onReadyTurn($fb, function($realFb){
      const $overlay = ensureOverlay($realFb);
      const $brand = buildBrandBadge();
      if ($brand.length) {
        $overlay.append($brand);
      }
      sizeLogo($overlay);

      let counterUI = null;
      if (isPremium && showPagebar) {
        const $wrap = $realFb.closest('.fptf-magazine-viewport');
        const total = parseInt($wrap.attr('data-fptf-real-pages'), 10) || (($realFb.turn && $realFb.turn('pages')) || null);
        counterUI = buildPagebar(total);
        $overlay.append(counterUI.$bar);
        counterUI.$btn.on('click', function(){ counterUI.jumpToPage($realFb); });
        counterUI.$input.on('keydown', function(e){
          if (e.key === 'Enter') {
            e.preventDefault();
            counterUI.jumpToPage($realFb);
          }
        });
      }

      function updateCounter(page){
        sizeLogo($overlay);
        if (!counterUI) return;
        try {
          const $wrap = $realFb.closest('.fptf-magazine-viewport');
          const total = parseInt($wrap.attr('data-fptf-real-pages'), 10) || (($realFb.turn && $realFb.turn('pages')) || 0);
          counterUI.$input.attr('max', total || 1);
          if (page == null && $realFb.turn) page = $realFb.turn('page');
          page = Math.min(page || 1, total || page || 1);
          counterUI.$counter.text((page||1) + '/' + (total||'?'));
        } catch(e) {}
      }

      if ($realFb.turn) {
        $realFb.bind('turned', function(e, page){ updateCounter(page); });
        setTimeout(function(){ try{ updateCounter($realFb.turn('page')); }catch(e){} }, 300);
      } else {
        setInterval(function(){ updateCounter(); }, 500);
      }

      $(window).on('resize', function(){ sizeLogo($overlay); });
    });
  }

  function init(){
    $(SEL).each(function(){ initOne($(this)); });
  }

  if (document.readyState === 'complete' || document.readyState === 'interactive') setTimeout(init, 0);
  else document.addEventListener('DOMContentLoaded', init);
})(jQuery);
