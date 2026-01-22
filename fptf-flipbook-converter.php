<?php
/**
 * Plugin Name: Free PDF to Flipbook
 * Description: Convert your PDF to flipbook.
 * Version: 1.6
 * Author: OnoDev77
 * License: GPLv2 or later
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

// Evita l'accesso diretto al file
if (!defined('ABSPATH')) {
    exit;
}

// Aggiungi il menu del plugin nel backend di WordPressf
function fptf_add_admin_menu() {
    add_menu_page(
        'PDF TO FLIPBOOK',
        'PDF TO FLIPBOOK',
        'manage_options',
        'fptf-flipbook-converter',
        'fptf_admin_page',
        'dashicons-book',
        100
    );
}
add_action('admin_menu', 'fptf_add_admin_menu');

// Pagina di amministrazione del plugin
function fptf_admin_page() {
    ?>
    <div class="wrap">
        <h1>PDF TO FLIPBOOK</h1>
        <form method="post" enctype="multipart/form-data">
            <?php wp_nonce_field('fptf_upload_pdf', 'fptf_nonce'); ?>

            <label><strong>Upload from your computer:</strong></label><br>
            <input type="file" name="fptf_pdf_file" accept="application/pdf"><br><br>

            <label><strong>Or select from Media Library:</strong></label><br>
            <button type="button" class="button" id="fptf-select-pdf">Select PDF</button><br>
            <input type="hidden" id="fptf_pdf_from_media" name="fptf_pdf_from_media" value="">
            <p id="fptf-selected-file" style="margin-top: 10px; color:green;"></p><br>

            <input type="submit" name="submit" value="Upload PDF" class="button button-primary">
        </form>
    </div>
    <?php

    // === GESTIONE UPLOAD ===
    if (isset($_POST['submit'], $_POST['fptf_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fptf_nonce'])), 'fptf_upload_pdf')) {
        $pdf_url = '';
        $attachment_id = 0;

        if (!empty($_FILES['fptf_pdf_file']['tmp_name'])) {
            $attachment_id = media_handle_upload('fptf_pdf_file', 0);
            if (!is_wp_error($attachment_id)) {
                $pdf_url = wp_get_attachment_url($attachment_id);
            }
        }

        if (empty($pdf_url) && !empty($_POST['fptf_pdf_from_media'])) {
         //   $pdf_url = esc_url_raw($_POST['fptf_pdf_from_media']);
            $pdf_url = isset( $_POST['fptf_pdf_from_media'] )
  ? esc_url_raw( wp_unslash( $_POST['fptf_pdf_from_media'] ) )
  : '';
            
            $attachment_id = attachment_url_to_postid($pdf_url);
        }

        if (empty($pdf_url) || is_wp_error($attachment_id)) {
            echo '<div class="error"><p><strong>Error:</strong> No valid PDF selected.</p></div>';
        } else {
            $flipbook_id = uniqid('fptf-flipbook_');
            $flipbooks = get_option('fptf_flipbooks', []);
            $flipbooks[$flipbook_id] = [
                'url' => $pdf_url,
                'shortcode' => '[fptf-flipbook pdf="' . esc_url($pdf_url) . '"]',
                'date' => current_time('mysql')
            ];
            update_option('fptf_flipbooks', $flipbooks);

            echo '<div class="updated"><p><strong>Success:</strong> Flipbook created!</p></div>';
        }
    }

    // === ELIMINAZIONE FLIPBOOK ===
    if (isset($_POST['fptf-delete_flipbook'])) {
        $delete_id = sanitize_text_field(wp_unslash($_POST['fptf-delete_flipbook']));
        $flipbooks = get_option('fptf_flipbooks', []);

        if (isset($flipbooks[$delete_id])) {
            $pdf_url = $flipbooks[$delete_id]['url'];
            $attachment_id = attachment_url_to_postid($pdf_url);
            if ($attachment_id) {
                wp_delete_attachment($attachment_id, true);
            }

            unset($flipbooks[$delete_id]);
            update_option('fptf_flipbooks', $flipbooks);
            echo '<div class="updated"><p><strong>Flipbook deleted!</strong></p></div>';
        }
    }

    // === MOSTRA TABELLA FLIPBOOK ESISTENTI ===
    $flipbooks = get_option('fptf_flipbooks', []);
    if (!empty($flipbooks)) {
        echo '<h2>Your Flipbooks</h2>';
        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead><tr><th>Flipbook Shortcode</th><th>Creation Date</th><th>Cover Page</th><th>Actions</th></tr></thead>';
        echo '<tbody>';

        foreach ($flipbooks as $id => $flipbook) {
            $pdf_url = esc_url($flipbook['url']);
            $preview_image = str_replace('.pdf', '-pdf.jpg', $pdf_url);

            echo '<tr>';
            echo '<td><input type="text" value="' . esc_attr($flipbook['shortcode']) . '" readonly onclick="this.select();" style="width: 100%;"></td>';
            echo '<td>' . esc_html($flipbook['date']) . '</td>';

            if (@getimagesize($preview_image)) {
                echo '<td><img src="' . esc_url($preview_image) . '" style="width:150px; height:200px; border:1px solid #ccc;"></td>';
            } else {
                echo '<td>No Preview</td>';
            }

echo '<td style="white-space:nowrap;">
        <button type="button"
                class="button button-secondary fptf-copy-shortcode"
                data-shortcode="' . esc_attr($flipbook['shortcode']) . '">
          COPY SHORTCODE
        </button>

        <form method="post" class="delete-flipbook-form" style="display:inline-block; margin-left:6px;">
            <input type="hidden" name="fptf-delete_flipbook" value="' . esc_attr($id) . '">
            <button type="submit" class="button button-danger delete-flipbook-btn">Delete</button>
        </form>
      </td>';

            echo '</tr>';
        }

        echo '</tbody></table>';
        echo "<script>
document.addEventListener('click', async function(e){
  const btn = e.target.closest('.fptf-copy-shortcode');
  if(!btn) return;

  const text = btn.getAttribute('data-shortcode') || '';
  if(!text) return;

  try {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      await navigator.clipboard.writeText(text);
    } else {
      // fallback
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.style.position = 'fixed';
      ta.style.left = '-9999px';
      document.body.appendChild(ta);
      ta.select();
      document.execCommand('copy');
      ta.remove();
    }

    const old = btn.textContent;
    btn.textContent = 'COPIED!';
    setTimeout(() => btn.textContent = old, 900);
  } catch(err) {
    alert('Impossibile copiare automaticamente. Seleziona e copia manualmente.');
  }
});
</script>";

    }
}



// Carica CSS nel frontend
function fptf_enqueue_styles() {
    wp_enqueue_style('flipstyle-css', plugins_url('css/flipstyle.css', __FILE__));
}
add_action('wp_enqueue_scripts', 'fptf_enqueue_styles'); //  Carica nel frontend



// Carica i file JavaScript dal plugin invece che da URL esterni
function fptf_enqueue_scripts() {
    wp_enqueue_script('pdf-js', plugins_url('js/pdf.js', __FILE__), array(), '3.5.141', true);
  wp_enqueue_script('jquery');
  wp_enqueue_script('turn-js', plugins_url('js/turnV5.js', __FILE__), array('jquery'), null, true);
//  wp_enqueue_script('flipbook-js', plugins_url('js/fptf-flipbook.js', __FILE__), array(), null, true);
  
  
   // Passa le variabili PHP a JavaScript
    $pdf_url = '';
    // Se siamo in una pagina o in un post, controlla se c'è lo shortcode con il PDF
    if (is_singular()) {
    //if (is_page() || is_single()) {
        global $post;
        if ($post) {
            // Cerca lo shortcode nel contenuto del post
            preg_match('/\[fptf-flipbook pdf="([^"]+)"/', $post->post_content, $matches);
            if (!empty($matches[1])) {
                $pdf_url = esc_url($matches[1]);
            }
        }
    }

    // Se esiste un PDF nello shortcode, carica `flipbook.js`
    if (!empty($pdf_url)) {
      //  wp_enqueue_script('flipbook-js', plugins_url('js/fptf-flipbook.js', __FILE__), array(), null, true);
            wp_enqueue_script('flipbook-js', plugins_url('js/fptf-flipbook.js', __FILE__), array('jquery', 'turn-js'), null, true);

        
        wp_localize_script('flipbook-js', 'fptfFlipbookData', array(
            'pdfUrl' => $pdf_url,
            'isAdminPage' => is_admin() ? 'true' : 'false',
            'isPremium' => fptf_premium_is_active() ? 'true' : 'false', // Stato Premium per link PDF
        ));
    
// Enqueue Premium overlay + flags
wp_enqueue_style('fptf-premium', plugins_url('css/premium.css', __FILE__), array(), '1.0.0');
wp_enqueue_script('fptf-premium', plugins_url('js/fptf-premium.js', __FILE__), array('jquery'), '1.0.0', true);

$fptf_opts = get_option(FPTF_PREMIUM_OPTION, array());
wp_localize_script('fptf-premium', 'FPTF_PREMIUM', array(
    'isPremium'     => fptf_premium_is_active() ? 1 : 0,
    'logoUrl'       => isset($fptf_opts['logo_url']) ? esc_url($fptf_opts['logo_url']) : '',
    'flipbookSelector' => '#fptf-flipbook',
    'hideFreeBadge' => !empty($fptf_opts['hide_free_badge']) ? 1 : 0,
    'enableLogo'    => !empty($fptf_opts['enable_logo']) ? 1 : 0,
    'showPagebar'   => !empty($fptf_opts['show_pagebar']) ? 1 : 0,
));
}
  
  
  
}
add_action('wp_enqueue_scripts', 'fptf_enqueue_scripts');

// Shortcode per visualizzare il flipbook
function fptf_flipbook_shortcode($atts) {
    $atts = shortcode_atts(array(
        'pdf' => ''
    ), $atts, 'fptf-flipbook');

    if (empty($atts['pdf'])) {
        return 'PDF not found.';
    }


    // Output del flipbook
  ob_start();

// Verifica se siamo nella pagina admin
$is_admin_page = is_admin();

// Questo div verrà spostato con JavaScript sotto la tabella
//echo '<div id="flipbook-preview-container" style="display: none; width: 100%; margin-top: 30px; text-align: center;"></div>';

if (!$is_admin_page) {
    // Nei post e nelle pagine, mostriamo direttamente il flipbook
       //   <div class="flipbook-arrow left-arrow" id="prev-page"></div> 
       // <div class="flipbook-arrow right-arrow" id="next-page"></div>
echo '<div class="fptf-magazine-viewport">

    <div class="flipbook1-arrow1 left-arrow1" id="prev-page"></div> 
    <div class="container">
        <div class="fptf-magazine" id="fptf-flipbook">
            <!-- Le pagine verranno aggiunte dinamicamente qui -->
        </div>
    </div>
   <div class="flipbook1-arrow1 right-arrow1" id="next-page"></div> 
</div>
';     
      
}

//qui era script
//wp_add_inline_script('flipbook-js', "console.log('Flipbook Loaded!');");


return ob_get_clean();
}



add_shortcode('fptf-flipbook', 'fptf_flipbook_shortcode');


function fptf_enqueue_admin_media() {
    $screen = get_current_screen();
    if ($screen->id === 'toplevel_page_fptf-flipbook-converter') {
        wp_enqueue_media();
        wp_enqueue_script('fptf-admin-media', plugins_url('admin-media.js', __FILE__), array('jquery'), null, true);
    }
}
add_action('admin_enqueue_scripts', 'fptf_enqueue_admin_media');

/* === Premium Integration (stable) ========================================= */

if (!defined('FPTF_PREMIUM_CODE'))   define('FPTF_PREMIUM_CODE', 'FPTF29719881');
if (!defined('FPTF_PREMIUM_OPTION')) define('FPTF_PREMIUM_OPTION', 'fptf_premium_settings');

function fptf_premium_is_active() {
    $opt = get_option(FPTF_PREMIUM_OPTION, array());
    return isset($opt['license_key']) && trim($opt['license_key']) === FPTF_PREMIUM_CODE;
}
function fptf_premium_logo_url() {
    $opt = get_option(FPTF_PREMIUM_OPTION, array());
    return isset($opt['logo_url']) ? esc_url($opt['logo_url']) : '';
}

/* Admin: sottomenu Premium */
add_action('admin_menu', function () {
    add_submenu_page(
        'fptf-flipbook-converter',
        __('Flipbook Premium','free-pdf-to-flipbook'),
        __('Premium','free-pdf-to-flipbook'),
        'manage_options',
        'fptf-premium',
        'fptf_premium_settings_page'
    );
});

/*
add_action('admin_init', function () {
    register_setting('fptf_premium_group', FPTF_PREMIUM_OPTION);
});
*/

add_action('admin_init', function () {
    register_setting(
        'fptf_premium_group',                 // settings group (quello di settings_fields)
        FPTF_PREMIUM_OPTION,                  // option name (es. 'fptf_premium_settings')
        array(
            'type'              => 'array',
            'sanitize_callback' => 'fptf_premium_sanitize',
            'default'           => array(
                'license_key'     => '',
                'logo_url'        => '',
                'hide_free_badge' => 0,
                'enable_logo'     => 0,
                'show_pagebar'    => 0,
            ),
        )
    );
});
function fptf_premium_sanitize( $in ) {
    // Rimuovi magic quotes e forza array
    $in = wp_unslash( (array) $in );

    $out = array();

    // license_key: solo alfanumerico maiuscole/minuscole
    $out['license_key'] = isset( $in['license_key'] )
        ? preg_replace( '/[^A-Za-z0-9]/', '', (string) $in['license_key'] )
        : '';

    // logo_url: URL pulito
    $out['logo_url'] = isset( $in['logo_url'] )
        ? esc_url_raw( $in['logo_url'] )
        : '';

    // checkbox/bool: normalizza a 0/1
    $out['hide_free_badge'] = ! empty( $in['hide_free_badge'] ) ? 1 : 0;
    $out['enable_logo']     = ! empty( $in['enable_logo'] ) ? 1 : 0;
    $out['show_pagebar']    = ! empty( $in['show_pagebar'] ) ? 1 : 0;

    return $out;
}



/* Pagina impostazioni Premium */
function fptf_premium_settings_page() {
    if (!current_user_can('manage_options')) return;
    $opt = get_option(FPTF_PREMIUM_OPTION, array(
        'license_key'    => '',
        'logo_url'       => '',
        'hide_free_badge'=> 0,
        'enable_logo'    => 1,
        'show_pagebar'   => 1,
    ));
    $is_active = fptf_premium_is_active();
    ?>
    <div class="wrap">
      <h1><?php esc_html_e('Flipbook Premium','free-pdf-to-flipbook'); ?></h1>
      <p>
  <?php echo esc_html__('Unlock custom branding and page tools for your flipbooks.', 'free-pdf-to-flipbook'); ?>
  <a href="<?php echo esc_url( plugins_url( 'premium.png', __FILE__ ) ); ?>"
     class="thickbox"
     title="<?php echo esc_attr__('Premium features preview', 'free-pdf-to-flipbook'); ?>">
     <?php esc_html_e('See preview >>', 'free-pdf-to-flipbook'); ?>
  </a>
</p>

      <form method="post" action="options.php">
        <?php settings_fields('fptf_premium_group'); ?>
        <table class="form-table fptf-premium-table" role="presentation">

          <!-- License -->
          <tr>
            <th scope="row"><label for="fptf_premium_license">License Code</label></th>
            <td>
              <input name="<?php echo esc_attr(FPTF_PREMIUM_OPTION); ?>[license_key]" id="fptf_premium_license" type="text" class="regular-text" value="<?php echo esc_attr($opt['license_key']); ?>" placeholder="Enter your code">
              <?php if ($is_active): ?>
                <p><span style="color:#0a0;font-weight:600;"> Premium is active</span></p>
              <?php else: ?>
                <p><span style="color:#a00;font-weight:600;"> Not activated</span></p>
              <?php endif; ?>
              <p><a href="https://www.softstore.it/order/fptf_pro.php" target="_blank" rel="noopener">Buy a Premium license</a></p>
            </td>
          </tr>

          <!-- Hide Free badge -->
          <tr>
            <th scope="row">Hide Free Flipbook To PDF Watermark</th>
            <td>
              <label class="fptf-switch">
                <input type="checkbox" id="fptf_hide_free_badge" name="<?php echo esc_attr(FPTF_PREMIUM_OPTION); ?>[hide_free_badge]" value="1" <?php checked(!empty($opt['hide_free_badge'])); ?> <?php disabled(!$is_active); ?>>
                <span class="fptf-slider"></span>
              </label>
              <span class="fptf-switch-label">If enabled (and Premium is active), the Free PDF To Flipbook badge is hidden.</span>
            </td>
          </tr>

          <!-- Enable logo -->
          <tr>
            <th scope="row">Upload your logo</th>
            <td>
              <label class="fptf-switch">
                <input type="checkbox" id="fptf_enable_logo" name="<?php echo esc_attr(FPTF_PREMIUM_OPTION); ?>[enable_logo]" value="1" <?php checked(!empty($opt['enable_logo'])); ?> <?php disabled(!$is_active); ?>>
                <span class="fptf-slider"></span>
              </label>
              <span class="fptf-switch-label">Enable custom logo (Premium only).</span>
            </td>
          </tr>

          <!-- Logo row (toggle) -->
          <tr id="fptf_logo_row">
            <th scope="row"><label for="fptf_premium_logo"><?php esc_html_e('Custom Logo (bottom-left)','free-pdf-to-flipbook'); ?></label></th>
            <td>
              <input name="<?php echo esc_attr(FPTF_PREMIUM_OPTION); ?>[logo_url]" id="fptf_premium_logo" type="text" class="regular-text" value="<?php echo esc_attr($opt['logo_url']); ?>" placeholder="https:///logo.png" <?php disabled(!$is_active); ?>>
              <button type="button" class="button" id="fptf_premium_logo_btn" <?php disabled(!$is_active); ?>><?php esc_html_e('Upload','free-pdf-to-flipbook'); ?></button>
              <button type="button" class="button button-secondary" id="fptf_premium_logo_reset" <?php disabled(!$is_active); ?>>Reset Logo</button>
              <p class="description"><?php esc_html_e('Shown only when Premium is active and "Upload your logo" is enabled.', 'free-pdf-to-flipbook'); ?></p>
            </td>
          </tr>

          <!-- Pagebar -->
          <tr>
            <th scope="row">Show progress page and Jump To</th>
            <td>
              <label class="fptf-switch">
                <input type="checkbox" id="fptf_show_pagebar" name="<?php echo esc_attr(FPTF_PREMIUM_OPTION); ?>[show_pagebar]" value="1" <?php checked(!empty($opt['show_pagebar'])); ?> <?php disabled(!$is_active); ?>>
                <span class="fptf-slider"></span>
              </label>
              <span class="fptf-switch-label">Show bottom-right page counter and "Go" input (Premium only).</span>
            </td>
          </tr>
        </table>
        <?php submit_button(); ?>
      </form>
    </div>
    <?php
}

/* Admin assets per pagina Premium */
add_action('admin_enqueue_scripts', function($hook){
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    $id = $screen && isset($screen->id) ? $screen->id : $hook;
    $is_premium_page = (isset($_GET['page']) && $_GET['page'] === 'fptf-premium') || (strpos($id, 'fptf-premium') !== false);
    if ($is_premium_page) {
    add_thickbox(); 
        wp_enqueue_media();
        wp_enqueue_script('fptf-premium-admin', plugins_url('js/admin-premium.js', __FILE__), array('jquery'), '1.0.1', true);
        wp_enqueue_style('fptf-premium-admin', plugins_url('css/admin-premium.css', __FILE__), array(), '1.0.1');
    }
});
/* ======================================================================== */

