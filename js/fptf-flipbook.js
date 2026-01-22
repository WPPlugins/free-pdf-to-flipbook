document.addEventListener('DOMContentLoaded', function() {
    const flipbookContainer = document.getElementById('fptf-flipbook');

    if (!flipbookContainer) {
        console.warn("Nessun Flipbook trovato sulla pagina. Script annullato.");
        return;
    }
    

function fptfIsSingle() {
  // single-page se schermo stretto o in portrait
  return window.innerWidth < 468 || window.matchMedia('(orientation: portrait)').matches;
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

    function fptf_loadFlipbook(pdfUrl) {
        const viewport = document.querySelector('.fptf-magazine-viewport');
        const flipbook = document.getElementById('fptf-flipbook');

        // Aggiunge il loader
        const loader = document.createElement('div');
        loader.id = 'flipbook-loader';
        loader.innerHTML = '<div class="loading-spinner"></div><p>Loading...</p>';
        viewport.appendChild(loader);

        // Nasconde il Flipbook finché non è pronto
        flipbookContainer.style.opacity = '0';
        flipbookContainer.style.pointerEvents = 'none';

        pdfjsLib.getDocument(pdfUrl).promise.then(pdf => {
            const totalPages = pdf.numPages;
            let pagesRendered = 0;
            let loadedPages = [];
            let pageLinksData = []; // Memorizza i dati dei link per ogni pagina
            
            // Memorizza il PDF globalmente per risolvere i link interni
            window.fptfCurrentPdf = pdf;

            const renderPage = (pageNum) => {
                return pdf.getPage(pageNum).then(page => {
                    return new Promise((resolve) => {
                        const canvas = document.createElement('canvas');
                        const context = canvas.getContext('2d');

                      //  const containerWidth = viewport.offsetWidth || 800;
                        // usa la larghezza reale del contenitore (niente scrollbar/padding)
const containerWidth = Math.min(viewport.clientWidth || viewport.offsetWidth || 800, window.innerWidth);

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
                            pageContainer.appendChild(canvas);
                            
                            const gradientDiv = document.createElement('div');
                            gradientDiv.classList.add('gradient');
                            pageContainer.appendChild(gradientDiv);

                            // ESTRAI I DATI DEI LINK (ma non renderizzarli ancora)
                            extractLinksData(page, viewportSize, scaleFactor, pageNum, pageWidth, pageHeight);

                            loadedPages[pageNum - 1] = pageContainer;
                            pagesRendered++;
                            


                            if (pagesRendered === totalPages) {
                                console.log("Tutte le pagine sono state renderizzate! Aggiungo al Flipbook.");
                                loadedPages.forEach(page => flipbook.appendChild(page));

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
                                        duration: 1000
                                    });

                                    console.log("Flipbook inizializzato!");

                                    // RENDERIZZA I LINK DOPO che turn.js è inizializzato
                                    setTimeout(() => {
                                        renderAllLinks();
                                    }, 100);

                                    // Piegare l'angolo della prima pagina
                                    setTimeout(() => {
                                        $('#fptf-flipbook').turn("peel", "tr");
                                    }, 1000);

                                    setTimeout(() => {
                                        $('#fptf-flipbook').turn("peel", false);
                                    }, 2000);

                                    // Funzione Zoom e Dragging
                                    setupZoomAndDrag();
                                    });
                              //  }, 500);
                              
                              
                              
                              //// per autoresize

function fptfDebounce(fn, t=120){ let id; return () => { clearTimeout(id); id = setTimeout(fn, t); }; }

function fptfResizeBook(){
  const cw = Math.min(viewport.clientWidth || viewport.offsetWidth || 800, window.innerWidth);
  const isSingleNow = fptfIsSingle();
  const columns = isSingleNow ? 1 : 2;

  // usa le dimensioni "pixel" del primo canvas come base
  const firstCanvas = flipbook.querySelector('canvas');
  if(!firstCanvas) return;

  const origW = firstCanvas.width;
  const origH = firstCanvas.height;

  const newScale = cw / (origW * columns);
  const newPW = origW * newScale;
  const newPH = origH * newScale;

  // ridimensiona tutti i canvas (e wrapper)
  flipbook.querySelectorAll('.page').forEach(p => {
    p.style.width  = newPW +'px';
    p.style.height = newPH +'px';
    const c = p.querySelector('canvas');
    if(c){
      c.style.width  = newPW+'px';
      c.style.height = newPH+'px';
    }
  });

  // ridimensiona turn - usa jQuery solo se disponibile
  const bw = isSingleNow ? newPW : newPW*2;
  if (typeof jQuery !== 'undefined' && jQuery(flipbook).turn) {
    jQuery(flipbook).turn('size', bw, newPH);
  }
}

window.addEventListener('resize', fptfDebounce(fptfResizeBook));
                              
                              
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
                        const pageContainer = document.querySelector(`.page[data-page-number="${pageNum}"]`);
                        if (!pageContainer) return;

                        pageData.links.forEach(linkData => {
                            renderLink(linkData, pageContainer, pageData, pageNum);
                        });
                    });
                });
            }
            
            // Funzione per risolvere link interni (dest -> numero pagina)
            async function resolveInternalLink(dest) {
                const pdf = window.fptfCurrentPdf;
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

// viewport px -> css px (tu “riduci” con scaleFactor)
const linkX = left * scaleFactor;
const linkY = top * scaleFactor;
const linkWidth = width * scaleFactor;
const linkHeight = height * scaleFactor;

console.log(`Link ${type} pagina ${pageNum}:`, {
  target: type === 'external' ? target : `pagina ${resolvedPage}`,
  pdfRect: rect,
  viewportCoords: { left, top, width, height },
  scaledCoords: { x: linkX, y: linkY, w: linkWidth, h: linkHeight },
  scaleFactor: scaleFactor
});


                // Crea l'elemento del link
                const linkElement = document.createElement('div');
                linkElement.className = 'pdf-link-overlay';
                linkElement.setAttribute('data-link-type', type);
                linkElement.setAttribute('data-page', pageNum);
                linkElement.setAttribute('data-premium', isPremium ? 'true' : 'false');
                
                if (type === 'external') {
                    linkElement.setAttribute('data-url', target);
                    linkElement.title = isPremium ? target : 'Click to view (Premium feature)';
                } else {
                    linkElement.setAttribute('data-target-page', resolvedPage);
                    linkElement.title = isPremium ? `Vai a pagina ${resolvedPage}` : 'Link to page (Premium feature)';
                }
                
                // Posizionamento
                linkElement.style.position = 'absolute';
                linkElement.style.left = linkX + 'px';
                linkElement.style.top = linkY + 'px';
                linkElement.style.width = linkWidth + 'px';
                linkElement.style.height = linkHeight + 'px';
                linkElement.style.cursor = 'pointer';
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
                            jQuery('#fptf-flipbook').turn('page', resolvedPage);
                        }
                    } else {
                        // Free: mostra alert piccolo
                        e.preventDefault();
                        showSmallAlert(this);
                    }
                });

                // Aggiungi al container della pagina
                pageContainer.appendChild(linkElement);
            }

            // Alert piccolo tipo tooltip
            function showSmallAlert(linkElement) {
                // Rimuovi eventuali alert esistenti
                const existing = document.querySelector('.fptf-small-alert');
                if (existing) existing.remove();

                // Crea piccolo alert
                const alert = document.createElement('div');
                alert.className = 'fptf-small-alert';
                alert.textContent = 'Link enabled in PRO version';
                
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
            loader.innerHTML = '<p>Errore nel caricamento del Flipbook</p>';
        });
    }

    function setupZoomAndDrag() {
        jQuery(document).ready(function($) {
            var zoomed = false;
            var dragging = false;
            var startX, startY;
            var viewportElement = $('.fptf-magazine-viewport');
            var flipbook = $('#fptf-flipbook');

            flipbook.on('dblclick', '.page', function(e) {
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

            $(document).on('mouseup', function() {
                dragging = false;
                viewportElement.removeClass('dragging');
            });

            $(document).on('mousemove', function(e) {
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

            // Navigazione con le frecce
            $('#next-page').on('click', function() {
                flipbook.turn('next');
            });

            $('#prev-page').on('click', function() {
                flipbook.turn('previous');
            });
        });
    }
});
