<?php
/**
 * Plugin Name: Free PDF to Flipbook
 * Description: Convert your PDF to flipbook.
 * Version: 2.1.12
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


/* Reader-visible text catalogue. The owner may override each language independently. */
function fptf_text_catalogue() {
    return array(
        'previous_page' => array('category' => 'Navigation', 'labels' => array('en' => 'Previous page', 'it' => 'Pagina precedente', 'es' => 'Página anterior', 'fr' => 'Page précédente', 'de' => 'Vorherige Seite', 'pt' => 'Página anterior')),
        'next_page' => array('category' => 'Navigation', 'labels' => array('en' => 'Next page', 'it' => 'Pagina successiva', 'es' => 'Página siguiente', 'fr' => 'Page suivante', 'de' => 'Nächste Seite', 'pt' => 'Próxima página')),
        'go_to_page' => array('category' => 'Navigation', 'labels' => array('en' => 'Go to page', 'it' => 'Vai alla pagina', 'es' => 'Ir a la página', 'fr' => 'Aller à la page', 'de' => 'Zur Seite', 'pt' => 'Ir para a página')),
        'go' => array('category' => 'Navigation', 'labels' => array('en' => 'Go', 'it' => 'Vai', 'es' => 'Ir', 'fr' => 'Aller', 'de' => 'Los', 'pt' => 'Ir')),
        'page' => array('category' => 'Navigation', 'labels' => array('en' => 'Page', 'it' => 'Pagina', 'es' => 'Página', 'fr' => 'Page', 'de' => 'Seite', 'pt' => 'Página')),
        'page_abbr' => array('category' => 'Navigation', 'labels' => array('en' => 'Pg', 'it' => 'Pag', 'es' => 'Pág', 'fr' => 'P.', 'de' => 'S.', 'pt' => 'Pág')),
        'arrow_icons' => array('category' => 'Navigation', 'labels' => array('en' => 'Arrow icons', 'it' => 'Icone frecce', 'es' => 'Iconos de flechas', 'fr' => 'Icônes de flèches', 'de' => 'Pfeilsymbole', 'pt' => 'Ícones de setas')),
        'arrow_color' => array('category' => 'Navigation', 'labels' => array('en' => 'Arrow color', 'it' => 'Colore frecce', 'es' => 'Color de flechas', 'fr' => 'Couleur des flèches', 'de' => 'Pfeilfarbe', 'pt' => 'Cor das setas')),
        'fullscreen' => array('category' => 'Viewer', 'labels' => array('en' => 'View magazine in fullscreen mode', 'it' => 'Visualizza la rivista a schermo intero', 'es' => 'Ver la revista en pantalla completa', 'fr' => 'Afficher le magazine en plein écran', 'de' => 'Magazin im Vollbildmodus anzeigen', 'pt' => 'Ver revista em tela cheia')),
        'exit_fullscreen' => array('category' => 'Viewer', 'labels' => array('en' => 'Exit fullscreen mode', 'it' => 'Esci dallo schermo intero', 'es' => 'Salir de pantalla completa', 'fr' => 'Quitter le plein écran', 'de' => 'Vollbildmodus beenden', 'pt' => 'Sair da tela cheia')),
        'zoom_in' => array('category' => 'Viewer', 'labels' => array('en' => 'Zoom in', 'it' => 'Ingrandisci', 'es' => 'Ampliar', 'fr' => 'Agrandir', 'de' => 'Vergrößern', 'pt' => 'Ampliar')),
        'zoom_out' => array('category' => 'Viewer', 'labels' => array('en' => 'Zoom out', 'it' => 'Riduci', 'es' => 'Reducir', 'fr' => 'Réduire', 'de' => 'Verkleinern', 'pt' => 'Reduzir')),
        'background' => array('category' => 'Viewer', 'labels' => array('en' => 'Background', 'it' => 'Sfondo', 'es' => 'Fondo', 'fr' => 'Arrière-plan', 'de' => 'Hintergrund', 'pt' => 'Fundo')),
        'color' => array('category' => 'Viewer', 'labels' => array('en' => 'Color', 'it' => 'Colore', 'es' => 'Color', 'fr' => 'Couleur', 'de' => 'Farbe', 'pt' => 'Cor')),
        'image' => array('category' => 'Viewer', 'labels' => array('en' => 'Image', 'it' => 'Immagine', 'es' => 'Imagen', 'fr' => 'Image', 'de' => 'Bild', 'pt' => 'Imagem')),
        'desktop_view' => array('category' => 'Viewer', 'labels' => array('en' => 'Desktop view', 'it' => 'Visualizzazione desktop', 'es' => 'Vista de escritorio', 'fr' => 'Vue ordinateur', 'de' => 'Desktop-Ansicht', 'pt' => 'Visualização desktop')),
        'double_page' => array('category' => 'Viewer', 'labels' => array('en' => 'Double page', 'it' => 'Doppia pagina', 'es' => 'Página doble', 'fr' => 'Double page', 'de' => 'Doppelseite', 'pt' => 'Página dupla')),
        'single_page' => array('category' => 'Viewer', 'labels' => array('en' => 'Single page', 'it' => 'Pagina singola', 'es' => 'Página única', 'fr' => 'Page simple', 'de' => 'Einzelseite', 'pt' => 'Página única')),
        'download_pdf' => array('category' => 'Downloads', 'labels' => array('en' => 'Download PDF', 'it' => 'Scarica PDF', 'es' => 'Descargar PDF', 'fr' => 'Télécharger le PDF', 'de' => 'PDF herunterladen', 'pt' => 'Baixar PDF')),
        'print' => array('category' => 'Downloads', 'labels' => array('en' => 'Print', 'it' => 'Stampa', 'es' => 'Imprimir', 'fr' => 'Imprimer', 'de' => 'Drucken', 'pt' => 'Imprimir')),
        'preview_title' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Continue reading', 'it' => 'Continua a leggere', 'es' => 'Continuar leyendo', 'fr' => 'Continuer la lecture', 'de' => 'Weiterlesen', 'pt' => 'Continuar lendo')),
        'preview_end' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'You have reached the end of the free preview.', 'it' => 'Hai raggiunto la fine dell’anteprima gratuita.', 'es' => 'Has llegado al final de la vista previa gratuita.', 'fr' => 'Vous avez atteint la fin de l’aperçu gratuit.', 'de' => 'Sie haben das Ende der kostenlosen Vorschau erreicht.', 'pt' => 'Você chegou ao fim da prévia gratuita.')),
        'enable_preview' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Limit free reading pages', 'it' => 'Limita le pagine leggibili gratis', 'es' => 'Limitar páginas gratuitas', 'fr' => 'Limiter les pages gratuites', 'de' => 'Kostenlose Leseseiten begrenzen', 'pt' => 'Limitar páginas gratuitas')),
        'free_pages' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Free pages', 'it' => 'Pagine gratuite', 'es' => 'Páginas gratuitas', 'fr' => 'Pages gratuites', 'de' => 'Kostenlose Seiten', 'pt' => 'Páginas grátis')),
        'select_pdf' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Select PDF', 'it' => 'Seleziona PDF', 'es' => 'Seleccionar PDF', 'fr' => 'Choisir un PDF', 'de' => 'PDF auswählen', 'pt' => 'Selecionar PDF')),
        'preview' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Sell Flipbook', 'it' => 'Vendi flipbook', 'es' => 'Vender flipbook', 'fr' => 'Vendre flipbook', 'de' => 'Flipbook verkaufen', 'pt' => 'Vender flipbook')),
        'buy_issue' => array('category' => 'Subscription', 'labels' => array('en' => 'Buy this issue', 'it' => 'Acquista questo numero', 'es' => 'Comprar este número', 'fr' => 'Acheter ce numéro', 'de' => 'Diese Ausgabe kaufen', 'pt' => 'Comprar esta edição')),
        'annual_subscription' => array('category' => 'Subscription', 'labels' => array('en' => 'Annual subscription', 'it' => 'Abbonamento annuale', 'es' => 'Suscripción anual', 'fr' => 'Abonnement annuel', 'de' => 'Jahresabonnement', 'pt' => 'Assinatura anual')),
        'already_purchased' => array('category' => 'Subscription', 'labels' => array('en' => 'Already purchased? Read full issue', 'it' => 'Hai già acquistato? Leggi il numero completo', 'es' => '¿Ya lo compraste? Lee el número completo', 'fr' => 'Déjà acheté ? Lire le numéro complet', 'de' => 'Bereits gekauft? Ganze Ausgabe lesen', 'pt' => 'Já comprou? Leia a edição completa')),
        'payment_links' => array('category' => 'Subscription', 'labels' => array('en' => 'Payment / Subscription Links', 'it' => 'Link di pagamento / abbonamento', 'es' => 'Enlaces de pago / suscripción', 'fr' => 'Liens de paiement / abonnement', 'de' => 'Zahlungs- / Abonnement-Links', 'pt' => 'Links de pagamento / assinatura')),
        'buy_issue_url' => array('category' => 'Subscription', 'labels' => array('en' => 'Buy issue URL', 'it' => 'URL acquisto numero', 'es' => 'URL de compra del número', 'fr' => 'URL d’achat du numéro', 'de' => 'URL zum Kauf der Ausgabe', 'pt' => 'URL para comprar a edição')),
        'annual_subscription_url' => array('category' => 'Subscription', 'labels' => array('en' => 'Annual subscription URL', 'it' => 'URL abbonamento annuale', 'es' => 'URL de suscripción anual', 'fr' => 'URL d’abonnement annuel', 'de' => 'URL für Jahresabonnement', 'pt' => 'URL da assinatura anual')),
        'full_issue_url' => array('category' => 'Subscription', 'labels' => array('en' => 'Member Area URL for Full Issue (optional)', 'it' => 'URL area membri per il numero completo (facoltativo)', 'es' => 'URL del área de miembros para el número completo (opcional)', 'fr' => 'URL de l’espace membres pour le numéro complet (facultatif)', 'de' => 'Mitgliederbereich-URL für die vollständige Ausgabe (optional)', 'pt' => 'URL da área de membros para a edição completa (opcional)')),
        'link_click_pro' => array('category'=>'Messages','labels'=>array('en'=>'Click to view (Premium feature)','it'=>'Clicca per aprire (funzione PRO)','es'=>'Haz clic para ver (función PRO)','fr'=>'Cliquez pour voir (fonction PRO)','de'=>'Klicken zum Anzeigen (PRO-Funktion)','pt'=>'Clique para ver (recurso PRO)')),
        'link_page_pro' => array('category'=>'Messages','labels'=>array('en'=>'Link to page (Premium feature)','it'=>'Link alla pagina (funzione PRO)','es'=>'Enlace a página (función PRO)','fr'=>'Lien vers la page (fonction PRO)','de'=>'Link zur Seite (PRO-Funktion)','pt'=>'Link para a página (recurso PRO)')),
        'loading' => array('category' => 'Messages', 'labels' => array('en' => 'Loading...', 'it' => 'Caricamento...', 'es' => 'Cargando...', 'fr' => 'Chargement...', 'de' => 'Wird geladen...', 'pt' => 'Carregando...')),
        'load_error' => array('category' => 'Messages', 'labels' => array('en' => 'Error loading flipbook', 'it' => 'Errore nel caricamento del flipbook', 'es' => 'Error al cargar la revista', 'fr' => 'Erreur de chargement du flipbook', 'de' => 'Fehler beim Laden des Flipbooks', 'pt' => 'Erro ao carregar o flipbook')),
        'pdf_missing' => array('category' => 'Messages', 'labels' => array('en' => 'No PDF available', 'it' => 'Nessun PDF disponibile', 'es' => 'No hay PDF disponible', 'fr' => 'Aucun PDF disponible', 'de' => 'Kein PDF verfügbar', 'pt' => 'Nenhum PDF disponível')),
        'link_pro' => array('category' => 'Messages', 'labels' => array('en' => 'Link enabled in PRO version', 'it' => 'Link disponibile nella versione PRO', 'es' => 'Enlace disponible en la versión PRO', 'fr' => 'Lien disponible dans la version PRO', 'de' => 'Link in der PRO-Version verfügbar', 'pt' => 'Link disponível na versão PRO')),
        'selling_status' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'You are selling this flipbook', 'it' => 'Stai vendendo questo flipbook', 'es' => 'Estás vendiendo este flipbook', 'fr' => 'Vous vendez ce flipbook', 'de' => 'Du verkaufst dieses Flipbook', 'pt' => 'Você está vendendo este flipbook')),
        'preview_settings_action' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Sell Flipbook', 'it' => 'Vendi flipbook', 'es' => 'Vender flipbook', 'fr' => 'Vendre flipbook', 'de' => 'Flipbook verkaufen', 'pt' => 'Vender flipbook')),
        'open_settings' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Open settings', 'it' => 'Apri impostazioni', 'es' => 'Abrir ajustes', 'fr' => 'Ouvrir les réglages', 'de' => 'Einstellungen öffnen', 'pt' => 'Abrir configurações')),
        'preview_choose_flipbook' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Select a flipbook', 'it' => 'Seleziona un flipbook', 'es' => 'Selecciona un flipbook', 'fr' => 'Sélectionner un flipbook', 'de' => 'Flipbook auswählen', 'pt' => 'Selecione um flipbook')),
        'preview_ui_only_notice' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Visitors can read the number of free pages you select.', 'it' => 'I visitatori possono leggere il numero di pagine gratuite che hai scelto.', 'es' => 'Los visitantes pueden leer el número de páginas gratuitas que elijas.', 'fr' => 'Les visiteurs peuvent lire le nombre de pages gratuites choisi.', 'de' => 'Besucher können die festgelegte Anzahl kostenloser Seiten lesen.', 'pt' => 'Os visitantes podem ler o número de páginas gratuitas escolhido.')),
        'preview_help' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Choose how many pages visitors can read for free. The rest can be offered through your payment or membership service.', 'it' => 'Scegli quante pagine possono leggere gratuitamente i visitatori. Il resto può essere venduto con il tuo servizio di pagamento o abbonamento.', 'es' => 'Elige cuántas páginas pueden leer gratis los visitantes.', 'fr' => 'Choisissez combien de pages les visiteurs peuvent lire gratuitement.', 'de' => 'Wähle, wie viele Seiten Besucher kostenlos lesen dürfen.', 'pt' => 'Escolha quantas páginas os visitantes podem ler gratuitamente.')),
        'preview_full_issue_help' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Optional link for existing buyers. Protect the destination page using your membership plugin; payment is not checked here.', 'it' => 'Link facoltativo per chi ha già acquistato. Proteggi la pagina di destinazione con il plugin membership: qui il pagamento non viene verificato.', 'es' => 'Enlace opcional para compradores. Protege la página de destino con tu plugin de membresía; aquí no se verifica el pago.', 'fr' => 'Lien facultatif pour les acheteurs. Protégez la page cible avec votre extension d’abonnement ; aucun paiement n’est vérifié ici.', 'de' => 'Optionaler Link für Käufer. Zielseite mit dem Mitgliedschaftsplugin schützen; hier erfolgt keine Zahlungsprüfung.', 'pt' => 'Link opcional para compradores. Proteja a página de destino com o plugin de membros; o pagamento não é verificado aqui.')),
        'preview_saved' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Selling settings saved.', 'it' => 'Impostazioni di vendita salvate.', 'es' => 'Opciones de vista previa guardadas.', 'fr' => 'Paramètres de l’aperçu enregistrés.', 'de' => 'Vorschau-Einstellungen gespeichert.', 'pt' => 'Configurações da prévia salvas.')),
        'preview_upgrade' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Upgrade to PRO to configure purchase and subscription links.', 'it' => 'Passa a PRO per configurare i link di acquisto e abbonamento.', 'es' => 'Actualiza a PRO para configurar enlaces de compra y suscripción.', 'fr' => 'Passez à PRO pour configurer les liens d’achat et d’abonnement.', 'de' => 'Auf PRO upgraden, um Kauf- und Abonnementlinks einzurichten.', 'pt' => 'Atualize para PRO para configurar links de compra e assinatura.')),
        'preview_back' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Back to Flipbooks', 'it' => 'Torna ai flipbook', 'es' => 'Volver a flipbooks', 'fr' => 'Retour aux flipbooks', 'de' => 'Zurück zu Flipbooks', 'pt' => 'Voltar aos flipbooks')),
        'preview_save' => array('category' => 'Sell Flipbook', 'labels' => array('en' => 'Save selling settings', 'it' => 'Salva impostazioni di vendita', 'es' => 'Guardar ajustes de venta', 'fr' => 'Enregistrer les options de vente', 'de' => 'Verkaufseinstellungen speichern', 'pt' => 'Salvar configurações de venda')),
        'free_badge' => array('category' => 'Branding', 'labels' => array('en' => 'Free PDF to Flipbook', 'it' => 'Free PDF to Flipbook', 'es' => 'Free PDF to Flipbook', 'fr' => 'Free PDF to Flipbook', 'de' => 'Free PDF to Flipbook', 'pt' => 'Free PDF to Flipbook')),
    );
}

function fptf_text_locale($locale = null) {
    if ($locale === null) $locale = function_exists('determine_locale') ? determine_locale() : get_locale();
    $code = strtolower(substr(str_replace('_', '-', (string) $locale), 0, 2));
    return in_array($code, array('en','it','es','fr','de','pt'), true) ? $code : 'en';
}
function fptf_get_text($key, $language = null) {
    $catalogue = fptf_text_catalogue();
    if (!isset($catalogue[$key])) return (string) $key;
    $lang = fptf_text_locale($language);
    $overrides = get_option('fptf_custom_texts', array());
    if (isset($overrides[$lang][$key]) && is_string($overrides[$lang][$key]) && trim($overrides[$lang][$key]) !== '') {
        return $overrides[$lang][$key];
    }
    return isset($catalogue[$key]['labels'][$lang]) ? $catalogue[$key]['labels'][$lang] : $catalogue[$key]['labels']['en'];
}
function fptf_get_frontend_texts() {
    $texts = array();
    foreach (fptf_text_catalogue() as $key => $meta) $texts[$key] = fptf_get_text($key, get_locale());
    return $texts;
}
function fptf_enqueue_reader_texts() {
    wp_localize_script('flipbook-js', 'FPTF_TEXTS', fptf_get_frontend_texts());
    wp_localize_script('fptf-premium', 'FPTF_TEXTS_PREMIUM', fptf_get_frontend_texts());
}
function fptf_customize_texts_page() {
    if (!current_user_can('manage_options')) return;
    $catalogue = fptf_text_catalogue();
    $lang = isset($_GET['lang']) ? sanitize_key(wp_unslash($_GET['lang'])) : fptf_text_locale();
    if (!in_array($lang, array('en','it','es','fr','de','pt'), true)) $lang = 'en';
    $saved = get_option('fptf_custom_texts', array());
    $langs = array('en'=>'English','it'=>'Italiano','es'=>'Español','fr'=>'Français','de'=>'Deutsch','pt'=>'Português');
    echo '<div class="wrap fptf-customize-texts"><h1>Customize Texts</h1><p>Customize all reader-facing labels and messages. Leave a field blank to use its translated default. Changes are saved for each language and preserved across plugin updates.</p>';
    if (isset($_GET['updated'])) echo '<div class="notice notice-success is-dismissible"><p>Texts saved.</p></div>';
    echo '<nav class="nav-tab-wrapper">';
    foreach ($langs as $code => $name) {
        echo '<a class="nav-tab '.($lang===$code?'nav-tab-active':'').'" href="'.esc_url(admin_url('admin.php?page=fptf-customize-texts&lang='.$code)).'">'.esc_html($name).'</a>';
    }
    echo '</nav><form method="post" action="'.esc_url(admin_url('admin-post.php')).'">';
    wp_nonce_field('fptf_save_custom_texts_'.$lang);
    echo '<input type="hidden" name="action" value="fptf_save_custom_texts"><input type="hidden" name="lang" value="'.esc_attr($lang).'">';
    $prev = '';
    foreach ($catalogue as $key => $meta) {
        if ($prev !== $meta['category']) { if ($prev !== '') echo '</table>'; $prev=$meta['category']; echo '<h2>'.esc_html($prev).'</h2><table class="form-table" role="presentation">'; }
        $fallback = $meta['labels'][$lang];
        $value = isset($saved[$lang][$key]) ? $saved[$lang][$key] : '';
        echo '<tr><th scope="row"><label for="fptf-text-'.esc_attr($key).'">'.esc_html($meta['labels']['en']).'</label></th><td>';
        if (strlen($fallback) > 85 || $key === 'preview_end') {
            echo '<textarea rows="2" class="large-text" id="fptf-text-'.esc_attr($key).'" name="texts['.esc_attr($key).']" placeholder="'.esc_attr($fallback).'">'.esc_textarea($value).'</textarea>';
        } else {
            echo '<input class="regular-text" id="fptf-text-'.esc_attr($key).'" name="texts['.esc_attr($key).']" value="'.esc_attr($value).'" placeholder="'.esc_attr($fallback).'">';
        }
        echo '<p class="description">Default: '.esc_html($fallback).'</p></td></tr>';
    }
    if ($prev !== '') echo '</table>';
    submit_button('Save Texts');
    echo '<button type="submit" class="button" name="reset_language" value="1" onclick="return confirm(&quot;Restore all default texts for this language?&quot;);">Reset Defaults (this language)</button>';
    echo '</form></div>';
}
function fptf_save_custom_texts() {
    if (!current_user_can('manage_options')) wp_die('Not allowed');
    $lang = isset($_POST['lang']) ? sanitize_key(wp_unslash($_POST['lang'])) : 'en';
    if (!in_array($lang, array('en','it','es','fr','de','pt'), true)) wp_die('Invalid language');
    check_admin_referer('fptf_save_custom_texts_'.$lang);
    $all = get_option('fptf_custom_texts', array());
    if (!is_array($all)) $all = array();
    if (!empty($_POST['reset_language'])) {
        unset($all[$lang]);
    } else {
        $incoming = isset($_POST['texts']) && is_array($_POST['texts']) ? wp_unslash($_POST['texts']) : array();
        $all[$lang] = array();
        foreach (fptf_text_catalogue() as $key => $meta) {
            if (isset($incoming[$key]) && is_string($incoming[$key])) {
                $value = sanitize_textarea_field($incoming[$key]);
                if ($value !== '') $all[$lang][$key] = substr($value, 0, 400);
            }
        }
    }
    update_option('fptf_custom_texts', $all, false);
    wp_safe_redirect(admin_url('admin.php?page=fptf-customize-texts&lang='.$lang.'&updated=1'));
    exit;
}
add_action('admin_post_fptf_save_custom_texts', 'fptf_save_custom_texts');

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

    // Register the parent page explicitly as the FIRST submenu.
    // WordPress otherwise may redirect the parent to the first custom submenu.
    add_submenu_page(
        'fptf-flipbook-converter',
        'PDF TO FLIPBOOK',
        'PDF TO FLIPBOOK',
        'manage_options',
        'fptf-flipbook-converter',
        'fptf_admin_page'
    );

    // Always register this AFTER the parent menu exists.
    add_submenu_page(
        'fptf-flipbook-converter',
        'Customize Texts',
        'Customize Texts',
        'manage_options',
        'fptf-customize-texts',
        'fptf_customize_texts_page'
    );

    add_submenu_page(
        'fptf-flipbook-converter',
        'Sell Flipbook',
        'Sell Flipbook',
        'manage_options',
        'fptf-free-preview',
        'fptf_free_preview_admin_page'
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
        'preview_enabled' => false,
        'preview_pages' => 5,
        'buy_issue_url' => '',
        'subscribe_url' => '',
        'full_issue_page_url' => '',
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
        'preview_enabled' => !empty($flipbook['preview_enabled']),
        'preview_pages' => max(1, min(100, absint(isset($flipbook['preview_pages']) ? $flipbook['preview_pages'] : 5))),
        'buy_issue_url' => fptf_premium_is_active() && !empty($flipbook['buy_issue_url']) ? esc_url_raw($flipbook['buy_issue_url'], array('http','https')) : '',
        'subscribe_url' => fptf_premium_is_active() && !empty($flipbook['subscribe_url']) ? esc_url_raw($flipbook['subscribe_url'], array('http','https')) : '',
        'full_issue_page_url' => fptf_premium_is_active() && !empty($flipbook['full_issue_page_url']) ? esc_url_raw($flipbook['full_issue_page_url'], array('http','https')) : '',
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

/**
 * Build a separate, shortened PDF from a local Media Library attachment.
 * Never return the original URL when Sell Flipbook is enabled.
 * Imagick/Ghostscript PDF support is host dependent; errors fail closed.
 */
function fptf_get_short_preview_url($pdf_url, $page_limit) {
    $attachment_id = attachment_url_to_postid($pdf_url);
    if (!$attachment_id) return new WP_Error('fptf_preview_source', 'The original PDF must be a local WordPress Media Library attachment.');
    $source = get_attached_file($attachment_id);
    if (!$source || !is_readable($source) || !is_file($source)) {
        return new WP_Error('fptf_preview_source', 'The source PDF is not readable on this server.');
    }
    $uploads = wp_upload_dir();
    if (!empty($uploads['error'])) return new WP_Error('fptf_preview_storage', $uploads['error']);
    $dir = trailingslashit($uploads['basedir']) . 'fptf-previews';
    $url_dir = trailingslashit($uploads['baseurl']) . 'fptf-previews';
    $page_limit = max(1, min(100, absint($page_limit)));
    $key = hash('sha256', $attachment_id . '|' . realpath($source) . '|' . filesize($source) . '|' . filemtime($source) . '|' . $page_limit);
    $filename = 'preview-' . $key . '.pdf';
    $target = trailingslashit($dir) . $filename;
    if (is_file($target) && filesize($target) > 100) return trailingslashit($url_dir) . $filename;
    if (!class_exists('Imagick')) {
        return new WP_Error('fptf_preview_imagick', 'The server cannot create a preview PDF: Imagick with PDF support is required.');
    }
    if (!wp_mkdir_p($dir)) return new WP_Error('fptf_preview_storage', 'Cannot create the preview storage directory.');
    $temp = wp_tempnam($filename, $dir);
    if (!$temp) return new WP_Error('fptf_preview_storage', 'Cannot create a temporary preview file.');
    $output = null;
    try {
        $probe = new Imagick();
        $probe->pingImage($source);
        $num_pages = $probe->getNumberImages();
        $probe->clear();
        $probe->destroy();
        if (!$num_pages) throw new Exception('Cannot determine the number of pages in the PDF.');
        $pages = min($page_limit, $num_pages);
        $output = new Imagick();
        for ($i = 0; $i < $pages; $i++) {
            $page = new Imagick();
            $page->setResolution(110, 110);
            $page->setBackgroundColor('white');
            $page->readImage($source . '[' . $i . ']');
            $page->setImageBackgroundColor('white');
            $flattened = $page->mergeImageLayers(Imagick::LAYERMETHOD_FLATTEN);
            $flattened->setImageFormat('pdf');
            $flattened->setImageCompressionQuality(82);
            $output->addImage($flattened);
            $flattened->clear(); $flattened->destroy();
            $page->clear(); $page->destroy();
        }
        $output->setFormat('pdf');
        if (!$output->writeImages($temp, true) || !is_file($temp) || filesize($temp) <= 100) {
            throw new Exception('The shortened preview PDF could not be written.');
        }
        if (!rename($temp, $target)) throw new Exception('Cannot save the generated preview PDF.');
        @chmod($target, 0644);
        return trailingslashit($url_dir) . $filename;
    } catch (Exception $e) {
        return new WP_Error('fptf_preview_generation', 'Could not generate the shortened PDF: ' . $e->getMessage());
    } finally {
        if ($output instanceof Imagick) { $output->clear(); $output->destroy(); }
        if (is_file($temp)) @unlink($temp);
    }
}

/** Free Preview administration: separate screen, never changes parent menu URL. */
function fptf_free_preview_admin_page() {
    if (!current_user_can('manage_options')) return;
    $flipbooks = get_option('fptf_flipbooks', array());
    $id = isset($_REQUEST['flipbook_id']) ? sanitize_text_field(wp_unslash($_REQUEST['flipbook_id'])) : '';
    if (!$id && $flipbooks) $id = (string) array_key_first($flipbooks);
    $notice = ''; $notice_error = false;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fptf_save_free_preview'])) {
        check_admin_referer('fptf_save_free_preview_' . $id, 'fptf_preview_settings_nonce');
        if (!isset($flipbooks[$id])) wp_die(esc_html__('Flipbook not found.', 'free-pdf-to-flipbook'));
        $current = $flipbooks[$id];
        $enable = !empty($_POST['fptf_preview_enabled']);
        $pages = isset($_POST['fptf_preview_pages']) ? max(1, min(100, absint(wp_unslash($_POST['fptf_preview_pages'])))) : 5;
        // Save settings regardless of server-side PDF tooling. Rendering handles
        // automatic shortened-PDF generation and falls back to the original PDF
        // with a client-side page limit when Imagick/Ghostscript is unavailable.
        $flipbooks[$id]['preview_enabled'] = $enable;
        $flipbooks[$id]['preview_pages'] = $pages;
        // Clear legacy shortened-PDF settings from previous versions.
        unset($flipbooks[$id]['preview_url']);
        if (fptf_premium_is_active()) {
            foreach (array('buy_issue_url' => 'fptf_buy_issue_url', 'subscribe_url' => 'fptf_subscribe_url', 'full_issue_page_url' => 'fptf_full_issue_page_url') as $key => $field) {
                $flipbooks[$id][$key] = isset($_POST[$field]) ? esc_url_raw(wp_unslash($_POST[$field]), array('http','https')) : '';
            }
        }
        update_option('fptf_flipbooks', $flipbooks);
        if (!$notice_error) $notice = fptf_get_text('preview_saved');
    }
    echo '<div class="wrap fptf-admin-wrap"><h1>' . esc_html(fptf_get_text('preview')) . '</h1>';
    echo '<p><a class="button" href="' . esc_url(admin_url('admin.php?page=fptf-flipbook-converter')) . '">' . esc_html(fptf_get_text('preview_back')) . '</a></p>';
    if ($notice) echo '<div class="notice ' . ($notice_error ? 'notice-error' : 'notice-success') . '"><p>' . esc_html($notice) . '</p></div>';
    if (!$flipbooks) { echo '<p>' . esc_html(fptf_get_text('pdf_missing')) . '</p></div>'; return; }
    echo '<form method="get"><input type="hidden" name="page" value="fptf-free-preview"><label for="fptf-choice"><strong>' . esc_html(fptf_get_text('preview_choose_flipbook')) . '</strong></label> <select id="fptf-choice" name="flipbook_id">';
    foreach ($flipbooks as $bid => $book) echo '<option value="' . esc_attr($bid) . '" ' . selected($id, $bid, false) . '>' . esc_html(basename((string) wp_parse_url($book['url'], PHP_URL_PATH))) . '</option>';
    echo '</select> <button class="button">' . esc_html(fptf_get_text('open_settings')) . '</button></form>';
    if (!isset($flipbooks[$id])) { echo '</div>'; return; }
    $settings = fptf_normalize_flipbook_settings($flipbooks[$id]);
    echo '<div class="fptf-panel fptf-preview-control"><h2>' . esc_html(basename((string) wp_parse_url($flipbooks[$id]['url'], PHP_URL_PATH))) . '</h2>';
    echo '<p>' . esc_html(fptf_get_text('preview_help')) . '</p>';
    echo '<form method="post">';
    wp_nonce_field('fptf_save_free_preview_' . $id, 'fptf_preview_settings_nonce');
    echo '<input type="hidden" name="flipbook_id" value="' . esc_attr($id) . '">';
    echo '<p><label><input type="checkbox" name="fptf_preview_enabled" value="1" ' . checked($settings['preview_enabled'], true, false) . '> <strong>' . esc_html(fptf_get_text('enable_preview')) . '</strong></label></p>';
    echo '<p><label for="fptf-page-limit"><strong>' . esc_html(fptf_get_text('free_pages')) . '</strong></label><br><input id="fptf-page-limit" type="number" min="1" max="100" name="fptf_preview_pages" value="' . esc_attr($settings['preview_pages']) . '"></p>';
    echo '<hr><h2>' . esc_html(fptf_get_text('payment_links')) . ' (PRO)</h2>';
    foreach (array('buy_issue_url' => array('fptf_buy_issue_url','buy_issue_url'),'subscribe_url' => array('fptf_subscribe_url','annual_subscription_url'),'full_issue_page_url' => array('fptf_full_issue_page_url','full_issue_url')) as $key => $meta) {
        echo '<p><label><strong>' . esc_html(fptf_get_text($meta[1])) . '</strong><br><input type="url" class="regular-text" name="' . esc_attr($meta[0]) . '" value="' . esc_attr($settings[$key]) . '" placeholder="https://..." ' . disabled(!fptf_premium_is_active(), true, false) . '></label></p>';
    }
    echo '<p class="description">' . esc_html(fptf_get_text('preview_full_issue_help')) . '</p>';
    if (!fptf_premium_is_active()) echo '<p class="fptf-pro-note">' . esc_html(fptf_get_text('preview_upgrade')) . '</p>';
    echo '<p><button class="button button-primary" type="submit" name="fptf_save_free_preview" value="1">' . esc_html(fptf_get_text('preview_save')) . '</button> &nbsp; <a class="button" href="' . esc_url(fptf_get_flipbook_preview_url($id)) . '" target="_blank" rel="noopener">Preview</a></p>';
    echo '</form></div></div>';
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
                'preview_enabled' => false,
                'preview_pages' => 5,
                        'buy_issue_url' => '',
                'subscribe_url' => '',
        'full_issue_page_url' => '',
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
            if ($message_type !== 'error') $message = '<strong>Settings saved.</strong>';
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
            <a class="button button-secondary" href="<?php echo esc_url(admin_url('admin.php?page=fptf-customize-texts')); ?>">Customize Texts</a>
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
                        <button type="button" class="button fptf-soft-button" id="fptf-select-pdf"><?php echo esc_html(fptf_get_text('select_pdf')); ?></button>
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
            // WordPress stores generated PDF cover images as attachment metadata;
            // deriving filename from the PDF URL is not reliable.
            $cover_attachment_id = attachment_url_to_postid($flipbook['url']);
            $preview_image = $cover_attachment_id ? wp_get_attachment_image_url($cover_attachment_id, 'medium') : false;
            if (!$preview_image && $cover_attachment_id) {
                $preview_image = wp_get_attachment_image_url($cover_attachment_id, 'thumbnail');
            }
            $file_name = basename(wp_parse_url($pdf_url, PHP_URL_PATH));

            echo '<tr>';
            echo '<td class="fptf-flipbook-info">';
            if ($preview_image) {
                echo '<img class="fptf-cover" src="' . esc_url($preview_image) . '" alt="Cover preview" loading="lazy" data-fptf-cover-pdf="' . esc_url($flipbook['url']) . '">';
            } else {
                // Client-side first-page rendering also works where Imagick is unavailable.
                echo '<canvas class="fptf-cover fptf-cover-canvas" width="144" height="192" role="img" aria-label="Cover preview" data-fptf-cover-pdf="' . esc_url($flipbook['url']) . '"></canvas>';
            }
            if (!empty($settings['preview_enabled'])) {
                echo '<span class="fptf-selling-status">' . esc_html(fptf_get_text('selling_status', get_locale())) . '</span>';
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
            echo '<a class="button button-secondary" href="' . esc_url(admin_url('admin.php?page=fptf-free-preview&flipbook_id=' . rawurlencode((string) $id))) . '">' . esc_html(fptf_text_catalogue()['preview_settings_action']['labels'][fptf_text_locale(get_locale())]) . '</a>';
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
    wp_enqueue_style('flipstyle-css', plugins_url('css/flipstyle.css', __FILE__), array(), '3.1.18');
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
    wp_enqueue_script('flipbook-js', plugins_url('js/fptf-flipbook.js', __FILE__), array('jquery', 'turn-js'), '3.1.18', true);
    wp_localize_script('flipbook-js', 'FPTF_TEXTS', fptf_get_frontend_texts());

    wp_enqueue_style('fptf-premium', plugins_url('css/premium.css', __FILE__), array(), '3.1.0');
    wp_enqueue_script('fptf-premium', plugins_url('js/fptf-premium.js', __FILE__), array('jquery'), '3.1.18', true);
    wp_localize_script('fptf-premium', 'FPTF_TEXTS_PREMIUM', fptf_get_frontend_texts());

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
    $preview_enabled = !empty($settings['preview_enabled']) && (!is_admin() || $force_render);
    $served_url = $pdf_url;
    if ($preview_enabled) {
        $preview_url = fptf_get_short_preview_url($pdf_url, $settings['preview_pages']);
        // When the server cannot generate a shortened PDF, keep Sell Flipbook
        // working by applying the existing PDF.js page limit to the original.
        // The JavaScript viewer only renders/turns the first configured N pages.
        if (!is_wp_error($preview_url)) {
            $served_url = $preview_url;
        }
    }
    $instance_id = 'fptf-flipbook-' . wp_unique_id();

    $config = array(
        'instanceId' => $instance_id,
        'pdfUrl' => $served_url,
        'previewEnabled' => $preview_enabled ? 'true' : 'false',
        'previewPages' => $preview_enabled ? (int) $settings['preview_pages'] : 0,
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
        echo '<button type="button" class="flipbook1-arrow1 left-arrow1" aria-label="' . esc_attr(fptf_get_text('previous_page', get_locale())) . '"></button>';
        echo '<div class="container">';
        echo '<div class="fptf-magazine" id="' . esc_attr($instance_id) . '"></div>';
        echo '</div>';
        echo '<button type="button" class="flipbook1-arrow1 right-arrow1" aria-label="' . esc_attr(fptf_get_text('next_page', get_locale())) . '"></button>';
        echo '</div>';
        if ($preview_enabled) {
            echo '<section class="fptf-preview-cta" aria-live="polite" hidden>';
            echo '<h3>' . esc_html(fptf_get_text('preview_title', get_locale())) . '</h3>';
            echo '<p>' . esc_html(fptf_get_text('preview_end', get_locale())) . '</p>';
            if (fptf_premium_is_active()) {
                if (!empty($settings['buy_issue_url'])) echo '<a class="fptf-preview-buy" href="' . esc_url($settings['buy_issue_url']) . '">' . esc_html(fptf_get_text('buy_issue', get_locale())) . '</a>';
                if (!empty($settings['subscribe_url'])) echo '<a class="fptf-preview-buy fptf-preview-subscribe" href="' . esc_url($settings['subscribe_url']) . '">' . esc_html(fptf_get_text('annual_subscription', get_locale())) . '</a>';
                if (!empty($settings['full_issue_page_url'])) echo '<div class="fptf-full-issue-access"><a href="' . esc_url($settings['full_issue_page_url']) . '">' . esc_html(fptf_get_text('already_purchased', get_locale())) . '</a></div>';
            }
            echo '</section>';
        }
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

    if ($screen->id === 'toplevel_page_fptf-flipbook-converter' || $screen->id === 'pdf-to-flipbook_page_fptf-free-preview' || $screen->id === 'admin_page_fptf-free-preview') {
        wp_enqueue_media();
        if ($screen->id === 'toplevel_page_fptf-flipbook-converter') {
            wp_enqueue_script('fptf-cover-pdfjs', plugins_url('js/pdf.js', __FILE__), array(), '3.5.141', true);
            wp_enqueue_script('fptf-cover-render', plugins_url('js/admin-covers.js', __FILE__), array('fptf-cover-pdfjs'), '2.1.9', true);
            wp_add_inline_script('fptf-cover-render', 'window.FPTF_COVER_WORKER = ' . wp_json_encode(plugins_url('js/pdf.worker.js', __FILE__)) . ';', 'before');
        }
        wp_enqueue_script('fptf-admin-media', plugins_url('admin-media.js', __FILE__), array('jquery'), '3.1.19', true);
        wp_localize_script('fptf-admin-media', 'FPTF_ADMIN', array(
            'isPremium' => fptf_premium_is_active() ? 1 : 0,
            'premiumUrl' => admin_url('admin.php?page=fptf-premium'),
            'previewSelectTitle' => fptf_get_text('preview_optional_pdf'),
            'previewSelectButton' => fptf_get_text('select_pdf'),
        ));
        wp_enqueue_style('fptf-admin-style', plugins_url('css/admin.css', __FILE__), array(), '3.1.19');
    }

    if ($screen->id === 'admin_page_fptf-flipbook-preview') {
        wp_enqueue_style('flipstyle-css', plugins_url('css/flipstyle.css', __FILE__), array(), '3.1.18');
        wp_enqueue_style('fptf-premium', plugins_url('css/premium.css', __FILE__), array(), '3.1.0');
        wp_enqueue_script('pdf-js', plugins_url('js/pdf.js', __FILE__), array(), '3.5.141', true);
        wp_enqueue_script('jquery');
        wp_enqueue_script('turn-js', plugins_url('js/turnV5.js', __FILE__), array('jquery'), '3.1.0', true);
        wp_enqueue_script('flipbook-js', plugins_url('js/fptf-flipbook.js', __FILE__), array('jquery', 'turn-js'), '3.1.18', true);
    wp_localize_script('flipbook-js', 'FPTF_TEXTS', fptf_get_frontend_texts());
        wp_enqueue_script('fptf-premium', plugins_url('js/fptf-premium.js', __FILE__), array('jquery'), '3.1.18', true);
    wp_localize_script('fptf-premium', 'FPTF_TEXTS_PREMIUM', fptf_get_frontend_texts());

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

