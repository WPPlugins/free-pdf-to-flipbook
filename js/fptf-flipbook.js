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

    if (!pdfUrl || pdfUrl === 'undefined') {
        console.error("Errore: Nessun URL valido per il PDF.");
        return;
    }

    fptf_loadFlipbook(pdfUrl);

    function fptf_loadFlipbook(pdfUrl) {
        const viewport = document.querySelector('.fptf-magazine-viewport');
        const flipbook = document.getElementById('fptf-flipbook');

        // ?? Aggiunge il loader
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
                            pageContainer.style.width = `${pageWidth}px`;
                            pageContainer.style.height = `${pageHeight}px`;
                            pageContainer.appendChild(canvas);
                            
                            const gradientDiv = document.createElement('div');
                            gradientDiv.classList.add('gradient');
                            pageContainer.appendChild(gradientDiv);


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
                                    const bookWidth  = isSingleNow ? pageWidth : pageWidth * 2; // <<— qui la differenza
                                    const bookHeight = pageHeight;

                                    // ?? Inizializza `turn.js`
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

                                    // ?? Piegare l'angolo della prima pagina
                                    setTimeout(() => {
                                        $('#fptf-flipbook').turn("peel", "tr");
                                    }, 1000);

                                    setTimeout(() => {
                                        $('#fptf-flipbook').turn("peel", false);
                                    }, 2000);

                                    // ?? Funzione Zoom e Dragging
                                    setupZoomAndDrag();
                                    });
                              //  }, 500);
                              
                              
                              
                              //// per autoresize

function fptfDebounce(fn, t=120){ let id; return () => { clearTimeout(id); id = setTimeout(fn, t); }; }

function fptfResizeBook(){
  const cw = Math.min(viewport.clientWidth || viewport.offsetWidth || 800, window.innerWidth);
  const isSingleNow = fptfIsSingle();
  const columns = isSingleNow ? 1 : 2;

  // usa le dimensioni “pixel” del primo canvas come base
  const firstCanvas = flipbook.querySelector('.page canvas');
  if (!firstCanvas) return;

  const scaleFactor = cw / (firstCanvas.width * columns);
  const w = firstCanvas.width  * scaleFactor;  // width CSS di UNA pagina
  const h = firstCanvas.height * scaleFactor;  // height CSS di UNA pagina

  // aggiorna le dimensioni CSS di tutte le pagine (senza ri-renderizzare)
  flipbook.querySelectorAll('.page').forEach(p => {
    const c = p.querySelector('canvas');
    if (!c) return;
    c.style.width  = w + 'px';
    c.style.height = h + 'px';
    p.style.width  = w + 'px';
    p.style.height = h + 'px';
  });

  // aggiorna modalità e size del book
  try { $('#fptf-flipbook').turn('display', isSingleNow ? 'single' : 'double'); } catch(e){}
  try { $('#fptf-flipbook').turn('size', isSingleNow ? w : w*2, h); } catch(e){}
}

window.addEventListener('resize', fptfDebounce(fptfResizeBook));
window.addEventListener('orientationchange', () => {
  // doppio colpo per iOS: dopo 150ms e 450ms
  setTimeout(fptfResizeBook, 150);
  setTimeout(fptfResizeBook, 450);
});
fptfResizeBook();

// fine autoresize
                              
                              
                              
                              
                            }
                            resolve();
                        });
                    });
                });
            };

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

            // ?? Navigazione con le frecce
            $('#next-page').on('click', function() {
                flipbook.turn('next');
            });

            $('#prev-page').on('click', function() {
                flipbook.turn('previous');
            });
        });
    }
    
    

    
    
});
