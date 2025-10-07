/* admin-premium.js */
jQuery(function($){

  // ---- Toggle logo row (mostra/nasconde la riga del logo) ----
  function refreshLogoRow(){
    var $t = $('#fptf_enable_logo');
    $('#fptf_logo_row').toggle($t.is(':checked') && !$t.is(':disabled'));
  }
  refreshLogoRow();
  $(window).on('load', refreshLogoRow);
  $(document).on('change', '#fptf_enable_logo', refreshLogoRow);

  // ---- Media uploader ----
  var file_frame;
  $(document).on('click', '#fptf_premium_logo_btn', function(e){
    e.preventDefault();
    if (file_frame) { file_frame.open(); return; }
    file_frame = wp.media.frames.file_frame = wp.media({
      title: 'Select or upload logo',
      button: { text: 'Use this logo' },
      library: { type: 'image' },
      multiple: false
    });
    file_frame.on('select', function(){
      var attachment = file_frame.state().get('selection').first().toJSON();
      $('#fptf_premium_logo').val(attachment.url).trigger('input change');
    });
    file_frame.open();
  });

  // ---- Reset logo (delegato, semplice e robusto) ----
  $(document)
    .off('click.fptfReset', '#fptf_premium_logo_reset')
    .on('click.fptfReset', '#fptf_premium_logo_reset', function(e){
      e.preventDefault();
      var $inp = $('#fptf_premium_logo');
      if ($inp.length) {
        $inp.val('').prop('value','').trigger('input').trigger('change');
        console.log('[FPTF] Logo reset');
      } else {
        console.warn('[FPTF] #fptf_premium_logo non trovato');
      }
    });

});

