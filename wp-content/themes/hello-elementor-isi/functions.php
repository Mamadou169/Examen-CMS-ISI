<?php
/**
 * Theme enfant ISI SUPTECH - functions.php
 * Toutes les personnalisations vont ici.
 */

// Charger les styles parent + enfant dans le bon ordre
add_action( 'wp_enqueue_scripts', 'isi_child_enqueue_styles' );
function isi_child_enqueue_styles() {
    // Style du theme parent
    wp_enqueue_style(
        'hello-elementor-style',
        get_template_directory_uri() . '/style.css',
        [],
        wp_get_theme()->parent()->get( 'Version' )
    );

    // Style du theme enfant (surcharge le parent)
    wp_enqueue_style(
        'hello-elementor-isi-style',
        get_stylesheet_uri(),
        [ 'hello-elementor-style' ],
        wp_get_theme()->get( 'Version' )
    );
}

// Charger notre script JS custom
add_action( 'wp_enqueue_scripts', 'isi_enqueue_scripts' );
function isi_enqueue_scripts() {
    wp_enqueue_script(
        'isi-main',                             // handle unique
        get_stylesheet_directory_uri() . '/js/isi-main.js',
        [ 'jquery' ],                            // dependances
        '1.0.0',                                // version (cache busting)
        true                                    // charger en bas de page
    );

    // Passer des donnees PHP vers JavaScript (wp_localize_script)
    wp_localize_script( 'isi-main', 'isiData', [
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'isi-nonce' ),
        'siteurl' => get_site_url(),
    ] );
}

/* ===============================================
   1. MODIFIER LE TITRE DU SITE DANS L'ADMIN
   =============================================== */
add_filter( 'admin_title', 'isi_admin_title', 10, 2 );
function isi_admin_title( $admin_title, $title ) {
    return $title . ' | ISI SUPTECH Admin';
}

/* ===============================================
   2. AJOUTER DES TYPES DE CONTENU PERSONNALISES
   (Custom Post Types) - Pour les Programmes
   =============================================== */
add_action( 'init', 'isi_register_post_types' );
function isi_register_post_types() {
    register_post_type( 'programme', [
        'labels' => [
            'name'               => 'Programmes',
            'singular_name'      => 'Programme',
            'add_new_item'       => 'Ajouter un programme',
            'edit_item'          => 'Modifier le programme',
        ],
        'public'      => true,
        'show_in_rest' => true, // active Gutenberg et WP REST API
        'supports'    => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
        'menu_icon'   => 'dashicons-book-alt',
        'has_archive' => true,
        'rewrite'     => [ 'slug' => 'programmes' ],
    ] );
}

/* ===============================================
   3. AJOUTER DES CHAMPS AU FORMULAIRE DE CONTACT
   =============================================== */
add_action( 'add_meta_boxes', 'isi_add_programme_meta' );
function isi_add_programme_meta() {
    add_meta_box(
        'isi_programme_details',
        'Details du programme',
        'isi_programme_details_html',
        'programme'
    );
}
function isi_programme_details_html( $post ) {
    $duree    = get_post_meta( $post->ID, 'duree', true );
    $diplome = get_post_meta( $post->ID, 'diplome', true );
    ?>
    <p>
        <label><strong>Duree :</strong></label>
        <input type="text" name="duree" value="<?php echo esc_attr($duree); ?>">
    </p>
    <p>
        <label><strong>Diplome delivre :</strong></label>
        <input type="text" name="diplome" value="<?php echo esc_attr($diplome); ?>">
    </p>
    <?php
}

/* ===============================================
   4. MODIFIER LE MESSAGE DU PIED DE PAGE ADMIN
   =============================================== */
add_filter( 'admin_footer_text', function() {
    return 'ISI SUPTECH &mdash; Administration du site';
} );

/* ===============================================
   5. RETIRER LES EMOJIS WORDPRESS (performance)
   =============================================== */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );

/* ===============================================
   6. OPTIMISATIONS PERFORMANCE (Module 7)
   =============================================== */
// Supprimer les styles Gutenberg (on n'utilise pas le bloc editor)
add_action( 'wp_enqueue_scripts', 'isi_remove_gutenberg_styles', 100 );
function isi_remove_gutenberg_styles() {
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'global-styles' );
}

// Desactiver l'auto-chargement des scripts jQuery UI inutiles
add_action( 'wp_enqueue_scripts', 'isi_dequeue_unused', 100 );
function isi_dequeue_unused() {
    wp_dequeue_script( 'jquery-migrate' );
}

// Lazy loading natif pour les images
add_filter( 'wp_lazy_loading_enabled', '__return_true' );

// Preconnect aux polices Google
add_action( 'wp_head', 'isi_preconnect_fonts', 1 );
function isi_preconnect_fonts() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}

/* ===============================================
   7. SECURISATION (Module 8)
   =============================================== */
// Masquer la version WordPress
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Supprimer le numero de version des assets CSS/JS
add_filter( 'style_loader_src', 'isi_remove_ver_css_js', 9999 );
add_filter( 'script_loader_src', 'isi_remove_ver_css_js', 9999 );
function isi_remove_ver_css_js( $src ) {
    if ( strpos( $src, 'ver=' ) ) {
        $src = remove_query_arg( 'ver', $src );
    }
    return $src;
}

// Desactiver l'API XML-RPC
add_filter( 'xmlrpc_enabled', '__return_false' );

// Desactiver l'enumeration des auteurs
add_action( 'template_redirect', 'isi_disable_author_enum' );
function isi_disable_author_enum() {
    if ( isset( $_GET['author'] ) ) {
        wp_redirect( home_url(), 301 );
        exit();
    }
}
?>
