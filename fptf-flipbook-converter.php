<?php
/**
 * Plugin Name: Free PDF to Flipbook
 * Description: Convert your PDF to flipbook.
 * Version: 1.4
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
            $pdf_url = esc_url_raw($_POST['fptf_pdf_from_media']);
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

            echo '<td>
                    <form method="post" class="delete-flipbook-form">
                        <input type="hidden" name="fptf-delete_flipbook" value="' . esc_attr($id) . '">
                        <button type="submit" class="button button-danger delete-flipbook-btn">Delete</button>
                    </form>
                  </td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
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