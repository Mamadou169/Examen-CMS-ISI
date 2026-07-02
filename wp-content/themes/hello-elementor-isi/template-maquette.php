<?php
/**
 * Template Name: Maquette Template
 * Description: A template that renders the HTML mockup if the page is not built with Elementor.
 */

// If built with Elementor, render standard Elementor content
if ( did_action( 'elementor/loaded' ) && \Elementor\Plugin::$instance->db->is_built_with_elementor( get_the_ID() ) ) {
    get_header();
    the_content();
    get_footer();
    return;
}

// Otherwise, load and render the raw mockup HTML
$slug = get_post_field( 'post_name', get_the_ID() );

// Map homepage slug to the main mockup file
if ( $slug === 'accueil' || is_front_page() ) {
    $filename = 'isi-suptech-maquette.html';
} else {
    $filename = $slug . '.html';
}

$file_path = "C:/Users/HP/Documents/CMS2_maquette_ecole/" . $filename;

if ( file_exists( $file_path ) ) {
    $html = file_get_contents( $file_path );
    
    // Replace static links with dynamic WordPress URLs
    $replacements = [
        'href="isi-suptech-maquette.html"' => 'href="' . home_url( '/' ) . '"',
        'href="formations.html"'           => 'href="' . home_url( '/formations/' ) . '"',
        'href="formation-detail.html"'     => 'href="' . home_url( '/formation-detail/' ) . '"',
        'href="admissions.html"'           => 'href="' . home_url( '/admissions/' ) . '"',
        'href="vie-etudiante.html"'        => 'href="' . home_url( '/vie-etudiante/' ) . '"',
        'href="a-propos.html"'             => 'href="' . home_url( '/a-propos/' ) . '"',
        'href="contact.html"'              => 'href="' . home_url( '/contact/' ) . '"',
        'href="actualites.html"'           => 'href="' . home_url( '/actualites/' ) . '"',
        
        // Also map menu items with hash links in homepage to correct full paths if not on homepage
        'href="#programmes"'               => is_front_page() ? 'href="#programmes"' : 'href="' . home_url( '/#programmes' ) . '"',
        'href="#master"'                   => is_front_page() ? 'href="#master"' : 'href="' . home_url( '/#master' ) . '"',
        'href="#accueil"'                  => is_front_page() ? 'href="#accueil"' : 'href="' . home_url( '/' ) . '"',
    ];
    
    $html = str_replace( array_keys( $replacements ), array_values( $replacements ), $html );
    
    // Output the custom markup
    echo $html;
} else {
    // Fallback if mockup file is missing
    get_header();
    echo '<div style="padding: 50px; text-align: center; font-family: sans-serif;">';
    echo '<h2>Maquette non trouvée</h2>';
    echo '<p>Fichier manquant : ' . esc_html( $file_path ) . '</p>';
    echo '</div>';
    get_footer();
}
