<?php
// Fonctionnalités du thème enfant Mindly.
// Charge le composant carte sur le site et dans l'éditeur
function mindly_charger_composants() {
    wp_enqueue_style(
        'mindly-card',
        get_stylesheet_directory_uri() . '/assets/css/components/card.css',
        array(),
        wp_get_theme()->get( 'Version' )
    );
        wp_enqueue_style(
        'mindly-header',
        get_stylesheet_directory_uri() . '/assets/css/components/header.css',
        array(),
        wp_get_theme()->get( 'Version' )
    );
    wp_enqueue_style(
        'mindly-footer',
        get_stylesheet_directory_uri() . '/assets/css/components/footer.css',
        array(),
        wp_get_theme()->get( 'Version' )
    );
      wp_enqueue_style(
        'mindly-buttons',
        get_stylesheet_directory_uri() . '/assets/css/components/buttons.css',
        array(),
        wp_get_theme()->get( 'Version' )
    );
    wp_enqueue_style(
        'mindly-comprendre',
        get_stylesheet_directory_uri() . '/assets/css/components/comprendre.css',
        array(),
        wp_get_theme()->get( 'Version' )
    );
    wp_enqueue_style(
        'mindly-accueil',
        get_stylesheet_directory_uri() . '/assets/css/components/accueil.css',
        array(),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'mindly_charger_composants' );

function mindly_style_editeur() {
    add_editor_style( 'assets/css/components/card.css' );
    add_editor_style( 'assets/css/components/header.css' );
    add_editor_style( 'assets/css/components/footer.css' );
    add_editor_style( 'assets/css/components/buttons.css' );
    add_editor_style( 'assets/css/components/comprendre.css' );
    add_editor_style( 'assets/css/components/accueil.css' );
}
add_action( 'after_setup_theme', 'mindly_style_editeur' );