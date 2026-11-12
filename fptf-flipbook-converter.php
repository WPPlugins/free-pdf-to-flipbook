<?php
/**
 * Plugin Name: Free PDF to Flipbook
 * Description: Convert your PDF to flipbook.
 * Version: 2.0.1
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


    add_submenu_page(
        null,
        __('Flipbook Preview', 'free-pdf-to-flipbook'),
        __('Flipbook Preview', 'free-pdf-to-flipbook'),
        'manage_options',
        'fptf-flipbook-preview',
        'fptf_render_admin_preview_page'
    );
}
add_action('admin_menu', 'fptf_add_admin_menu');

// Helpers impostazioni flipbook
function fptf_default_flipbook_settings() {
    return array(
        'background_type' => 'color',
        'background_color' => '#f4f6fb',
        'background_image' => '',
        'page_mode' => 'double',
        'arrow_style' => 'chevron',
        'arrow_color' => '#374151',
    );
}

function fptf_normalize_flipbook_settings($flipbook) {
    $defaults = fptf_default_flipbook_settings();
    $flipbook = is_array($flipbook) ? $flipbook : array();

    $background_type = isset($flipbook['background_type']) ? sanitize_key($flipbook['background_type']) : $defaults['background_type'];
    if (!in_array($background_type, array('color', 'image'), true)) {
        $background_type = 'color';
    }
    if ($background_type === 'image' && !fptf_premium_is_active()) {
        $background_type = 'color';
    }

    $background_color = isset($flipbook['background_color']) ? sanitize_hex_color($flipbook['background_color']) : $defaults['background_color'];
    if (!$background_color) {
        $background_color = $defaults['background_color'];
    }

    $page_mode = isset($flipbook['page_mode']) ? sanitize_key($flipbook['page_mode']) : $defaults['page_mode'];
    if (!in_array($page_mode, array('single', 'double'), true)) {
        $page_mode = 'double';
    }

    $arrow_style = isset($flipbook['arrow_style']) ? sanitize_key($flipbook['arrow_style']) : $defaults['arrow_style'];
    if (!in_array($arrow_style, array('chevron', 'angle', 'arrow', 'minimal'), true)) {
        $arrow_style = 'chevron';
    }

    $arrow_color = isset($flipbook['arrow_color']) ? sanitize_hex_color($flipbook['arrow_color']) : $defaults['arrow_color'];
    if (!$arrow_color) {
        $arrow_color = $defaults['arrow_color'];
    }
    if (!fptf_premium_is_active()) {
        $arrow_color = $defaults['arrow_color'];
    }

    return array(
        'background_type' => $background_type,
        'background_color' => $background_color,
        'background_image' => isset($flipbook['background_image']) ? esc_url_raw($flipbook['background_image']) : '',
        'page_mode' => $page_mode,
        'arrow_style' => $arrow_style,
        'arrow_color' => $arrow_color,
    );
}

function fptf_get_flipbook_settings_by_url($pdf_url) {
    $flipbooks = get_option('fptf_flipbooks', array());
    $pdf_url = esc_url_raw($pdf_url);

    foreach ($flipbooks as $flipbook) {
        if (!empty($flipbook['url']) && esc_url_raw($flipbook['url']) === $pdf_url) {
            return fptf_normalize_flipbook_settings($flipbook);
        }
    }

    return fptf_default_flipbook_settings();
}

// Pagina di amministrazione del plugin
function fptf_admin_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    $message = '';
    $message_type = 'updated';
    $created_flipbook_id = '';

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
            $pdf_url = esc_url_raw(wp_unslash($_POST['fptf_pdf_from_media']));
            $attachment_id = attachment_url_to_postid($pdf_url);
        }

        if (empty($pdf_url) || is_wp_error($attachment_id)) {
            $message = '<strong>Error:</strong> No valid PDF selected.';
            $message_type = 'error';
        } else {
            $defaults = fptf_default_flipbook_settings();
            $flipbook_id = uniqid('fptf-flipbook_');
            $flipbooks = get_option('fptf_flipbooks', array());
            $flipbooks[$flipbook_id] = array(
                'url' => $pdf_url,
                'shortcode' => '[fptf-flipbook pdf="' . esc_url($pdf_url) . '"]',
                'date' => current_time('mysql'),
                'background_type' => $defaults['background_type'],
                'background_color' => $defaults['background_color'],
                'background_image' => '',
                'page_mode' => $defaults['page_mode'],
                'arrow_style' => $defaults['arrow_style'],
                'arrow_color' => $defaults['arrow_color'],
            );
            update_option('fptf_flipbooks', $flipbooks);
            $created_flipbook_id = $flipbook_id;
            $preview_url = fptf_get_flipbook_preview_url($flipbook_id);
            $message = '<strong>Success:</strong> Flipbook created! <a class="button button-small" href="' . esc_url($preview_url) . '" target="_blank" rel="noopener">Preview</a>';
        }
    }

    // === SALVA IMPOSTAZIONI FLIPBOOK ===
    if (isset($_POST['fptf-save_flipbook_settings'], $_POST['fptf_settings_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fptf_settings_nonce'])), 'fptf_save_flipbook_settings')) {
        $save_id = sanitize_text_field(wp_unslash($_POST['fptf-save_flipbook_settings']));
        $flipbooks = get_option('fptf_flipbooks', array());

        if (isset($flipbooks[$save_id])) {
            $background_type = isset($_POST['fptf_background_type']) ? sanitize_key(wp_unslash($_POST['fptf_background_type'])) : 'color';
            if (!in_array($background_type, array('color', 'image'), true)) {
                $background_type = 'color';
            }
            if ($background_type === 'image' && !fptf_premium_is_active()) {
                $background_type = 'color';
            }

            $background_color = isset($_POST['fptf_background_color']) ? sanitize_hex_color(wp_unslash($_POST['fptf_background_color'])) : '#f4f6fb';
            if (!$background_color) {
                $background_color = '#f4f6fb';
            }

            $page_mode = isset($_POST['fptf_page_mode']) ? sanitize_key(wp_unslash($_POST['fptf_page_mode'])) : 'double';
            if (!in_array($page_mode, array('single', 'double'), true)) {
                $page_mode = 'double';
            }

            $arrow_style = isset($_POST['fptf_arrow_style']) ? sanitize_key(wp_unslash($_POST['fptf_arrow_style'])) : 'chevron';
            if (!in_array($arrow_style, array('chevron', 'angle', 'arrow', 'minimal'), true)) {
                $arrow_style = 'chevron';
            }

            $arrow_color = isset($_POST['fptf_arrow_color']) ? sanitize_hex_color(wp_unslash($_POST['fptf_arrow_color'])) : '#374151';
            if (!$arrow_color) {
                $arrow_color = '#374151';
            }
            if (!fptf_premium_is_active()) {
                $arrow_color = '#374151';
            }

            $flipbooks[$save_id]['background_type'] = $background_type;
            $flipbooks[$save_id]['background_color'] = $background_color;
            $flipbooks[$save_id]['background_image'] = isset($_POST['fptf_background_image']) ? esc_url_raw(wp_unslash($_POST['fptf_background_image'])) : '';
            $flipbooks[$save_id]['page_mode'] = $page_mode;
            $flipbooks[$save_id]['arrow_style'] = $arrow_style;
            $flipbooks[$save_id]['arrow_color'] = $arrow_color;
            update_option('fptf_flipbooks', $flipbooks);
            $message = '<strong>Settings saved.</strong>';
        }
    }

    // === ELIMINAZIONE FLIPBOOK ===
    if (isset($_POST['fptf-delete_flipbook'], $_POST['fptf_delete_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fptf_delete_nonce'])), 'fptf_delete_flipbook')) {
        $delete_id = sanitize_text_field(wp_unslash($_POST['fptf-delete_flipbook']));
        $flipbooks = get_option('fptf_flipbooks', array());

        if (isset($flipbooks[$delete_id])) {
            $pdf_url = $flipbooks[$delete_id]['url'];
            $attachment_id = attachment_url_to_postid($pdf_url);
            if ($attachment_id) {
                wp_delete_attachment($attachment_id, true);
            }

            unset($flipbooks[$delete_id]);
            update_option('fptf_flipbooks', $flipbooks);
            $message = '<strong>Flipbook deleted!</strong>';
        }
    }

    $is_premium = fptf_premium_is_active();
    ?>
    <div class="wrap fptf-admin-wrap">
        <div class="fptf-hero">
            <div>
                <p class="fptf-eyebrow">WordPress PDF Flipbook</p>
                <h1>Free PDF to Flipbook</h1>
                <p>Create interactive flipbooks from uploaded PDFs and customize the reading experience.</p>
            </div>
            <a class="button button-primary fptf-hero-btn" href="<?php echo esc_url(admin_url('admin.php?page=fptf-premium')); ?>">Premium Settings</a>
        </div>

        <?php if (!empty($message)) : ?>
            <div class="<?php echo esc_attr($message_type); ?> notice is-dismissible"><p><?php echo wp_kses_post($message); ?></p></div>
        <?php endif; ?>

        <div class="fptf-panel fptf-upload-panel">
            <div class="fptf-panel-header">
                <h2>Create a new flipbook</h2>
                <p>Choose a PDF from your computer or select an existing PDF from the WordPress Media Library.</p>
            </div>

            <form method="post" enctype="multipart/form-data" class="fptf-upload-form">
                <?php wp_nonce_field('fptf_upload_pdf', 'fptf_nonce'); ?>

                <div class="fptf-upload-grid">
                    <label class="fptf-upload-card">
                        <span class="dashicons dashicons-upload"></span>
                        <strong>Upload from computer</strong>
                        <small>Select a PDF file from your device.</small>
                        <input type="file" name="fptf_pdf_file" accept="application/pdf">
                    </label>

                    <div class="fptf-upload-card">
                        <span class="dashicons dashicons-admin-media"></span>
                        <strong>Select from Media Library</strong>
                        <small>Use a PDF already uploaded to WordPress.</small>
                        <button type="button" class="button fptf-soft-button" id="fptf-select-pdf">Select PDF</button>
                        <input type="hidden" id="fptf_pdf_from_media" name="fptf_pdf_from_media" value="">
                        <p id="fptf-selected-file" class="fptf-selected-file"></p>
                    </div>
                </div>

                <div class="fptf-submit-row">
                    <input type="submit" name="submit" value="Create Flipbook" class="button button-primary button-hero">
                </div>
            </form>
        </div>
    <?php

    // === MOSTRA TABELLA FLIPBOOK ESISTENTI ===
    $flipbooks = get_option('fptf_flipbooks', array());
    if (!empty($flipbooks)) {
        echo '<div class="fptf-panel fptf-list-panel">';
        echo '<div class="fptf-panel-header"><h2>Your Flipbooks</h2><p>Copy the shortcode, change the background, and choose the desktop page view. Mobile remains single page automatically.</p></div>';
        echo '<div class="fptf-table-wrap"><table class="widefat fixed fptf-flipbooks-table">';
        echo '<thead><tr><th>Flipbook</th><th>Shortcode</th><th>Display Settings</th><th>Actions</th></tr></thead>';
        echo '<tbody>';

        foreach ($flipbooks as $id => $flipbook) {
            $settings = fptf_normalize_flipbook_settings($flipbook);
            $pdf_url = esc_url($flipbook['url']);
            $preview_image = str_replace('.pdf', '-pdf.jpg', $pdf_url);
            $file_name = basename(wp_parse_url($pdf_url, PHP_URL_PATH));

            echo '<tr>';
            echo '<td class="fptf-flipbook-info">';
            if (@getimagesize($preview_image)) {
                echo '<img class="fptf-cover" src="' . esc_url($preview_image) . '" alt="Cover preview">';
            } else {
                echo '<div class="fptf-cover fptf-cover-empty"><span class="dashicons dashicons-media-document"></span></div>';
            }
            echo '<strong>' . esc_html($file_name) . '</strong>';
            echo '<small>Created: ' . esc_html(isset($flipbook['date']) ? $flipbook['date'] : '') . '</small>';
            echo '</td>';

            echo '<td><input type="text" value="' . esc_attr($flipbook['shortcode']) . '" readonly onclick="this.select();" class="fptf-shortcode-input"></td>';

            echo '<td class="fptf-settings-cell">';
            echo '<form method="post" class="fptf-settings-form">';
            wp_nonce_field('fptf_save_flipbook_settings', 'fptf_settings_nonce');
            echo '<input type="hidden" name="fptf-save_flipbook_settings" value="' . esc_attr($id) . '">';

            echo '<div class="fptf-field-row"><label>Background</label><select name="fptf_background_type" class="fptf-bg-type"><option value="color" ' . selected($settings['background_type'], 'color', false) . '>Solid color</option><option value="image" ' . selected($settings['background_type'], 'image', false) . '' . '>Image background (PRO)</option></select>' . (!$is_premium ? '<button type="button" class="button fptf-pro-trigger" data-pro-feature="Image background">PRO</button>' : '') . '</div>';
            echo '<div class="fptf-field-row"><label>Color</label><input type="color" name="fptf_background_color" value="' . esc_attr($settings['background_color']) . '"></div>';
            echo '<div class="fptf-field-row fptf-bg-image-row"><label>Image</label><input type="text" name="fptf_background_image" class="fptf-bg-image" value="' . esc_attr($settings['background_image']) . '" placeholder="https://.../background.jpg"><button type="button" class="button fptf-bg-image-btn">Upload</button></div>';
            echo '<div class="fptf-field-row"><label>Desktop view</label><select name="fptf_page_mode"><option value="double" ' . selected($settings['page_mode'], 'double', false) . '>Double page</option><option value="single" ' . selected($settings['page_mode'], 'single', false) . '>Single page</option></select></div>';
            echo '<div class="fptf-field-row"><label>Arrow icons</label><select name="fptf_arrow_style"><option value="chevron" ' . selected($settings['arrow_style'], 'chevron', false) . '>Chevron ‹ ›</option><option value="angle" ' . selected($settings['arrow_style'], 'angle', false) . '>Angle ❮ ❯</option><option value="arrow" ' . selected($settings['arrow_style'], 'arrow', false) . '>Arrow ← →</option><option value="minimal" ' . selected($settings['arrow_style'], 'minimal', false) . '>Minimal &lt; &gt;</option></select></div>';
            echo '<div class="fptf-field-row"><label>Arrow color</label><input type="color" name="fptf_arrow_color" class="fptf-pro-color-field" value="' . esc_attr($settings['arrow_color']) . '">' . (!$is_premium ? '<button type="button" class="button fptf-pro-trigger" data-pro-feature="Custom arrow color">PRO</button>' : '') . '</div>';
            echo '<button type="submit" class="button button-secondary">Save settings</button>';
            echo '</form>';
            echo '</td>';

            echo '<td class="fptf-actions">';
            echo '<a class="button button-secondary" href="' . esc_url(fptf_get_flipbook_preview_url($id)) . '" target="_blank" rel="noopener">Preview</a>';
            echo '<button type="button" class="button button-primary fptf-copy-shortcode" data-shortcode="' . esc_attr($flipbook['shortcode']) . '">Copy Shortcode</button>';
            echo '<form method="post" class="delete-flipbook-form">';
            wp_nonce_field('fptf_delete_flipbook', 'fptf_delete_nonce');
            echo '<input type="hidden" name="fptf-delete_flipbook" value="' . esc_attr($id) . '">';
            echo '<button type="submit" class="button fptf-danger delete-flipbook-btn">Delete</button>';
            echo '</form>';
            echo '</td>';
            echo '</tr>';
        }

        echo '</tbody></table></div></div>';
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
    btn.textContent = 'Copied!';
    setTimeout(() => btn.textContent = old, 900);
  } catch(err) {
    alert('Impossibile copiare automaticamente. Seleziona e copia manualmente.');
  }
});
</script>";
    } else {
        echo '<div class="fptf-panel fptf-empty-state"><span class="dashicons dashicons-book"></span><h2>No flipbooks yet</h2><p>Upload your first PDF to create a flipbook.</p></div>';
    }

    echo '</div>';
}

// Carica CSS nel frontend
function fptf_enqueue_styles() {
    wp_enqueue_style('flipstyle-css', plugins_url('css/flipstyle.css', __FILE__), array(), '3.1.11');
}
add_action('wp_enqueue_scripts', 'fptf_enqueue_styles'); //  Carica nel frontend



// Carica i file JavaScript dal plugin invece che da URL esterni
function fptf_enqueue_scripts() {
    if (!is_singular()) {
        return;
    }

    global $post;
    if (!$post || !has_shortcode($post->post_content, 'fptf-flipbook')) {
        return;
    }

    wp_enqueue_script('pdf-js', plugins_url('js/pdf.js', __FILE__), array(), '3.5.141', true);
    wp_enqueue_script('jquery');
    wp_enqueue_script('turn-js', plugins_url('js/turnV5.js', __FILE__), array('jquery'), '3.1.0', true);
    wp_enqueue_script('flipbook-js', plugins_url('js/fptf-flipbook.js', __FILE__), array('jquery', 'turn-js'), '3.1.11', true);

    wp_enqueue_style('fptf-premium', plugins_url('css/premium.css', __FILE__), array(), '3.1.0');
    wp_enqueue_script('fptf-premium', plugins_url('js/fptf-premium.js', __FILE__), array('jquery'), '3.1.0', true);

    $fptf_opts = get_option(FPTF_PREMIUM_OPTION, array());
    wp_localize_script('fptf-premium', 'FPTF_PREMIUM', array(
        'isPremium'       => fptf_premium_is_active() ? 1 : 0,
        'logoUrl'         => isset($fptf_opts['logo_url']) ? esc_url($fptf_opts['logo_url']) : '',
        'flipbookSelector'=> '.fptf-magazine',
        'hideFreeBadge'   => !empty($fptf_opts['hide_free_badge']) ? 1 : 0,
        'enableLogo'      => !empty($fptf_opts['enable_logo']) ? 1 : 0,
        'showPagebar'     => !empty($fptf_opts['show_pagebar']) ? 1 : 0,
    ));
}
add_action('wp_enqueue_scripts', 'fptf_enqueue_scripts');

// Helper URL preview admin protetta
function fptf_get_flipbook_preview_url($flipbook_id) {
    $url = add_query_arg(
        array(
            'page' => 'fptf-flipbook-preview',
            'flipbook_id' => rawurlencode((string) $flipbook_id),
        ),
        admin_url('admin.php')
    );

    return wp_nonce_url($url, 'fptf_preview_flipbook_' . $flipbook_id, 'fptf_preview_nonce');
}

// Markup condiviso per shortcode frontend e preview admin
function fptf_render_flipbook_markup($pdf_url, $force_render = false) {
    if (empty($pdf_url)) {
        return 'PDF not found.';
    }

    $pdf_url = esc_url_raw($pdf_url);
    $settings = fptf_get_flipbook_settings_by_url($pdf_url);
    $instance_id = 'fptf-flipbook-' . wp_unique_id();

    $config = array(
        'instanceId' => $instance_id,
        'pdfUrl' => $pdf_url,
        'isAdminPage' => is_admin() ? 'true' : 'false',
        'isPremium' => fptf_premium_is_active() ? 'true' : 'false',
        'backgroundType' => $settings['background_type'],
        'backgroundColor' => $settings['background_color'],
        'backgroundImage' => $settings['background_image'],
        'pageMode' => $settings['page_mode'],
        'arrowStyle' => $settings['arrow_style'],
        'arrowColor' => $settings['arrow_color'],
    );

    ob_start();
    if (!is_admin() || $force_render) {
        echo '<div class="fptf-magazine-viewport" data-fptf-config="' . esc_attr(wp_json_encode($config)) . '">';
        echo '<button type="button" class="flipbook1-arrow1 left-arrow1" aria-label="Previous page"></button>';
        echo '<div class="container">';
        echo '<div class="fptf-magazine" id="' . esc_attr($instance_id) . '"></div>';
        echo '</div>';
        echo '<button type="button" class="flipbook1-arrow1 right-arrow1" aria-label="Next page"></button>';
        echo '</div>';
    }
    return ob_get_clean();
}

// Shortcode per visualizzare il flipbook
function fptf_flipbook_shortcode($atts) {
    $atts = shortcode_atts(array(
        'pdf' => ''
    ), $atts, 'fptf-flipbook');

    return fptf_render_flipbook_markup($atts['pdf'], false);
}

add_shortcode('fptf-flipbook', 'fptf_flipbook_shortcode');

// Pagina admin nascosta per preview temporanea del flipbook
function fptf_render_admin_preview_page() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('Unauthorized', 'free-pdf-to-flipbook'));
    }

    $flipbook_id = isset($_GET['flipbook_id']) ? sanitize_text_field(wp_unslash($_GET['flipbook_id'])) : '';
    if (empty($flipbook_id)) {
        wp_die(esc_html__('Invalid flipbook ID.', 'free-pdf-to-flipbook'));
    }

    $nonce = isset($_GET['fptf_preview_nonce']) ? sanitize_text_field(wp_unslash($_GET['fptf_preview_nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'fptf_preview_flipbook_' . $flipbook_id)) {
        wp_die(esc_html__('Preview link expired or invalid.', 'free-pdf-to-flipbook'));
    }

    $flipbooks = get_option('fptf_flipbooks', array());
    if (empty($flipbooks[$flipbook_id]) || empty($flipbooks[$flipbook_id]['url'])) {
        wp_die(esc_html__('Flipbook not found.', 'free-pdf-to-flipbook'));
    }

    $pdf_url = esc_url_raw($flipbooks[$flipbook_id]['url']);
    $file_name = basename(wp_parse_url($pdf_url, PHP_URL_PATH));
    ?>
    <div class="wrap fptf-preview-wrap">
        <div class="fptf-preview-header">
            <div>
                <h1><?php esc_html_e('Flipbook Preview', 'free-pdf-to-flipbook'); ?></h1>
                <p><?php echo esc_html($file_name); ?></p>
            </div>
            <a class="button button-secondary" href="<?php echo esc_url(admin_url('admin.php?page=fptf-flipbook-converter')); ?>"><?php esc_html_e('Back to Flipbooks', 'free-pdf-to-flipbook'); ?></a>
        </div>
        <div class="fptf-preview-stage">
            <?php echo fptf_render_flipbook_markup($pdf_url, true); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>
    </div>
    <style>
        .fptf-preview-wrap { max-width: 1400px; }
        .fptf-preview-header { display:flex; align-items:center; justify-content:space-between; gap:20px; margin:18px 0; }
        .fptf-preview-header h1 { margin-bottom:4px; }
        .fptf-preview-header p { margin:0; color:#646970; }
        .fptf-preview-stage { background:#fff; border:1px solid #dcdcde; border-radius:12px; padding:18px; overflow:hidden; }
        .fptf-preview-stage .fptf-magazine-viewport { min-height:720px; }
    </style>
    <?php
}


function fptf_enqueue_admin_media() {
    $screen = get_current_screen();
    if (!$screen) {
        return;
    }

    if ($screen->id === 'toplevel_page_fptf-flipbook-converter') {
        wp_enqueue_media();
        wp_enqueue_script('fptf-admin-media', plugins_url('admin-media.js', __FILE__), array('jquery'), '3.1.0', true);
        wp_localize_script('fptf-admin-media', 'FPTF_ADMIN', array(
            'isPremium' => fptf_premium_is_active() ? 1 : 0,
            'premiumUrl' => admin_url('admin.php?page=fptf-premium'),
        ));
        wp_enqueue_style('fptf-admin-style', plugins_url('css/admin.css', __FILE__), array(), '3.1.0');
    }

    if ($screen->id === 'admin_page_fptf-flipbook-preview') {
        wp_enqueue_style('flipstyle-css', plugins_url('css/flipstyle.css', __FILE__), array(), '3.1.11');
        wp_enqueue_style('fptf-premium', plugins_url('css/premium.css', __FILE__), array(), '3.1.0');
        wp_enqueue_script('pdf-js', plugins_url('js/pdf.js', __FILE__), array(), '3.5.141', true);
        wp_enqueue_script('jquery');
        wp_enqueue_script('turn-js', plugins_url('js/turnV5.js', __FILE__), array('jquery'), '3.1.0', true);
        wp_enqueue_script('flipbook-js', plugins_url('js/fptf-flipbook.js', __FILE__), array('jquery', 'turn-js'), '3.1.11', true);
        wp_enqueue_script('fptf-premium', plugins_url('js/fptf-premium.js', __FILE__), array('jquery'), '3.1.0', true);

        $fptf_opts = get_option(FPTF_PREMIUM_OPTION, array());
        wp_localize_script('fptf-premium', 'FPTF_PREMIUM', array(
            'isPremium'       => fptf_premium_is_active() ? 1 : 0,
            'logoUrl'         => isset($fptf_opts['logo_url']) ? esc_url($fptf_opts['logo_url']) : '',
            'flipbookSelector'=> '.fptf-magazine',
            'hideFreeBadge'   => !empty($fptf_opts['hide_free_badge']) ? 1 : 0,
            'enableLogo'      => !empty($fptf_opts['enable_logo']) ? 1 : 0,
            'showPagebar'     => !empty($fptf_opts['show_pagebar']) ? 1 : 0,
        ));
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
    <div class="wrap fptf-premium-wrap">
      <div class="fptf-premium-hero">
        <div>
          <span class="fptf-premium-eyebrow"><?php echo $is_active ? esc_html__('Premium active', 'free-pdf-to-flipbook') : esc_html__('Upgrade your flipbooks', 'free-pdf-to-flipbook'); ?></span>
          <h1><?php esc_html_e('Free PDF to Flipbook Premium', 'free-pdf-to-flipbook'); ?></h1>
          <p><?php esc_html_e('Add professional branding, cleaner navigation, automatic hyperlink detection and advanced visual customization to every flipbook you publish.', 'free-pdf-to-flipbook'); ?></p>
          <div class="fptf-premium-actions">
            <a class="button button-primary button-hero" href="https://www.softstore.it/order/fptf_pro.php" target="_blank" rel="noopener"><?php esc_html_e('Buy Premium License', 'free-pdf-to-flipbook'); ?></a>
            <a class="button button-secondary button-hero thickbox" href="<?php echo esc_url( plugins_url( 'premium.png', __FILE__ ) ); ?>"><?php esc_html_e('Preview features', 'free-pdf-to-flipbook'); ?></a>
          </div>
        </div>
        <div class="fptf-premium-status-card">
          <strong><?php esc_html_e('License status', 'free-pdf-to-flipbook'); ?></strong>
          <?php if ($is_active): ?>
            <span class="fptf-status-pill is-active"><?php esc_html_e('Active', 'free-pdf-to-flipbook'); ?></span>
          <?php else: ?>
            <span class="fptf-status-pill"><?php esc_html_e('Free version', 'free-pdf-to-flipbook'); ?></span>
          <?php endif; ?>
          <p><?php esc_html_e('Premium helps remove distractions and make embedded PDFs look more professional on public pages.', 'free-pdf-to-flipbook'); ?></p>
        </div>
      </div>

      <div class="fptf-premium-grid">
        <div class="fptf-premium-card"><span class="dashicons dashicons-format-image"></span><h3><?php esc_html_e('Image backgrounds', 'free-pdf-to-flipbook'); ?></h3><p><?php esc_html_e('Use custom images behind your flipbooks for branded landing pages and product catalogs.', 'free-pdf-to-flipbook'); ?></p></div>
        <div class="fptf-premium-card"><span class="dashicons dashicons-admin-customizer"></span><h3><?php esc_html_e('Custom controls', 'free-pdf-to-flipbook'); ?></h3><p><?php esc_html_e('Customize arrow color and navigation style to better match your website design.', 'free-pdf-to-flipbook'); ?></p></div>
        <div class="fptf-premium-card"><span class="dashicons dashicons-admin-links"></span><h3><?php esc_html_e('Automatic hyperlink detection', 'free-pdf-to-flipbook'); ?></h3><p><?php esc_html_e('Detect links inside PDFs automatically and keep external and internal PDF links clickable in the flipbook.', 'free-pdf-to-flipbook'); ?></p></div>
        <div class="fptf-premium-card"><span class="dashicons dashicons-awards"></span><h3><?php esc_html_e('Custom branding', 'free-pdf-to-flipbook'); ?></h3><p><?php esc_html_e('Upload your own logo or hide the free watermark for a cleaner reading experience.', 'free-pdf-to-flipbook'); ?></p></div>
      </div>

      <form method="post" action="options.php" class="fptf-premium-settings-panel">
        <?php settings_fields('fptf_premium_group'); ?>
        <div class="fptf-premium-section-title">
          <h2><?php esc_html_e('Premium settings', 'free-pdf-to-flipbook'); ?></h2>
          <p><?php esc_html_e('Enter your license code and choose which premium elements to show on your flipbooks.', 'free-pdf-to-flipbook'); ?></p>
        </div>

        <table class="form-table fptf-premium-table" role="presentation">
          <tr>
            <th scope="row"><label for="fptf_premium_license"><?php esc_html_e('License Code', 'free-pdf-to-flipbook'); ?></label></th>
            <td>
              <input name="<?php echo esc_attr(FPTF_PREMIUM_OPTION); ?>[license_key]" id="fptf_premium_license" type="text" class="regular-text" value="<?php echo esc_attr($opt['license_key']); ?>" placeholder="Enter your code">
              <?php if (!$is_active): ?>
                <p class="description"><?php esc_html_e('Paste your premium code here, then save changes to unlock the options below.', 'free-pdf-to-flipbook'); ?></p>
              <?php endif; ?>
            </td>
          </tr>

          <tr>
            <th scope="row"><?php esc_html_e('Hide free watermark', 'free-pdf-to-flipbook'); ?></th>
            <td>
              <label class="fptf-switch"><input type="checkbox" id="fptf_hide_free_badge" name="<?php echo esc_attr(FPTF_PREMIUM_OPTION); ?>[hide_free_badge]" value="1" <?php checked(!empty($opt['hide_free_badge'])); ?> <?php disabled(!$is_active); ?>><span class="fptf-slider"></span></label>
              <span class="fptf-switch-label"><?php esc_html_e('Remove the Free PDF to Flipbook badge.', 'free-pdf-to-flipbook'); ?></span>
            </td>
          </tr>

          <tr>
            <th scope="row"><?php esc_html_e('Custom logo', 'free-pdf-to-flipbook'); ?></th>
            <td>
              <label class="fptf-switch"><input type="checkbox" id="fptf_enable_logo" name="<?php echo esc_attr(FPTF_PREMIUM_OPTION); ?>[enable_logo]" value="1" <?php checked(!empty($opt['enable_logo'])); ?> <?php disabled(!$is_active); ?>><span class="fptf-slider"></span></label>
              <span class="fptf-switch-label"><?php esc_html_e('Show your own logo in the bottom-left corner.', 'free-pdf-to-flipbook'); ?></span>
            </td>
          </tr>

          <tr id="fptf_logo_row"><th scope="row"><label for="fptf_premium_logo"><?php esc_html_e('Logo URL', 'free-pdf-to-flipbook'); ?></label></th><td><input name="<?php echo esc_attr(FPTF_PREMIUM_OPTION); ?>[logo_url]" id="fptf_premium_logo" type="text" class="regular-text" value="<?php echo esc_attr($opt['logo_url']); ?>" placeholder="https://example.com/logo.png" <?php disabled(!$is_active); ?>> <button type="button" class="button" id="fptf_premium_logo_btn" <?php disabled(!$is_active); ?>><?php esc_html_e('Upload','free-pdf-to-flipbook'); ?></button> <button type="button" class="button button-secondary" id="fptf_premium_logo_reset" <?php disabled(!$is_active); ?>><?php esc_html_e('Reset', 'free-pdf-to-flipbook'); ?></button></td></tr>

          <tr>
            <th scope="row"><?php esc_html_e('Page counter & jump', 'free-pdf-to-flipbook'); ?></th>
            <td>
              <label class="fptf-switch"><input type="checkbox" id="fptf_show_pagebar" name="<?php echo esc_attr(FPTF_PREMIUM_OPTION); ?>[show_pagebar]" value="1" <?php checked(!empty($opt['show_pagebar'])); ?> <?php disabled(!$is_active); ?>><span class="fptf-slider"></span></label>
              <span class="fptf-switch-label"><?php esc_html_e('Show the page counter and quick page jump box.', 'free-pdf-to-flipbook'); ?></span>
            </td>
          </tr>
        </table>
        <?php submit_button($is_active ? __('Save Premium Settings', 'free-pdf-to-flipbook') : __('Save License', 'free-pdf-to-flipbook'), 'primary large'); ?>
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

