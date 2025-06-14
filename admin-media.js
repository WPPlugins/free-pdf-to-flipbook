jQuery(document).ready(function($) {
    $('#fptf-select-pdf').on('click', function(e) {
        e.preventDefault();
        var file_frame = wp.media({
            title: 'Select a PDF',
            library: { type: 'application/pdf' },
            button: { text: 'Use this PDF' },
            multiple: false
        });

        file_frame.on('select', function() {
            var attachment = file_frame.state().get('selection').first().toJSON();
            $('#fptf_pdf_from_media').val(attachment.url);
            $('#fptf-selected-file').text('Selected file: ' + attachment.filename);
        });

        file_frame.open();
    });
});