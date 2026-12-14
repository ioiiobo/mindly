<?php
/**
 * Mindly — functions.php du thème enfant
 *
 * Thème enfant de Twenty Twenty-Five · projet Mindly
 * Structure inspirée du functions.php de référence du cours (Eco Starter Pack).
 *
 * Ce fichier charge le CSS du thème enfant (sur le site et dans l'éditeur)
 * et le JavaScript du thème (main.js).
 * Pour ajouter un composant : créer le fichier .css dans
 * assets/css/components/, il est chargé automatiquement.
 */

// Sécurité : ce fichier ne s'exécute que dans WordPress.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* ===========================================================================
 * Outil : numéro de version d'un fichier (vide le cache du navigateur)
 * ===========================================================================
 * On utilise la date de dernière modification du fichier : dès qu'il change,
 * le navigateur télécharge la nouvelle version. */

function mindly_version( $chemin_relatif ) {
	$chemin = get_stylesheet_directory() . '/' . ltrim( $chemin_relatif, '/' );
	return file_exists( $chemin ) ? (string) filemtime( $chemin ) : wp_get_theme()->get( 'Version' );
}

/* Liste les fichiers CSS de assets/css/components/, par ordre alphabétique. */
function mindly_fichiers_composants() {
	$fichiers = glob( get_stylesheet_directory() . '/assets/css/components/*.css' );
	if ( ! $fichiers ) {
		return array();
	}
	sort( $fichiers );
	return $fichiers;
}


/* ===========================================================================
 * 1. Charger le CSS du thème enfant sur le site
 * ===========================================================================
 * style.css du thème enfant, puis chaque composant de assets/css/components/.
 * Chaque composant dépend de style.css : il est chargé après lui. */

function mindly_charger_styles() {
	wp_enqueue_style(
		'mindly-style',
		get_stylesheet_uri(),
		array(),
		mindly_version( 'style.css' )
	);

	foreach ( mindly_fichiers_composants() as $fichier ) {
		$nom = basename( $fichier, '.css' );
		wp_enqueue_style(
			'mindly-' . $nom,
			get_stylesheet_directory_uri() . '/assets/css/components/' . $nom . '.css',
			array( 'mindly-style' ),
			mindly_version( 'assets/css/components/' . $nom . '.css' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'mindly_charger_styles' );


/* ===========================================================================
 * 2. Les mêmes styles dans l'éditeur Gutenberg
 * ===========================================================================
 * Sans ce bloc, les pages sont stylées sur le site mais pas dans l'éditeur. */

function mindly_styles_editeur() {
	$fichiers = array( 'style.css' );
	foreach ( mindly_fichiers_composants() as $fichier ) {
		$fichiers[] = 'assets/css/components/' . basename( $fichier );
	}
	add_editor_style( $fichiers );
}
add_action( 'after_setup_theme', 'mindly_styles_editeur' );


/* ===========================================================================
 * 3. Charger main.js (le JavaScript du thème)
 * ===========================================================================
 * defer : le navigateur lit d'abord toute la page, puis exécute le script.
 * Sans lui, le script ne trouverait pas encore les éléments de la page
 * (par exemple la section équipe de la page À propos). */

function mindly_charger_scripts() {
	wp_enqueue_script(
		'mindly-main',
		get_stylesheet_directory_uri() . '/assets/js/main.js',
		array(),
		mindly_version( 'assets/js/main.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mindly_charger_scripts' );


/* ===========================================================================
 * 4. Charger quiz.js (le quiz des pages thème)
 * =========================================================================== */

function mindly_charger_quiz() {
	wp_enqueue_script(
		'mindly-quiz',
		get_stylesheet_directory_uri() . '/assets/js/quiz.js',
		array(),
		mindly_version( 'assets/js/quiz.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mindly_charger_quiz' );