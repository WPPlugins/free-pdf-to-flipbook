jQuery(document).ready(function($) {
    const isPremium = !!(window.FPTF_ADMIN && Number(FPTF_ADMIN.isPremium) === 1);
    const premiumUrl = (window.FPTF_ADMIN && FPTF_ADMIN.premiumUrl) || 'admin.php?page=fptf-premium';

    function openProPopup(featureName) {
        let $modal = $('#fptf-pro-modal');
        if (!$modal.length) {
            $modal = $('<div id="fptf-pro-modal" class="fptf-pro-modal" role="dialog" aria-modal="true"><div class="fptf-pro-modal-backdrop"></div><div class="fptf-pro-modal-card"><button type="button" class="fptf-pro-modal-close" aria-label="Close">×</button><span class="fptf-pro-modal-badge">PRO</span><h2>Unlock Premium customization</h2><p class="fptf-pro-modal-text"></p><div class="fptf-pro-modal-actions"><a class="button button-primary button-hero" href="' + premiumUrl + '">Open Premium</a><button type="button" class="button button-secondary fptf-pro-modal-later">Not now</button></div></div></div>').appendTo('body');
        }
        $modal.find('.fptf-pro-modal-text').text((featureName || 'This feature') + ' is available in Premium. Open the Premium page to unlock branding and design options.');
        $modal.addClass('is-open');
    }
    function closeProPopup() { $('#fptf-pro-modal').removeClass('is-open'); }
    $(document).on('click', '.fptf-pro-modal-close, .fptf-pro-modal-later, .fptf-pro-modal-backdrop', closeProPopup);

    function toggleBackgroundMode($form) {
        var mode = $form.find('.fptf-bg-type').val() || 'color';
        var $row = $form.find('.fptf-bg-image-row');
        if (mode === 'image') $row.addClass('is-active'); else $row.removeClass('is-active');
    }

    $('#fptf-select-pdf').on('click', function(e) {
        e.preventDefault();
        var file_frame = wp.media({ title: 'Select a PDF', library: { type: 'application/pdf' }, button: { text: 'Use this PDF' }, multiple: false });
        file_frame.on('select', function() {
            var attachment = file_frame.state().get('selection').first().toJSON();
            $('#fptf_pdf_from_media').val(attachment.url);
            $('#fptf-selected-file').text('Selected file: ' + (attachment.filename || attachment.url));
        });
        file_frame.open();
    });

    $(document).on('click', '.fptf-preview-select', function(e) {
        e.preventDefault();
        var field = $(this).closest('.fptf-field-row, .fptf-preview-advanced').find('.fptf-preview-pdf-url');
        var frame = wp.media({ title: (window.FPTF_ADMIN && FPTF_ADMIN.previewSelectTitle) || 'Select a preview-only PDF', library: {type: 'application/pdf'}, button: {text: (window.FPTF_ADMIN && FPTF_ADMIN.previewSelectButton) || 'Use preview PDF'}, multiple: false });
        frame.on('select', function() { var item = frame.state().get('selection').first().toJSON(); field.val(item.url); });
        frame.open();
    });

    $(document).on('change', '.fptf-bg-type', function(e) {
        var $select = $(this), $form = $select.closest('.fptf-settings-form');
        if (!isPremium && $select.val() === 'image') { e.preventDefault(); $select.val('color'); toggleBackgroundMode($form); openProPopup('Image background'); return; }
        toggleBackgroundMode($form);
    });

    $(document).on('click', '.fptf-bg-image-btn', function(e) {
        e.preventDefault();
        var $form = $(this).closest('.fptf-settings-form');
        if (!isPremium) { openProPopup('Image background'); return; }
        var frame = wp.media({ title: 'Select background image', library: { type: 'image' }, button: { text: 'Use this image' }, multiple: false });
        frame.on('select', function() { var attachment = frame.state().get('selection').first().toJSON(); $form.find('.fptf-bg-image').val(attachment.url); $form.find('.fptf-bg-type').val('image'); toggleBackgroundMode($form); });
        frame.open();
    });

    $(document).on('click', '.fptf-pro-trigger', function(e) { e.preventDefault(); openProPopup($(this).data('pro-feature') || 'This feature'); });
    $(document).on('mousedown click', '.fptf-pro-color-field', function(e) { if (!isPremium) { e.preventDefault(); openProPopup('Custom arrow color'); return false; } });
    $('.fptf-settings-form').each(function() { toggleBackgroundMode($(this)); });
});
