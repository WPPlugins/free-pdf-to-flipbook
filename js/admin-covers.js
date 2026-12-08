/* PDF first-page cover fallback for WordPress administration. */
(function () {
  'use strict';
  document.addEventListener('DOMContentLoaded', function () {
    if (!window.pdfjsLib) return;
    document.querySelectorAll('img.fptf-cover[data-fptf-cover-pdf]').forEach(function(img) {
      img.addEventListener('error', function() {
        const canvas = document.createElement('canvas');
        canvas.className = 'fptf-cover fptf-cover-canvas';
        canvas.setAttribute('data-fptf-cover-pdf', img.getAttribute('data-fptf-cover-pdf'));
        canvas.width = 144; canvas.height = 192;
        img.replaceWith(canvas);
        queue.push(canvas);
      }, {once:true});
    });
    if (window.FPTF_COVER_WORKER) pdfjsLib.GlobalWorkerOptions.workerSrc = window.FPTF_COVER_WORKER;
    const queue = Array.from(document.querySelectorAll('canvas.fptf-cover-canvas[data-fptf-cover-pdf]'));
    // Avoid rendering a large library of PDFs concurrently on shared hosting.
    let index = 0;
    async function next() {
      while (index < queue.length) {
        const canvas = queue[index++];
        const url = canvas.getAttribute('data-fptf-cover-pdf');
        if (!url) continue;
        let task, doc;
        try {
          task = pdfjsLib.getDocument({url:url, withCredentials:true});
          doc = await task.promise;
          const page = await doc.getPage(1);
          const base = page.getViewport({scale:1});
          const scale = Math.min(144/base.width, 192/base.height);
          const viewport = page.getViewport({scale:scale * Math.min(window.devicePixelRatio || 1, 2)});
          canvas.width = Math.round(viewport.width);
          canvas.height = Math.round(viewport.height);
          await page.render({canvasContext:canvas.getContext('2d'),viewport:viewport}).promise;
        } catch (e) {
          // A PDF may be blocked by server rules; show the original icon fallback.
          canvas.replaceWith(Object.assign(document.createElement('span'), {className:'fptf-cover fptf-cover-empty',textContent:'PDF'}));
        } finally {
          try { if (doc) await doc.destroy(); else if (task) await task.destroy(); } catch (_) {}
        }
      }
    }
    next();
  });
})();
