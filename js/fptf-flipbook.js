/* Free PDF to Flipbook 2.1.8 - original PDF with page-limited reader. */
document.addEventListener('DOMContentLoaded', function() {
    const fptfT = (key, fallback) => (window.FPTF_TEXTS && window.FPTF_TEXTS[key]) || fallback;
    const viewports = document.querySelectorAll('.fptf-magazine-viewport[data-fptf-config]');

    if (!viewports.length) {
        console.warn("Nessun Flipbook trovato sulla pagina. Script annullato.");
        return;
    }

    viewports.forEach(function(viewport, instanceIndex) {
        const flipbookContainer = viewport.querySelector('.fptf-magazine');
        if (!flipbookContainer) return;
        let previewEnabled = false;
        try { previewEnabled = JSON.parse(viewport.getAttribute('data-fptf-config') || '{}').previewEnabled === 'true'; } catch(e) {}
        // CTA normally lives below the viewport; fullscreen only renders descendants
        // of the fullscreen root. Move it inside temporarily, then restore its
        // original DOM position on exit (including when leaving via Escape).
        const previewCTA = Array.from(viewport.parentElement?.children || [])
            .find(el => el.classList.contains('fptf-preview-cta') &&
                el.previousElementSibling === viewport) || null;
        const previewCTAAnchor = previewCTA ? document.createComment('fptf-preview-cta-anchor') : null;
        if (previewCTAAnchor) previewCTA.parentNode.insertBefore(previewCTAAnchor, previewCTA);
        const isViewportFullscreen = () => document.fullscreenElement === viewport ||
            document.webkitFullscreenElement === viewport;
        function syncPreviewCTAFullscreen() {
            if (!previewCTA) return;
            if (isViewportFullscreen()) {
                if (previewCTA.parentNode !== viewport) viewport.appendChild(previewCTA);
            } else if (previewCTAAnchor?.parentNode && previewCTA.parentNode !== previewCTAAnchor.parentNode) {
                previewCTAAnchor.parentNode.insertBefore(previewCTA, previewCTAAnchor.nextSibling);
            }
        }
        document.addEventListener('fullscreenchange', syncPreviewCTAFullscreen);
        document.addEventListener('webkitfullscreenchange', syncPreviewCTAFullscreen);
        function showPreviewCTA() {
            if (!previewEnabled || !previewCTA) return;
            syncPreviewCTAFullscreen();
            previewCTA.hidden = false;
            // Avoid scrolling the WordPress page behind the fullscreen overlay.
            if (!isViewportFullscreen()) previewCTA.scrollIntoView({behavior: 'smooth', block: 'nearest'});
        }


        let fullscreenResizeHandler = null;
        // iPhone Safari does not reliably support fullscreen on ordinary DOM
        // elements. Do not show a control which cannot open the magazine.
        const fptfIsIPhone = /iPhone|iPod/i.test(navigator.userAgent) ||
            (/Macintosh/i.test(navigator.userAgent) && navigator.maxTouchPoints > 1 &&
             Math.min(screen.width, screen.height) < 500);
        const fptfFullscreenSupported = !fptfIsIPhone &&
            !!(viewport.requestFullscreen || viewport.webkitRequestFullscreen);
        // Fullscreen control for each flipbook (Free and Premium).
        // The button remains inside the fullscreen element so it can also exit.
        if (fptfFullscreenSupported && !viewport.querySelector('.fptf-fullscreen-btn')) {
            const fsButton = document.createElement('button');
            fsButton.type = 'button';
            fsButton.className = 'fptf-fullscreen-btn';
            const language = (document.documentElement.lang || '').toLowerCase();
            const translations = {
                it: ['Visualizza a schermo intero', 'Esci dallo schermo intero'],
                de: ['Magazin im Vollbildmodus anzeigen', 'Vollbildmodus beenden'],
                fr: ['Afficher en plein écran', 'Quitter le plein écran'],
                es: ['Ver en pantalla completa', 'Salir de pantalla completa'],
                pt: ['Ver em tela cheia', 'Sair da tela cheia'],
                en: ['View magazine in fullscreen mode', 'Exit fullscreen mode']
            };
            const labels = [fptfT('fullscreen', (translations[language.split('-')[0]] || translations.en)[0]), fptfT('exit_fullscreen', (translations[language.split('-')[0]] || translations.en)[1])];
            fsButton.setAttribute('aria-label', labels[0]);
            fsButton.setAttribute('title', labels[0]);
            fsButton.setAttribute('aria-pressed', 'false');
            const icon = document.createElement('span');
            icon.className = 'fptf-fullscreen-icon';
            icon.setAttribute('aria-hidden', 'true');
            const label = document.createElement('span');
            label.className = 'fptf-fullscreen-label';
            label.textContent = labels[0];
            fsButton.append(icon, label);
            // Keep the control in its own row outside the viewport in normal mode.
            // This prevents collisions with the premium page navigation and branding.
            const fsActions = document.createElement('div');
            fsActions.className = 'fptf-fullscreen-actions';
            viewport.insertAdjacentElement('afterend', fsActions);
            fsActions.appendChild(fsButton);

            const updateFullscreenButton = function() {
                const active = document.fullscreenElement === viewport || document.webkitFullscreenElement === viewport;
                // Only elements inside the fullscreen root can remain visible.
                // Restore the separate toolbar immediately after leaving fullscreen.
                if (active && fsButton.parentNode !== viewport) {
                    viewport.appendChild(fsButton);
                } else if (!active && fsButton.parentNode !== fsActions) {
                    fsActions.appendChild(fsButton);
                }
                fsButton.classList.toggle('fptf-fullscreen-active', active);
                fsButton.setAttribute('aria-pressed', String(active));
                fsButton.setAttribute('aria-label', labels[active ? 1 : 0]);
                fsButton.title = labels[active ? 1 : 0];
                label.textContent = labels[active ? 1 : 0];
                // Resize this book only, after fullscreen layout is applied.
                // A global window resize can race with Turn.js page transitions.
                if (fullscreenResizeHandler) {
                    requestAnimationFrame(function() {
                        requestAnimationFrame(fullscreenResizeHandler);
                    });
                    setTimeout(fullscreenResizeHandler, 120);
                    setTimeout(fullscreenResizeHandler, 350);
                }
            };
            document.addEventListener('fullscreenchange', updateFullscreenButton);
            document.addEventListener('webkitfullscreenchange', updateFullscreenButton);
            fsButton.addEventListener('click', function() {
                const active = document.fullscreenElement === viewport || document.webkitFullscreenElement === viewport;
                const operation = active
                    ? (document.exitFullscreen ? document.exitFullscreen() : document.webkitExitFullscreen && document.webkitExitFullscreen())
                    : (viewport.requestFullscreen ? viewport.requestFullscreen() : viewport.webkitRequestFullscreen && viewport.webkitRequestFullscreen());
                if (operation && typeof operation.catch === 'function') {
                    operation.catch(function(error) {
                        updateFullscreenButton();
                        console.warn('Flipbook fullscreen unavailable:', error);
                    });
                }
            });
        }

        let fptfFlipbookData = {};
        try {
            fptfFlipbookData = JSON.parse(viewport.getAttribute('data-fptf-config') || '{}');
        } catch (e) {
            fptfFlipbookData = {};
        }

function fptfIsSingle() {
  // On phones the physical orientation governs the spread. Do not rely only
  // on innerWidth < 468: landscape iPhone widths are often much larger.
  const mobileDevice = /iPhone|iPod|Android/i.test(navigator.userAgent) ||
    (navigator.maxTouchPoints > 1 && Math.min(screen.width, screen.height) <= 820);
  const portrait = window.matchMedia('(orientation: portrait)').matches;
  if (mobileDevice && portrait) return true;
  if (mobileDevice && !portrait) {
    // Honour an explicit admin single-page configuration even in landscape.
    return String(fptfFlipbookData.pageMode || 'double') === 'single';
  }
  if (window.innerWidth < 468) return true;
  return String(fptfFlipbookData.pageMode || 'double') === 'single';
}

function fptfApplyArrowStyle(viewport) {
  if (!viewport || !fptfFlipbookData) return;
  const allowed = ['chevron', 'angle', 'arrow', 'minimal'];
  const style = String(fptfFlipbookData.arrowStyle || 'chevron');
  allowed.forEach(function(name){ viewport.classList.remove('fptf-arrow-style-' + name); });
  viewport.classList.add('fptf-arrow-style-' + (allowed.indexOf(style) !== -1 ? style : 'chevron'));
}
function fptfApplyArrowColor(viewport) {
  if (!viewport || !fptfFlipbookData) return;
  const arrowColor = fptfFlipbookData.arrowColor || '#374151';
  viewport.style.setProperty('--fptf-arrow-color', arrowColor);
}


function fptfSetFixedBookMetrics($book, pageW, pageH, isDoubleDesktop) {
  try {
    if (!$book || !$book.length) return;
    $book.data('fptfPageW', pageW);
    $book.data('fptfPageH', pageH);
    $book.data('fptfDoubleW', isDoubleDesktop ? pageW * 2 : pageW);
  } catch(e) {}
}

function fptfKeepBookSize($book) {
  try {
    if (!$book || !$book.length || typeof $book.turn !== 'function') return;
    const pageW = parseFloat($book.data('fptfPageW')) || 0;
    const pageH = parseFloat($book.data('fptfPageH')) || 0;
    const doubleW = parseFloat($book.data('fptfDoubleW')) || 0;
    if (pageW && pageH && doubleW) {
      $book.turn('size', doubleW, pageH);
    }
  } catch(e) {}
}

function fptfApplyBackground(viewport) {
  if (!viewport || !fptfFlipbookData) return;

  const bgType = String(fptfFlipbookData.backgroundType || 'color');
  const bgColor = fptfFlipbookData.backgroundColor || '#f4f6fb';
  const bgImage = fptfFlipbookData.backgroundImage || '';

  viewport.classList.add('fptf-custom-background');
  viewport.style.backgroundColor = bgColor;

  if (bgType === 'image' && bgImage) {
    viewport.style.backgroundImage = `linear-gradient(rgba(0,0,0,.16), rgba(0,0,0,.16)), url("${bgImage}")`;
    viewport.style.backgroundSize = 'cover';
    viewport.style.backgroundPosition = 'center center';
  } else {
    viewport.style.backgroundImage = 'none';
  }
}


function fptfGetAvailableWidth(flipbookViewport) {
  const viewportEl = flipbookViewport || viewport;
  const contentBox = viewportEl ? viewportEl.querySelector('.container') : null;
  const viewportWidth = viewportEl ? (viewportEl.clientWidth || viewportEl.offsetWidth || 800) : 800;
  let available = contentBox ? (contentBox.clientWidth || contentBox.offsetWidth || 0) : 0;
  if (!available || available < 80) {
    const style = (viewportEl && window.getComputedStyle) ? window.getComputedStyle(viewportEl) : null;
    const padLeft = style ? parseFloat(style.paddingLeft) || 0 : 0;
    const padRight = style ? parseFloat(style.paddingRight) || 0 : 0;
    available = viewportWidth - padLeft - padRight;
  }
  return Math.max(260, Math.min(available || viewportWidth, window.innerWidth || available || viewportWidth));
}

function fptfFitCanvasInsidePage(pageElement, canvasElement, pageW, pageH) {
  if (!canvasElement) return;
  const naturalW = canvasElement.width || pageW;
  const naturalH = canvasElement.height || pageH;
  const fit = Math.min(pageW / naturalW, pageH / naturalH);
  const canvasW = Math.max(1, naturalW * fit);
  const canvasH = Math.max(1, naturalH * fit);
  canvasElement.style.width = canvasW + 'px';
  canvasElement.style.height = canvasH + 'px';
  canvasElement.style.display = 'block';
  canvasElement.style.position = 'absolute';
  canvasElement.style.left = ((pageW - canvasW) / 2) + 'px';
  canvasElement.style.top = ((pageH - canvasH) / 2) + 'px';
  if (pageElement) {
    pageElement.style.overflow = 'hidden';
    pageElement.style.backgroundColor = '#fff';
  }
}


// PDF link hitboxes share a coordinate system with the rendered canvas.
// A dedicated layer is positioned exactly over the canvas; individual
// annotations use percentages of the PDF viewport (rather than stale pixels).
function fptfGetLinkLayer(pageElement) {
  if (!pageElement) return null;
  let layer = Array.from(pageElement.children).find(el => el.classList && el.classList.contains('fptf-pdf-link-layer'));
  if (!layer) {
    layer = document.createElement('div');
    layer.className = 'fptf-pdf-link-layer';
    layer.style.position = 'absolute';
    layer.style.pointerEvents = 'none';
    layer.style.overflow = 'visible';
    layer.style.zIndex = '100';
    pageElement.appendChild(layer);
  }
  return layer;
}

function fptfAlignPageLinks(pageElement) {
  if (!pageElement) return;
  const canvas = pageElement.querySelector('canvas');
  if (!canvas) return;
  const layer = fptfGetLinkLayer(pageElement);
  // The canvas and its annotation layer are siblings with the same containing
  // block. This also works for detached Turn.js pages in loadedPages.
  const width = parseFloat(canvas.style.width) || canvas.getBoundingClientRect().width;
  const height = parseFloat(canvas.style.height) || canvas.getBoundingClientRect().height;
  if (!(width > 0 && height > 0)) return;
  layer.style.left = canvas.style.left || '0px';
  layer.style.top = canvas.style.top || '0px';
  layer.style.width = width + 'px';
  layer.style.height = height + 'px';
}



    console.log("fptfFlipbookData:", fptfFlipbookData);

    const pdfUrl = fptfFlipbookData.pdfUrl;
    const isAdminPage = fptfFlipbookData.isAdminPage === 'true';
    const isPremium = fptfFlipbookData.isPremium === 'true'; // Stato Premium
    console.log("PDF Links Feature - Premium Status:", isPremium);

    if (!pdfUrl || pdfUrl === 'undefined') {
        console.error("Errore: Nessun URL valido per il PDF.");
        return;
    }

    fptf_loadFlipbook(pdfUrl);

    function fptfSyncDisplayMode($book, targetPage) {
        if (!$book || !$book.length || typeof $book.turn !== 'function') return;
        try {
            const realTotal = parseInt(flipbookViewport.getAttribute('data-fptf-real-pages'), 10) || 0;
            const total = realTotal || ($book.turn('pages') || 0);
            const current = targetPage || $book.turn('page') || 1;
            const isDesktopDouble = !fptfIsSingle();
            // IMPORTANT: on desktop/double mode do not switch Turn.js to single on the last page.
            // Switching display after the page turn makes Turn.js recalculate wrappers a few ms later,
            // which is what caused the final page to shrink/crop.
            const shouldSingle = fptfIsSingle();
            const $wrap = $book.closest('.fptf-magazine-viewport');
            if ($wrap && $wrap.length) {
                $wrap.toggleClass('fptf-final-or-cover-single', false);
                $wrap.toggleClass('fptf-last-page-single', current >= total && isDesktopDouble);
                $wrap.toggleClass('fptf-first-page-single', current === 1 && isDesktopDouble);
            }
            const targetDisplay = shouldSingle ? 'single' : 'double';
            if ($book.turn('display') !== targetDisplay) {
                $book.turn('stop');
                $book.turn('display', targetDisplay);
                // 'display' changes Turn.js page wrappers. The resize handler
                // must then size the book for the NEW number of columns.
            }
            if (current >= total) { setTimeout(function(){ fptfCleanupGeneratedBlankPages($book); }, 0); }
        } catch (e) {}
    }



    function fptfCleanupGeneratedBlankPages($book) {
        if (!$book || !$book.length) return;
        try {
            const realTotal = parseInt(flipbookViewport.getAttribute('data-fptf-real-pages'), 10) || 0;
            $book.find('.fptf-blank-page').css({visibility:'hidden', pointerEvents:'none', background:'transparent'});
            $book.find('.page').each(function(){
                const n = parseInt(this.getAttribute('data-page-number'), 10);
                if (realTotal && (!n || n > realTotal)) {
                    this.style.visibility = 'hidden';
                    this.style.pointerEvents = 'none';
                    this.style.background = 'transparent';
                    this.setAttribute('aria-hidden', 'true');
                }
            });
        } catch(e) {}
    }

    function fptf_loadFlipbook(pdfUrl) {
        const flipbookViewport = viewport;
        const flipbook = flipbookContainer;
        fptfApplyBackground(flipbookViewport);
        fptfApplyArrowStyle(flipbookViewport);
        fptfApplyArrowColor(flipbookViewport);

        // Aggiunge il loader
        const loader = document.createElement('div');
        loader.id = 'flipbook-loader';
        loader.innerHTML = '<div class="loading-spinner"></div><p></p>';
        loader.querySelector('p').textContent = fptfT('loading', 'Loading...');
        flipbookViewport.appendChild(loader);

        // Nasconde il Flipbook finché non è pronto
        flipbookContainer.style.opacity = '0';
        flipbookContainer.style.pointerEvents = 'none';

        pdfjsLib.getDocument(pdfUrl).promise.then(pdf => {
            // Limit rendered pages without requiring a second PDF upload.
            // Note: PDF.js still retrieves the original URL; this is not file protection.
            const configuredPreviewPages = Math.max(1, Math.floor(Number(fptfFlipbookData.previewPages) || 5));
            const totalPages = previewEnabled
                ? Math.min(pdf.numPages, configuredPreviewPages)
                : pdf.numPages;
            let pagesRendered = 0;
            let loadedPages = [];
            let pageLinksData = []; // Memorizza i dati dei link per ogni pagina
            
            const renderPage = (pageNum) => {
                return pdf.getPage(pageNum).then(page => {
                    return new Promise((resolve) => {
                        const canvas = document.createElement('canvas');
                        const context = canvas.getContext('2d');

                      //  const containerWidth = viewport.offsetWidth || 800;
                        // usa la larghezza reale del contenitore (niente scrollbar/padding)
const containerWidth = fptfGetAvailableWidth(flipbookViewport);

                        const qualityScale = 2;
                        const viewportSize = page.getViewport({ scale: qualityScale });
                        
const isSingle = fptfIsSingle();
                        const columns = isSingle ? 1 : 2;
const scaleFactor = containerWidth / (viewportSize.width * columns);

                       // const scaleFactor = containerWidth / (viewportSize.width * 2);
                        const pageWidth = viewportSize.width * scaleFactor;
                        const pageHeight = viewportSize.height * scaleFactor;

                        canvas.width = viewportSize.width;
                        canvas.height = viewportSize.height;
                        canvas.style.width = `${pageWidth}px`;
                        canvas.style.height = `${pageHeight}px`;
                        canvas.style.imageRendering = "auto";
                        canvas.style.position = "absolute";
                        canvas.style.left = "0px";
                        canvas.style.top = "0px";

                        page.render({
                            canvasContext: context,
                            viewport: viewportSize
                        }).promise.then(() => {
                            console.log(`Pagina ${pageNum} renderizzata con scala ${qualityScale} e adattata a ${scaleFactor}`);

                            const pageContainer = document.createElement('div');
                            pageContainer.classList.add('page');
                            pageContainer.setAttribute('data-page-number', pageNum);
                            pageContainer.style.width = `${pageWidth}px`;
                            pageContainer.style.height = `${pageHeight}px`;
                            pageContainer.style.position = 'relative'; // Importante per posizionare i link
                            pageContainer.style.overflow = 'hidden';
                            pageContainer.appendChild(canvas);
                            fptfFitCanvasInsidePage(pageContainer, canvas, pageWidth, pageHeight);
                            
                            const gradientDiv = document.createElement('div');
                            gradientDiv.classList.add('gradient');
                            pageContainer.appendChild(gradientDiv);

                            // ESTRAI I DATI DEI LINK (ma non renderizzarli ancora)
                            extractLinksData(page, viewportSize, scaleFactor, pageNum, pageWidth, pageHeight);

                            loadedPages[pageNum - 1] = pageContainer;
                            pagesRendered++;
                            


                            if (pagesRendered === totalPages) {
                                console.log("Tutte le pagine sono state renderizzate! Aggiungo al Flipbook.");

                                // Final page stays single as a back cover. No artificial blank page is added.

                                flipbookViewport.setAttribute('data-fptf-real-pages', String(totalPages));
                                flipbookViewport.setAttribute('data-fptf-turn-pages', String(totalPages));
                                flipbookContainer.setAttribute('data-fptf-real-pages', String(totalPages));
                                flipbookContainer.setAttribute('data-fptf-turn-pages', String(totalPages));

                                flipbook.innerHTML = '';
                                loadedPages.filter(page => page instanceof Node && !page.classList.contains('fptf-blank-page')).slice(0, totalPages).forEach(page => flipbook.appendChild(page));

                                //setTimeout(() => {
                                jQuery(document).ready(function($) {
                                    loader.style.display = 'none';
                                    flipbookContainer.style.opacity = '1';
                                    flipbookContainer.style.pointerEvents = 'auto';
                                    
                                    const isSingleNow = fptfIsSingle();
                                    const bookWidth  = isSingleNow ? pageWidth : pageWidth * 2; // << qui la differenza
                                    const bookHeight = pageHeight;

                                    // Inizializza `turn.js`
                                     $(flipbookContainer).turn({
                                        width: bookWidth,
                                        height: pageHeight,
                                        autoCenter: true,
                                        //display: 'double',
                                        display: isSingleNow ? 'single' : 'double',
                                        elevation: 50,
                                        gradients: true,
                                        duration: 1000,
                                        when: {
                                            start: function(e, pageObject, corner) {
                                                try {
                                                    const $book = jQuery(this);
                                                    const current = $book.turn('page');
                                                    const total = parseInt(flipbookViewport.getAttribute('data-fptf-real-pages'), 10) || $book.turn('pages');
                                                    if (current >= total && (corner === 'tr' || corner === 'br')) {
                                                        e.preventDefault();
                                                        if (previewEnabled) showPreviewCTA();
                                                    }
                                                } catch(err) {}
                                            }
                                        }
                                    });

                                    const $flipbook = $(flipbookContainer);
                                    fptfSetFixedBookMetrics($flipbook, pageWidth, pageHeight, !fptfIsSingle());
                                    fptfCleanupGeneratedBlankPages($flipbook);
                                    fptfSyncDisplayMode($flipbook, 1);
                                    $flipbook.bind('turning', function(e, page){ fptfSyncDisplayMode($flipbook, page); });
                                    $flipbook.bind('turned', function(e, page){
                                        if (document.fullscreenElement === flipbookViewport) setTimeout(fptfResizeBook, 0);
                                        fptfSyncDisplayMode($flipbook, page);
                                        try {
                                            const total = parseInt(flipbookViewport.getAttribute('data-fptf-real-pages'), 10) || ($flipbook.turn('pages') || 0);
                                            jQuery(flipbookViewport).toggleClass('fptf-last-page', page >= total);
                                            if (previewEnabled && page >= total) showPreviewCTA();
                                            jQuery(flipbookViewport).toggleClass('fptf-first-page', page === 1);
                                        } catch(err) {}
                                    });
                                    try { jQuery(flipbookViewport).addClass('fptf-first-page'); } catch(err) {}
                                    setTimeout(fptfResizeBook, 40);

                                    console.log("Flipbook inizializzato!");

                                    // RENDERIZZA I LINK DOPO che turn.js è inizializzato
                                    setTimeout(() => {
                                        renderAllLinks();
                                    }, 100);

                                    // Corner peel disabled: avoids oversized fold artifacts on PDFs with unusual proportions.

                                    // Funzione Zoom e Dragging
                                    setupZoomAndDrag();
                                    });
                              //  }, 500);
                              
                              
                              
                              //// per autoresize

function fptfDebounce(fn, t=120){ let id; return () => { clearTimeout(id); id = setTimeout(fn, t); }; }

function fptfResizeBook(){
  if (typeof jQuery === 'undefined' || typeof jQuery.fn.turn !== 'function') return;
  const $book = jQuery(flipbookContainer);
  if (!$book.length) return;
  // Do not rely on Turn.js private data flags (done/opts): different builds
  // initialize them at different points and an early return silently prevents
  // fullscreen resizing. Query the public API instead.
  let currentSize;
  try { currentSize = $book.turn('size'); } catch (err) { return; }
  if (!currentSize || !currentSize.width || !currentSize.height) return;

  const fullscreen = document.fullscreenElement === flipbookViewport ||
                     document.webkitFullscreenElement === flipbookViewport;
  const isSingleNow = fptfIsSingle();
  const columns = isSingleNow ? 1 : 2;
  const desiredDisplay = isSingleNow ? 'single' : 'double';
  let modeChanged = false;
  try {
    if ($book.turn('display') !== desiredDisplay) {
      $book.turn('stop');
      $book.turn('display', desiredDisplay);
      modeChanged = true;
    }
  } catch (err) { console.warn('[FPTF] iOS display switch failed', err); return; }
  let cw = fptfGetAvailableWidth(flipbookViewport);
  let availableHeight = Number.POSITIVE_INFINITY;

  if (fullscreen) {
    const cs = window.getComputedStyle(flipbookViewport);
    const rect = flipbookViewport.getBoundingClientRect();
    const px = (parseFloat(cs.paddingLeft) || 0) + (parseFloat(cs.paddingRight) || 0);
    const py = (parseFloat(cs.paddingTop) || 0) + (parseFloat(cs.paddingBottom) || 0);
    // Allow room for navigation arrows and top-right Exit button.
    cw = Math.max(120, rect.width - px - (rect.width > 700 ? 116 : 18));
    availableHeight = Math.max(120, rect.height - py - 20);
  }

  const reference = loadedPages.find(p => p && p.querySelector('canvas'));
  const firstCanvas = reference ? reference.querySelector('canvas') : flipbookContainer.querySelector('canvas');
  if (!firstCanvas || !firstCanvas.width || !firstCanvas.height) return;

  const origW = firstCanvas.width;
  const origH = firstCanvas.height;
  const scale = Math.min(cw / (origW * columns), availableHeight / origH);
  if (!Number.isFinite(scale) || scale <= 0) return;
  const newPW = Math.max(1, Math.floor(origW * scale));
  const newPH = Math.max(1, Math.floor(origH * scale));

  // Fit every canvas first, then derive overlay positions directly from the
  // fitted canvas (including letterbox offsets). Do not scale old link rectangles:
  // their origins can change when the page is centered inside the new page box.
  loadedPages.forEach(p => {
    if (!p) return;
    p.style.width = newPW + 'px';
    p.style.height = newPH + 'px';
    p.style.overflow = 'hidden';
    const canvas = p.querySelector('canvas');
    if (canvas) fptfFitCanvasInsidePage(p, canvas, newPW, newPH);
    fptfAlignPageLinks(p);
  });

  const bookW = newPW * columns;
  try {
    // Turn.js owns both the book and the page wrappers: resize through its API.
    $book.turn('size', bookW, newPH);
    fptfSetFixedBookMetrics($book, newPW, newPH, !isSingleNow);
    // Force Turn.js to update its page wrappers after switching between
    // single and double. Otherwise iOS Safari may leave the right side blank.
    if (modeChanged) {
      $book.turn('update');
      const restoredPage = Math.max(1, $book.turn('page') || 1);
      $book.turn('page', restoredPage);
    }
    const current = $book.turn('page') || 1;
    const realTotal = parseInt(flipbookViewport.getAttribute('data-fptf-real-pages'), 10) || totalPages;
    fptfSyncDisplayMode($book, Math.min(current, realTotal));
    // Read-back helps diagnose any unexpected host theme / Turn.js overrides.
    if (fullscreen) console.debug('[FPTF 2.0] fullscreen resized', $book.turn('size'), {pageWidth: newPW, pageHeight: newPH});
  } catch (err) {
    console.warn('[FPTF 2.0] Resize failed', err);
  }
}
fullscreenResizeHandler = fptfResizeBook;

// Safari changes the viewport size asynchronously after rotation. Run an
// immediate resize and several settled-frame resizes (not just a debounce).
let orientationTimer = null;
function fptfOnViewportChange() {
  clearTimeout(orientationTimer);
  requestAnimationFrame(function(){ requestAnimationFrame(fptfResizeBook); });
  orientationTimer = setTimeout(fptfResizeBook, 180);
  setTimeout(fptfResizeBook, 450);
}
window.addEventListener('resize', fptfDebounce(fptfResizeBook, 100));
window.addEventListener('orientationchange', fptfOnViewportChange);
if (window.visualViewport) window.visualViewport.addEventListener('resize', fptfDebounce(fptfResizeBook, 130));
                              
                              
                            }
                            resolve();
                        });
                    });
                });
            };

            // Funzione per estrarre i dati dei link (senza renderizzarli)
            function extractLinksData(page, viewport, scaleFactor, pageNum, pageWidth, pageHeight) {
                // IMPORTANTE: Le annotazioni usano coordinate PDF NON scalate
                // Otteniamo un viewport con scale=1 per convertire correttamente
                const viewport1 = page.getViewport({ scale: 1.0 });
                
                page.getAnnotations().then(annotations => {
                    if (annotations.length === 0) {
                        return;
                    }

                    const links = [];
                    annotations.forEach(annotation => {
                        if (annotation.subtype !== 'Link') return;

                        let linkType = null;
                        let linkTarget = null;

                        // Link esterni (URL)
                        if (annotation.url) {
                            linkType = 'external';
                            linkTarget = annotation.url;
                        } else if (annotation.action && annotation.action.url) {
                            linkType = 'external';
                            linkTarget = annotation.action.url;
                        }
                        // Link interni (dest - pagine del PDF)
                        else if (annotation.dest) {
                            linkType = 'internal';
                            linkTarget = annotation.dest;
                        }

                        if (!linkTarget) return;

                        const rect = annotation.rect;
                        if (!rect || rect.length < 4) return;

                        links.push({
                            type: linkType,
                            target: linkTarget,
                            rect: rect
                        });
                    });

                    if (links.length > 0) {
                        console.log(`Pagina ${pageNum}: trovati ${links.length} link (esterni + interni)`);
pageLinksData[pageNum - 1] = {
  links: links,
  viewportRender: viewport,   // <-- questo è viewportSize (qualityScale=2)
  scaleFactor: scaleFactor,
  pageWidth: pageWidth,
  pageHeight: pageHeight
};

                    }
                }).catch(err => {
                    console.error(`Errore nell'estrazione delle annotazioni per la pagina ${pageNum}:`, err);
                });
            }

            // Recupera il vero elemento pagina anche quando Turn.js lo ha temporaneamente rimosso dal DOM.
            // Turn.js mantiene nel DOM solo poche pagine (pagesInDOM = 6), quindi querySelector()
            // da solo trova solo le prime/visibili e gli overlay dei link si fermano dopo pagina 5/6.
            function getPageContainerForLinks(pageNum) {
                let pageContainer = flipbook.querySelector(`.page[data-page-number="${pageNum}"]`);
                if (pageContainer) return pageContainer;

                try {
                    const turnData = jQuery(flipbookContainer).data();
                    if (turnData && turnData.pageObjs && turnData.pageObjs[pageNum] && turnData.pageObjs[pageNum].length) {
                        return turnData.pageObjs[pageNum][0];
                    }
                } catch (e) {}

                return loadedPages[pageNum - 1] || null;
            }

            // Funzione per renderizzare TUTTI i link
            function renderAllLinks() {
                console.log('Rendering PDF links...');
                
                // Risolvi tutti i link interni prima di renderizzare
                const resolvePromises = [];
                
                pageLinksData.forEach((pageData, index) => {
                    if (!pageData) return;
                    
                    const pageNum = index + 1;
                    
                    pageData.links.forEach(linkData => {
                        if (linkData.type === 'internal') {
                            // Risolvi il link interno in numero di pagina
                            const promise = resolveInternalLink(linkData.target).then(targetPage => {
                                linkData.resolvedPage = targetPage;
                            }).catch(err => {
                                console.warn(`Impossibile risolvere link interno:`, linkData.target, err);
                                linkData.resolvedPage = null;
                            });
                            resolvePromises.push(promise);
                        }
                    });
                });
                
                // Aspetta che tutti i link interni siano risolti, poi renderizza
                Promise.all(resolvePromises).then(() => {
                    pageLinksData.forEach((pageData, index) => {
                        if (!pageData) return;
                        
                        const pageNum = index + 1;
                        const pageContainer = getPageContainerForLinks(pageNum);
                        if (!pageContainer) {
                            console.warn(`Pagina ${pageNum} non trovata per rendering link`);
                            return;
                        }

                        pageData.links.forEach(linkData => {
                            renderLink(linkData, pageContainer, pageData, pageNum);
                        });
                    });
                });
            }
            
            // Funzione per risolvere link interni (dest -> numero pagina)
            async function resolveInternalLink(dest) {
                if (!pdf) return null;
                
                try {
                    let destArray = dest;
                    
                    // Se dest è una stringa, è un named destination
                    if (typeof dest === 'string') {
                        destArray = await pdf.getDestination(dest);
                    }
                    
                    if (!destArray || !Array.isArray(destArray) || destArray.length === 0) {
                        return null;
                    }
                    
                    // Il primo elemento è il page reference
                    const pageRef = destArray[0];
                    
                    // Converti page reference in page index (0-based)
                    const pageIndex = await pdf.getPageIndex(pageRef);
                    
                    // Restituisci numero di pagina (1-based) per turn.js
                    return pageIndex + 1;
                    
                } catch (err) {
                    console.warn('Errore nella risoluzione del link interno:', err);
                    return null;
                }
            }

            // Funzione per renderizzare un singolo link
            function renderLink(linkData, pageContainer, pageData, pageNum) {
                const { type, target, rect, resolvedPage } = linkData;
               // const { viewport1, scaleFactor, pageWidth, pageHeight } = pageData;
               const { viewportRender, scaleFactor } = pageData;


                // Se è un link interno ma non è stato risolto, ignoralo
                if (type === 'internal' && !resolvedPage) {
                    console.warn(`Link interno non risolto nella pagina ${pageNum}, ignorato`);
                    return;
                }

   
// rect = [x1,y1,x2,y2] in coordinate PDF
const [vx1, vy1, vx2, vy2] = viewportRender.convertToViewportRectangle(rect);

// normalizza
const left   = Math.min(vx1, vx2);
const top    = Math.min(vy1, vy2);
const width  = Math.abs(vx2 - vx1);
const height = Math.abs(vy2 - vy1);

// Viewport coordinates are converted to percentages of the original PDF
// canvas, not pixel positions that become invalid after fullscreen resize.
const normalized = [
  left / viewportRender.width,
  top / viewportRender.height,
  width / viewportRender.width,
  height / viewportRender.height
];
if (normalized.some(v => !Number.isFinite(v))) return;
const linkLayer = fptfGetLinkLayer(pageContainer);
if (!linkLayer) return;
fptfAlignPageLinks(pageContainer);

                // Crea l'elemento del link
                const linkElement = document.createElement('div');
                linkElement.className = 'pdf-link-overlay';
                linkElement.dataset.fptfLinkRect = normalized.join(',');
                linkElement.setAttribute('data-link-type', type);
                linkElement.setAttribute('data-page', pageNum);
                linkElement.setAttribute('data-premium', isPremium ? 'true' : 'false');
                
                if (type === 'external') {
                    linkElement.setAttribute('data-url', target);
                    linkElement.title = isPremium ? target : fptfT('link_click_pro', 'Click to view (Premium feature)');
                } else {
                    linkElement.setAttribute('data-target-page', resolvedPage);
                    linkElement.title = isPremium ? `${fptfT('go_to_page','Go to page')} ${resolvedPage}` : fptfT('link_page_pro', 'Link to page (Premium feature)');
                }
                
                // Posizionamento
                linkElement.style.position = 'absolute';
                linkElement.style.left = (normalized[0] * 100) + '%';
                linkElement.style.top = (normalized[1] * 100) + '%';
                linkElement.style.width = (normalized[2] * 100) + '%';
                linkElement.style.height = (normalized[3] * 100) + '%';
                linkElement.style.cursor = 'pointer';
                linkElement.style.pointerEvents = 'auto';
                linkElement.style.zIndex = '100';
                linkElement.style.boxSizing = 'border-box';
                
                // Stili visivi - SOLO EVIDENZIAZIONE (no badge PRO)
                if (isPremium) {
                    // Premium: link discreti
                    linkElement.style.background = type === 'internal' 
                        ? 'rgba(46, 204, 113, 0.1)'  // Verde per link interni
                        : 'rgba(52, 152, 219, 0.1)'; // Blu per link esterni
                    linkElement.style.border = type === 'internal'
                        ? '1px solid rgba(46, 204, 113, 0.3)'
                        : '1px solid rgba(52, 152, 219, 0.3)';
                } else {
                    // Free: link più visibili (SENZA badge)
                    linkElement.style.background = type === 'internal'
                        ? 'rgba(46, 204, 113, 0.2)'  // Verde per link interni
                        : 'rgba(52, 152, 219, 0.2)'; // Blu per link esterni
                    linkElement.style.border = type === 'internal'
                        ? '1px solid rgba(46, 204, 113, 0.5)'
                        : '1px solid rgba(52, 152, 219, 0.5)';
                }

                linkElement.style.transition = 'all 0.2s ease';

                // Hover effects
                linkElement.addEventListener('mouseenter', function() {
                    if (type === 'internal') {
                        this.style.background = 'rgba(46, 204, 113, 0.3)';
                        this.style.borderColor = 'rgba(46, 204, 113, 0.7)';
                    } else {
                        this.style.background = 'rgba(52, 152, 219, 0.3)';
                        this.style.borderColor = 'rgba(52, 152, 219, 0.7)';
                    }
                });

                linkElement.addEventListener('mouseleave', function() {
                    if (isPremium) {
                        this.style.background = type === 'internal'
                            ? 'rgba(46, 204, 113, 0.1)'
                            : 'rgba(52, 152, 219, 0.1)';
                        this.style.borderColor = type === 'internal'
                            ? 'rgba(46, 204, 113, 0.3)'
                            : 'rgba(52, 152, 219, 0.3)';
                    } else {
                        this.style.background = type === 'internal'
                            ? 'rgba(46, 204, 113, 0.2)'
                            : 'rgba(52, 152, 219, 0.2)';
                        this.style.borderColor = type === 'internal'
                            ? 'rgba(46, 204, 113, 0.5)'
                            : 'rgba(52, 152, 219, 0.5)';
                    }
                });

                // Click handler
                linkElement.addEventListener('click', function(e) {
                    e.stopPropagation(); // Previeni eventi di turn.js
                    
                    if (isPremium) {
                        // Premium: esegui l'azione del link
                        if (type === 'external') {
                            // Apri link esterno
                            window.open(target, '_blank', 'noopener,noreferrer');
                        } else {
                            // Naviga a pagina interna
                            console.log(`Navigando alla pagina ${resolvedPage}`);
                            jQuery(flipbookContainer).turn('page', resolvedPage);
                        }
                    } else {
                        // Free: mostra alert piccolo
                        e.preventDefault();
                        showSmallAlert(this);
                    }
                });

                // Aggiungi al container della pagina
                linkLayer.appendChild(linkElement);
                fptfAlignPageLinks(pageContainer);
            }

            // Alert piccolo tipo tooltip
            function showSmallAlert(linkElement) {
                // Rimuovi eventuali alert esistenti
                const existing = document.querySelector('.fptf-small-alert');
                if (existing) existing.remove();

                // Crea piccolo alert
                const alert = document.createElement('div');
                alert.className = 'fptf-small-alert';
                alert.textContent = fptfT('link_pro', 'Link enabled in PRO version');
                
                alert.style.cssText = `
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    background: #2c3e50;
                    color: white;
                    padding: 12px 20px;
                    border-radius: 6px;
                    font-size: 14px;
                    font-weight: 500;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
                    z-index: 999999;
                    animation: fptfFadeIn 0.2s ease;
                    pointer-events: none;
                `;
                
                document.body.appendChild(alert);
                
                // Rimuovi dopo 1.5 secondi
                setTimeout(() => {
                    alert.style.animation = 'fptfFadeOut 0.2s ease';
                    setTimeout(() => alert.remove(), 200);
                }, 1500);
                
                // Aggiungi animazioni CSS se non esistono
                if (!document.getElementById('fptf-small-alert-animations')) {
                    const style = document.createElement('style');
                    style.id = 'fptf-small-alert-animations';
                    style.textContent = `
                        @keyframes fptfFadeIn {
                            from { opacity: 0; transform: translate(-50%, -50%) scale(0.9); }
                            to { opacity: 1; transform: translate(-50%, -50%) scale(1); }
                        }
                        @keyframes fptfFadeOut {
                            from { opacity: 1; transform: translate(-50%, -50%) scale(1); }
                            to { opacity: 0; transform: translate(-50%, -50%) scale(0.9); }
                        }
                    `;
                    document.head.appendChild(style);
                }
            }

            let currentPage = 1;
            const renderAllPages = () => {
                if (currentPage <= totalPages) {
                    renderPage(currentPage).then(() => {
                        currentPage++;
                        renderAllPages();
                    });
                }
            };

            renderAllPages();
        }).catch(error => {
            console.error('Errore nel caricamento del PDF:', error);
            loader.textContent = fptfT('load_error', 'Error loading flipbook');
        });
    }

    function setupZoomAndDrag() {
        jQuery(document).ready(function($) {
            var zoomed = false;
            var dragging = false;
            var startX, startY;
            var viewportElement = jQuery(viewport);
            var flipbook = jQuery(flipbookContainer);

            let lastTouchZoomToggle = 0;
            function togglePageZoom(e) {
                // Evita lo zoom se si clicca su un link
                if ($(e.target).hasClass('pdf-link-overlay') || $(e.target).closest('.pdf-link-overlay').length > 0) {
                    return;
                }

                var offset = flipbook.offset();
                var clickX = e.pageX - offset.left;
                var clickY = e.pageY - offset.top;

                if (!zoomed) {
                    flipbook.css({
                        'transform': 'scale(2)',
                        'transform-origin': clickX + 'px ' + clickY + 'px',
                        'transition': 'transform 0.3s ease-in-out'
                    });

                    viewportElement.addClass('zoomed');
                    zoomed = true;
                } else {
                    flipbook.css({
                        'transform': 'scale(1)',
                        'transform-origin': 'center center',
                        'transition': 'transform 0.3s ease-in-out',
                        'left': '0px',
                        'top': '0px'
                    });

                    viewportElement.removeClass('zoomed dragging');
                    zoomed = false;
                }
            }
            flipbook.on('dblclick', '.page', function(e) {
                // iOS may also produce a synthetic dblclick after our explicit
                // touch double-tap. Do not toggle twice and re-enter zoom.
                if (Date.now() - lastTouchZoomToggle < 700) {
                    e.preventDefault();
                    return;
                }
                togglePageZoom(e);
            });

            viewportElement.on('mousedown', '.page', function(e) {
                // Evita il drag se si clicca su un link
                if ($(e.target).hasClass('pdf-link-overlay') || $(e.target).closest('.pdf-link-overlay').length > 0) {
                    return;
                }

                if (zoomed) {
                    dragging = true;
                    startX = e.clientX;
                    startY = e.clientY;
                    viewportElement.addClass('dragging');
                }
            });

            $(document).on('mouseup.fptf' + instanceIndex, function() {
                dragging = false;
                viewportElement.removeClass('dragging');
            });

            $(document).on('mousemove.fptf' + instanceIndex, function(e) {
                if (dragging && zoomed) {
                    var moveX = e.clientX - startX;
                    var moveY = e.clientY - startY;

                    var currentLeft = parseInt(flipbook.css('left')) || 0;
                    var currentTop = parseInt(flipbook.css('top')) || 0;

                    flipbook.css({
                        'left': currentLeft + moveX + 'px',
                        'top': currentTop + moveY + 'px'
                    });

                    startX = e.clientX;
                    startY = e.clientY;
                }
            });

            // Mobile: once zoomed, touch gestures must pan the enlarged book.
            // Turn.js otherwise consumes those touches as page-turn gestures.
            // Keep the existing dblclick handler for entering/exiting zoom.
            let touchPanIdentifier = null;
            let touchPanX = 0;
            let touchPanY = 0;
            let touchStartX = 0;
            let touchStartY = 0;
            let touchDidMove = false;
            let previousTapTime = 0;
            let previousTapX = 0;
            let previousTapY = 0;
            const isTouchPanTarget = function(target) {
                return target && target.closest &&
                    !!target.closest('.page') &&
                    !target.closest('.pdf-link-overlay, .fptf-pdf-link-layer a, button, .right-arrow1, .left-arrow1');
            };
            const getPanTouch = function(event) {
                const touches = event.changedTouches;
                for (let i = 0; i < touches.length; i++) {
                    if (touches[i].identifier === touchPanIdentifier) return touches[i];
                }
                return null;
            };
            viewport.addEventListener('touchstart', function(event) {
                if (!zoomed || event.touches.length !== 1 || !isTouchPanTarget(event.target)) return;
                const touch = event.touches[0];
                touchPanIdentifier = touch.identifier;
                touchPanX = touch.clientX;
                touchPanY = touch.clientY;
                touchStartX = touch.clientX;
                touchStartY = touch.clientY;
                touchDidMove = false;
                dragging = true;
                viewportElement.addClass('dragging');
                // touch-action:none on the zoomed viewport prevents native page scroll
                // without cancelling synthetic clicks needed to exit with double tap.
                event.stopImmediatePropagation();
            }, { capture: true, passive: true });
            viewport.addEventListener('touchmove', function(event) {
                if (!zoomed || touchPanIdentifier === null) return;
                const touch = getPanTouch(event);
                if (!touch) return;
                // Don't let Safari scroll the document or Turn.js turn pages.
                event.preventDefault();
                event.stopImmediatePropagation();
                const dx = touch.clientX - touchPanX;
                const dy = touch.clientY - touchPanY;
                if (Math.hypot(touch.clientX - touchStartX, touch.clientY - touchStartY) > 12) {
                    touchDidMove = true;
                    previousTapTime = 0;
                }
                // A tap (as opposed to a drag) must never shift the book.
                if (!touchDidMove) return;
                const currentLeft = parseFloat(flipbook.css('left')) || 0;
                const currentTop = parseFloat(flipbook.css('top')) || 0;
                flipbook.css({
                    left: (currentLeft + dx) + 'px',
                    top: (currentTop + dy) + 'px'
                });
                touchPanX = touch.clientX;
                touchPanY = touch.clientY;
            }, { capture: true, passive: false });
            const finishTouchPan = function(event) {
                if (touchPanIdentifier === null) return;
                if (!getPanTouch(event)) return;
                const touch = getPanTouch(event);
                const wasTap = event.type === 'touchend' && !touchDidMove &&
                    Math.hypot(touch.clientX - touchStartX, touch.clientY - touchStartY) < 12;
                touchPanIdentifier = null;
                dragging = false;
                viewportElement.removeClass('dragging');
                if (zoomed) event.stopImmediatePropagation();

                if (!wasTap) {
                    previousTapTime = 0;
                    return;
                }
                const now = Date.now();
                const isDoubleTap = previousTapTime > 0 && now - previousTapTime < 380 &&
                    Math.hypot(touch.clientX - previousTapX, touch.clientY - previousTapY) < 45;
                if (isDoubleTap) {
                    previousTapTime = 0;
                    // Explicitly handle exit zoom on iOS: touch capture blocks
                    // Turn.js and Safari does not reliably synthesize dblclick.
                    event.preventDefault();
                    lastTouchZoomToggle = now;
                    togglePageZoom({
                        target: event.target,
                        pageX: touch.pageX,
                        pageY: touch.pageY
                    });
                } else {
                    previousTapTime = now;
                    previousTapX = touch.clientX;
                    previousTapY = touch.clientY;
                }
            };
            viewport.addEventListener('touchend', finishTouchPan, { capture: true, passive: false });
            viewport.addEventListener('touchcancel', finishTouchPan, { capture: true, passive: true });

            // Navigazione con le frecce
            viewportElement.find('.right-arrow1').on('click', function() {
                try {
                    const realTotal = parseInt(viewportElement.attr('data-fptf-real-pages'), 10) || flipbook.turn('pages');
                    const current = flipbook.turn('page') || 1;
                    if (current >= realTotal) { if (previewEnabled) showPreviewCTA(); return; }
                } catch(err) {}
                flipbook.turn('next');
            });

            viewportElement.find('.left-arrow1').on('click', function() {
                flipbook.turn('previous');
            });
        });
    }
    });
});