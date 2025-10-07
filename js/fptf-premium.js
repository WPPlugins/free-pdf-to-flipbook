
(function($){
 // try{ console.log('FPTF_PREMIUM', window.FPTF_PREMIUM); }catch(e){}
  const SEL = (window.FPTF_PREMIUM && FPTF_PREMIUM.flipbookSelector) || '#fptf-flipbook';
  const isPremium     = !!(window.FPTF_PREMIUM && (FPTF_PREMIUM.isPremium===1 || FPTF_PREMIUM.isPremium==='1' || FPTF_PREMIUM.isPremium===true));
  const logoUrl       = (window.FPTF_PREMIUM && FPTF_PREMIUM.logoUrl) || '';
  const hideFreeBadge = !!(window.FPTF_PREMIUM && (FPTF_PREMIUM.hideFreeBadge===1 || FPTF_PREMIUM.hideFreeBadge==='1'));
  const enableLogo    = !!(window.FPTF_PREMIUM && (FPTF_PREMIUM.enableLogo===1 || FPTF_PREMIUM.enableLogo==='1'));
  const showPagebar   = !!(window.FPTF_PREMIUM && (FPTF_PREMIUM.showPagebar===1 || FPTF_PREMIUM.showPagebar==='1'));

  function onReadyTurn(cb, timeoutMs){
    const start = Date.now();
    const timer = setInterval(function(){
      const $fb = $(SEL);
      try {
        if ($fb.length && typeof $fb.turn === 'function' && $fb.turn('pages')) {
          clearInterval(timer); cb($fb); return;
        }
      } catch(e){}
      if (Date.now() - start > (timeoutMs||12000)) { clearInterval(timer); cb($(SEL)); }
    }, 200);
  }

  function ensureOverlay($fb){
    let $wrap = $fb.closest('.fptf-magazine-viewport');
    if (!$wrap.length) $wrap = $fb;
    if (!$wrap.css('position') || $wrap.css('position')==='static') $wrap.css('position','relative');
    let $overlay = $wrap.find('.fptf-overlay-wrap');
    if (!$overlay.length) $overlay = $('<div class="fptf-overlay-wrap" aria-hidden="true"></div>').appendTo($wrap);
    return $overlay;
  }

  function buildBrandBadge(){
    const $b = $('<div class="fptf-brand-badge"></div>');
    if (!isPremium) { $b.text('Free PDF To Flipbook'); return $b; }       // Free: sempre badge
    if (enableLogo && logoUrl) { $b.append($('<img>').attr('src', logoUrl).attr('alt','Logo')); return $b; }
    if (hideFreeBadge) return $('<div></div>');                           // Premium + nascondi badge
    $b.text('Free PDF To Flipbook'); return $b;                           // Premium, niente logo, badge visibile
  }

  function buildPagebar(total){
    const $bar = $('<div class="fptf-pagebar"></div>').css({height:'18px',lineHeight:'18px'});
    const $counter = $('<span class="fptf-counter">1 / '+(total||'?')+'</span>').css({height:'18px',lineHeight:'18px'});
    const $input = $('<input class="fptf-jump-input" type="number" min="1" step="1">').css({height:'18px'});
    if (total) $input.attr('max', String(total));
    const $btn = $('<button class="fptf-jump-btn" type="button">Go</button>').css({height:'18px',lineHeight:'18px',width:'36px',padding:0,textAlign:'center', background:'#000'});

  
  
    $btn.on('click', function(){
      const $fb = $(SEL);
      let p = parseInt($input.val(), 10);
      if (!isFinite(p)) return;
      const max = ($fb.turn && $fb.turn('pages')) || total || 1;
      p = Math.max(1, Math.min(p, max));
      try { $fb.turn('page', p); } catch(e) {}
    });
    $bar.append($counter, $input, $btn);
    return { $bar, $counter, $input };
  }

  function sizeLogo($overlay){
    try{
      var $img = $overlay.find('.fptf-brand-badge img');
      if(!$img.length) return;
      var h = $overlay.height() || ($overlay[0] && $overlay[0].offsetHeight) || 0;
      var w = $overlay.width() || ($overlay[0] && $overlay[0].offsetWidth) || 0;
      if(!h || !w) return;
      var maxH = Math.round(h * 0.10);
      var maxW = Math.round(w * 0.12);
      $img.css({ 'max-height': maxH+'px', 'max-width': maxW+'px' });
    }catch(e){}
  }

  function init(){
    onReadyTurn(function($fb){
      const $overlay = ensureOverlay($fb);

      // badge/logo
      const $brand = buildBrandBadge();
      $overlay.append($brand); try{$brand.css({background:'transparent',padding:0});}catch(e){}
      sizeLogo($overlay);
      $(window).on('resize', function(){ sizeLogo($overlay); });

      // pagebar
      let counterUI = null;
      if (isPremium && showPagebar) {
        const total = ($fb.turn && $fb.turn('pages')) || null;
        counterUI = buildPagebar(total);
        $overlay.append(counterUI.$bar);
      }

      function updateCounter(page){
        sizeLogo($overlay);
        if (!counterUI) return;
        try {
          const total = ($fb.turn && $fb.turn('pages')) || 0;
          counterUI.$input.attr('max', total || 1);
          if (page == null && $fb.turn) page = $fb.turn('page');
          counterUI.$counter.text((page||1)+' / '+(total||'?'));
        } catch(e) {}
      }

      if ($fb.turn) {
        $fb.bind('turned', function(e, page){ updateCounter(page); });
        setTimeout(function(){ try{ updateCounter($fb.turn('page')); }catch(e){} }, 300);
      } else {
        setInterval(function(){ updateCounter(); }, 500);
      }
    });
  }

  if (document.readyState === 'complete' || document.readyState === 'interactive') setTimeout(init, 0);
  else document.addEventListener('DOMContentLoaded', init);
})(jQuery);
