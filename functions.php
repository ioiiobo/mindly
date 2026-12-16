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


/* ===========================================================================
 * 5. Textes de Profile Builder en français
 * ===========================================================================
 * L'extension Profile Builder (inscription et connexion) n'a pas de
 * traduction française installée sur le serveur : ses textes restent en
 * anglais. On traduit nous-mêmes ceux qui s'affichent sur les pages
 * Inscription et Connexion.
 * Le filtre « gettext » est appelé par WordPress pour chaque texte à
 * traduire. On ne touche qu'aux textes de Profile Builder (domaine
 * « profile-builder ») : si le texte est dans notre liste, on renvoie
 * notre version française, sinon on laisse le texte tel quel.
 * Les « %s », « %d », « %1$s »… sont remplacés par l'extension
 * (un nombre, un nom d'utilisateur…) : il faut les garder. */

function mindly_traduire_profile_builder( $traduction, $texte, $domaine ) {
	if ( 'profile-builder' !== $domaine ) {
		return $traduction;
	}

	$textes = array(
		// Page Inscription
		'Register'                                           => 'Inscription',
		'Minimum length of %d characters.'                   => '%d caractères minimum.',
		'This field is required'                             => 'Ce champ est obligatoire',
		'There was an error in the submitted form'           => 'Le formulaire contient une erreur.',
		'This username already exists.'                      => 'Ce nom d’utilisateur est déjà pris.',
		'This username is invalid because it uses illegal characters.' => 'Ce nom d’utilisateur contient des caractères non autorisés.',
		'Please enter a valid username.'                     => 'Entre un nom d’utilisateur valide.',
		'This email is already in use.'                      => 'Cette adresse e-mail est déjà utilisée.',
		'The email you entered is not a valid email address.' => 'Cette adresse e-mail n’est pas valide.',
		'The password must have the minimum length of %s characters' => 'Le mot de passe doit contenir au moins %s caractères',
		'The account %1$s has been successfully created!'    => 'Le compte %1$s a bien été créé !',
		'Your account has been successfully created!'        => 'Ton compte a bien été créé !',
		'Something went wrong while creating the user account, please try again.' => 'Un problème est survenu pendant la création du compte. Réessaie.',
		"You are currently logged in as %1s. You don't need another account. %2s" => 'Tu utilises déjà le compte %1s. Tu n’as pas besoin d’un autre compte. %2s',
		'Log out of this account.'                           => 'Se déconnecter.',

		// Page Connexion
		'Log In'                                             => 'Connexion',
		'Username'                                           => 'Nom d’utilisateur',
		'Password'                                           => 'Mot de passe',
		'Remember Me'                                        => 'Se souvenir de moi',
		'Lost your password?'                                => 'Mot de passe oublié ?',
		'ERROR: '                                            => 'Erreur : ',
		'ERROR:'                                             => 'Erreur :',
		'The username field is empty'                        => 'Le nom d’utilisateur est vide',
		'The password field is empty.'                       => 'Le mot de passe est vide.',
		'Invalid username.'                                  => 'Ce nom d’utilisateur n’existe pas.',
		'The password you entered is incorrect.'             => 'Le mot de passe est incorrect.',
		'The credentials you entered are incorrect.'         => 'Le nom d’utilisateur ou le mot de passe est incorrect.',
		'Both fields are empty.'                             => 'Les deux champs sont vides.',
		'The username/email field is empty'                  => 'Le nom d’utilisateur est vide',
		'Invalid username or email.'                         => 'Ce nom d’utilisateur n’existe pas.',
		'You are currently logged in as %1$s. %2$s'          => 'Tu utilises le compte %1$s. %2$s',
		'Log out of this account'                            => 'Se déconnecter',
		'Logout'                                             => 'Déconnexion',
	);

	return $textes[ $texte ] ?? $traduction;
}
add_filter( 'gettext', 'mindly_traduire_profile_builder', 10, 3 );

/* ===========================================================================
 * 6. PAGE DÉFIS — Partie 1 : afficher un bloc selon la connexion
 * ===========================================================================
 * Sur un bloc Gutenberg, la classe :
 *   - « si-connecte »   : le bloc n'est affiché qu'aux membres connectés ;
 *   - « si-deconnecte » : le bloc n'est affiché qu'aux visiteurs.
 * Les groupes et autres blocs sont retirés de la page par PHP.
 * Les liens du menu sont cachés par le CSS (defis.css), sinon WordPress
 * coupe le menu en deux listes.
 * Un lien du menu dont l'adresse est « #deconnexion » devient le vrai lien
 * de déconnexion (retour à l'accueil après la déconnexion). */

function mindly_afficher_selon_connexion( $contenu, $bloc ) {
	$liens_du_menu = array( 'core/navigation-link', 'core/navigation-submenu', 'core/home-link' );
	$est_un_lien   = in_array( $bloc['blockName'], $liens_du_menu, true );

	if ( ! $est_un_lien ) {
		$classes  = ' ' . ( $bloc['attrs']['className'] ?? '' ) . ' ';
		$connecte = is_user_logged_in();

		if ( str_contains( $classes, ' si-connecte ' ) && ! $connecte ) {
			return '';
		}
		if ( str_contains( $classes, ' si-deconnecte ' ) && $connecte ) {
			return '';
		}
	}

	if ( str_contains( $contenu, 'href="#deconnexion"' ) ) {
		$lien    = esc_url( wp_logout_url( home_url( '/' ) ) );
		$contenu = str_replace( 'href="#deconnexion"', 'href="' . $lien . '"', $contenu );
	}

	return $contenu;
}
add_filter( 'render_block', 'mindly_afficher_selon_connexion', 10, 2 );


/* ===========================================================================
 * 6. PAGE DÉFIS — Partie 2 : charger defis.js (ouvrir / fermer les pop-ups)
 * =========================================================================== */

function mindly_charger_defis() {
	wp_enqueue_script(
		'mindly-defis',
		get_stylesheet_directory_uri() . '/assets/js/defis.js',
		array(),
		mindly_version( 'assets/js/defis.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mindly_charger_defis' );