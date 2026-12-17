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
 * Chaque script est chargé seulement sur la page qui l'utilise (is_page) :
 * les autres pages n'ont pas à télécharger du code qui ne sert à rien
 * (optimisation, séance 9).
 * defer : le navigateur lit d'abord toute la page, puis exécute le script.
 * Sans lui, le script ne trouverait pas encore les éléments de la page
 * (par exemple la section équipe de la page À propos). */

function mindly_charger_scripts() {
	// main.js ne sert qu'aux cartes de l'équipe : seulement sur À propos.
	if ( ! is_page( 'a-propos' ) ) {
		return;
	}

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
	// Le quiz est seulement sur les pages thème, qui sont toutes des
	// sous-pages de « Comprendre ». On regarde donc la page parente.
	$parent = wp_get_post_parent_id( get_queried_object_id() );
	if ( ! is_page() || ! $parent || 'comprendre' !== get_post_field( 'post_name', $parent ) ) {
		return;
	}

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
	// Les pop-ups des défis n'existent que sur la page Défis.
	if ( ! is_page( 'defis' ) ) {
		return;
	}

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


/* ===========================================================================
 * 6. PAGE DÉFIS — Partie 3 : les 8 défis
 * ===========================================================================
 * Pour chaque défi : titre, difficulté, durée, objectif, « pourquoi »,
 * image (dans assets/img/defis/) et niveau à partir duquel il est proposé :
 * 0 = défi d'introduction, 1 = niveau 1, 2 = niveau 2. */

function mindly_liste_defis() {
	return array(
		'sauve-aliment' => array(
			'titre'      => "Sauve un aliment du gaspillage",
			'difficulte' => "Facile",
			'duree'      => "5 min",
			'objectif'   => "Ouvre ton frigo ou tes placards et repère un aliment que tu risques d'oublier ou de ne pas consommer à temps. Choisis-le pour ton prochain repas ou ton prochain goûter !",
			'pourquoi'   => "Éviter de gaspiller un aliment et prendre conscience de ce que l'on possède déjà avant d'acheter davantage.",
			'image'      => "frigo.png",
			'niveau'     => 0,
		),
		'tenue' => array(
			'titre'      => "Compose une tenue oubliée",
			'difficulte' => "Facile",
			'duree'      => "30 min",
			'objectif'   => "Retrouve un vêtement que tu ne portes plus souvent et imagine une nouvelle tenue avec celui-ci.",
			'pourquoi'   => "On a parfois tendance à vouloir de nouveaux vêtements alors que notre armoire regorge déjà de possibilités. Redécouvrir ses vêtements permet de varier ses tenues sans acheter davantage.",
			'image'      => "tshirt.png",
			'niveau'     => 1,
		),
		'gourde' => array(
			'titre'      => "Adopte la gourde",
			'difficulte' => "Facile",
			'duree'      => "5 min",
			'objectif'   => "Remplis une gourde ou une bouteille réutilisable pour éviter d'utiliser une bouteille en plastique à usage unique. Utilise-la quotidiennement.",
			'pourquoi'   => "Les bouteilles en plastique sont souvent utilisées une seule fois avant de devenir des déchets. Utiliser une gourde permet de limiter ces emballages au quotidien.",
			'image'      => "gourde.png",
			'niveau'     => 1,
		),
		'appareils' => array(
			'titre'      => "Chouchoute tes appareils",
			'difficulte' => "Moyen",
			'duree'      => "20 min",
			'objectif'   => "Prends quelques minutes pour nettoyer tes appareils électroniques afin de mieux en prendre soin.",
			'pourquoi'   => "Prendre soin de ses appareils permet de les conserver plus longtemps et de retarder leur remplacement. Pas besoin du dernier modèle si celui que l'on possède fonctionne encore très bien !",
			'image'      => "telephone.png",
			'niveau'     => 1,
		),
		'conserver' => array(
			'titre'      => "Mieux conserver, moins jeter",
			'difficulte' => "Moyen",
			'duree'      => "30 min",
			'objectif'   => "Choisis des aliments chez toi que tu consommes régulièrement et découvre comment les conserver correctement pour éviter qu'ils ne se perdent.",
			'pourquoi'   => "Une mauvaise conservation peut accélérer la détérioration des aliments et favoriser le gaspillage. Connaître les bonnes pratiques permet de mieux profiter de ce que l'on achète.",
			'image'      => "bocaux.png",
			'niveau'     => 1,
		),
		'sac' => array(
			'titre'      => "Le sac malin",
			'difficulte' => "Facile",
			'duree'      => "5 min",
			'objectif'   => "Place un sac réutilisable près de tes affaires pour penser à l'emporter lors de tes prochaines courses.",
			'pourquoi'   => "Les sacs à usage unique s'accumulent facilement alors qu'un sac réutilisable peut servir de nombreuses fois.",
			'image'      => "sac.png",
			'niveau'     => 1,
		),
		'marketing' => array(
			'titre'      => "Décode le marketing",
			'difficulte' => "Moyen",
			'duree'      => "30 min",
			'objectif'   => "Choisis une marque que tu connais et repère deux techniques qu'elle utilise pour attirer les consommateurs.",
			'pourquoi'   => "Les marques utilisent différentes stratégies pour attirer notre attention et nous donner envie d'acheter. Les reconnaître permet de prendre du recul face aux messages publicitaires.",
			'image'      => "marketing.png",
			'niveau'     => 1,
		),
		'grand-tri' => array(
			'titre'      => "Le grand tri",
			'difficulte' => "Moyen",
			'duree'      => "2 heures",
			'objectif'   => "Fais le tri dans ton armoire et débarrasse-toi des vêtements que tu ne portes plus.",
			'pourquoi'   => "Faire le tri permet de mieux connaître ce que l'on possède et d'éviter les achats inutiles. C'est aussi l'occasion de donner une seconde vie aux vêtements oubliés.",
			'image'      => "armoire.png",
			'niveau'     => 2,
		),
	);
}

/* L'adresse de l'illustration d'un défi */
function mindly_image_defi( $defi ) {
	return get_stylesheet_directory_uri() . '/assets/img/defis/' . $defi['image'];
}

/* ===========================================================================
 * 6. PAGE DÉFIS — Partie 4 : progression du membre
 * ===========================================================================
 * Les défis réalisés sont enregistrés dans le compte du membre
 * (méta « mindly_defis_realises » : la liste des défis terminés).
 * Un compte qui n'a encore rien enregistré a fait le défi d'introduction
 * (parcours prévu : défi d'introduction → inscription).
 * Le niveau dépend du nombre de défis réalisés (voir la partie 8). */

function mindly_defis_realises() {
	$liste = get_user_meta( get_current_user_id(), 'mindly_defis_realises', true );
	return is_array( $liste ) ? $liste : array( 'sauve-aliment' );
}

/* Le niveau : le plus haut dont le seuil (« debut ») est atteint */
function mindly_niveau() {
	$total  = count( mindly_defis_realises() );
	$niveau = 1;
	foreach ( mindly_infos_niveaux() as $numero => $infos ) {
		if ( $total >= $infos['debut'] ) {
			$niveau = $numero;
		}
	}
	return $niveau;
}

/* Le nombre de défis encore disponibles pour le membre */
function mindly_nombre_defis_disponibles() {
	$realises = mindly_defis_realises();
	$niveau   = mindly_niveau();
	$nombre   = 0;
	foreach ( mindly_liste_defis() as $slug => $defi ) {
		if ( $defi['niveau'] >= 1 && $defi['niveau'] <= $niveau && ! in_array( $slug, $realises, true ) ) {
			$nombre++;
		}
	}
	return $nombre;
}

/* Remise à zéro pour les tests et le jury (administrateurs uniquement) :
   ouvrir la page Défis avec ?reinitialiser-defis=1 à la fin de l'adresse. */
function mindly_reinitialiser_defis() {
	if ( isset( $_GET['reinitialiser-defis'] ) && current_user_can( 'manage_options' ) ) {
		delete_user_meta( get_current_user_id(), 'mindly_defis_realises' );
	}
}
add_action( 'init', 'mindly_reinitialiser_defis' );



/* ===========================================================================
 * 6. PAGE DÉFIS — Partie 5 : bouton « Terminer » (enregistrer un défi)
 * ===========================================================================
 * Le formulaire de chaque pop-up envoie le défi à admin-post.php.
 * On vérifie le jeton de sécurité, que le défi existe et qu'il est bien
 * disponible pour le niveau du membre, puis on revient sur la page Défis
 * avec ?defi-termine=… pour ouvrir la pop-up Bravo. */

function mindly_terminer_defi() {
	$slug = sanitize_key( $_POST['defi'] ?? '' );
	check_admin_referer( 'mindly_terminer_' . $slug );

	$defis    = mindly_liste_defis();
	$realises = mindly_defis_realises();

	$disponible = isset( $defis[ $slug ] )
		&& $defis[ $slug ]['niveau'] >= 1
		&& $defis[ $slug ]['niveau'] <= mindly_niveau()
		&& ! in_array( $slug, $realises, true );

	if ( $disponible ) {
		$realises[] = $slug;
		update_user_meta( get_current_user_id(), 'mindly_defis_realises', $realises );
	}
	$retour = remove_query_arg( array( 'defi-termine', 'reinitialiser-defis' ), wp_get_referer() ?: home_url( '/defis/' ) );
	wp_safe_redirect( add_query_arg( 'defi-termine', $slug, $retour ) );
	exit;
}
add_action( 'admin_post_mindly_terminer_defi', 'mindly_terminer_defi' );


/* ===========================================================================
 * 6. PAGE DÉFIS — Partie 6 : code court [mindly_defis_disponibles]
 * ===========================================================================
 * Affiche les cartes des défis disponibles (pas encore réalisés, autorisés
 * par le niveau), la pop-up de chaque défi et, après un défi terminé,
 * la pop-up Bravo (ouverte automatiquement par defis.js). */

function mindly_html_popup_defi( $slug, $defi ) {
	ob_start();
	?>
	<div class="defi-popup" id="defi-<?php echo esc_attr( $slug ); ?>">
		<div class="defi-popup-boite defi-detail">
			<div class="defi-detail-texte">
				<h2><?php echo esc_html( $defi['titre'] ); ?></h2>
				<p class="defi-detail-infos">
					<span><?php echo esc_html( $defi['difficulte'] ); ?></span>
					<span><?php echo esc_html( $defi['duree'] ); ?></span>
				</p>
				<p><strong>Objectif</strong><br><?php echo esc_html( $defi['objectif'] ); ?></p>
				<p><strong>Pourquoi réaliser ce défi ?</strong><br><?php echo esc_html( $defi['pourquoi'] ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="mindly_terminer_defi">
					<input type="hidden" name="defi" value="<?php echo esc_attr( $slug ); ?>">
					<?php wp_nonce_field( 'mindly_terminer_' . $slug ); ?>
					<div class="wp-block-buttons">
						<div class="wp-block-button">
							<button type="submit" class="wp-block-button__link wp-element-button">Terminer</button>
						</div>
					</div>
				</form>
			</div>
			<div class="defi-detail-image">
				<img src="<?php echo esc_url( mindly_image_defi( $defi ) ); ?>" alt="">
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function mindly_html_bravo( $defi ) {
	ob_start();
	?>
	<div class="defi-popup" id="bravo-defi" data-ouvrir>
		<div class="defi-popup-boite">
			<figure class="wp-block-image">
				<img src="<?php echo esc_url( mindly_image_defi( $defi ) ); ?>" alt="">
			</figure>
			<h2>Bravo, défi terminé !</h2>
			<p>Tu as relevé le défi « <?php echo esc_html( $defi['titre'] ); ?> ». Ton arbre grandit, continue comme ça !</p>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function mindly_code_court_defis_disponibles() {
	if ( ! is_user_logged_in() ) {
		return '';
	}

	$defis    = mindly_liste_defis();
	$realises = mindly_defis_realises();
	$niveau   = mindly_niveau();

	$cartes = '';
	$popups = '';

	foreach ( $defis as $slug => $defi ) {
		$disponible = $defi['niveau'] >= 1
			&& $defi['niveau'] <= $niveau
			&& ! in_array( $slug, $realises, true );

		if ( ! $disponible ) {
			continue;
		}

		$cartes .= sprintf(
			'<a class="defi-vignette" href="#defi-%1$s">'
				. '<span class="defi-vignette-titre">%2$s</span>'
				. '<span class="defi-vignette-image"><img src="%3$s" alt=""></span>'
				. '<span class="defi-vignette-infos"><span>%4$s</span><span>%5$s</span></span>'
			. '</a>',
			esc_attr( $slug ),
			esc_html( $defi['titre'] ),
			esc_url( mindly_image_defi( $defi ) ),
			esc_html( $defi['difficulte'] ),
			esc_html( $defi['duree'] )
		);

		$popups .= mindly_html_popup_defi( $slug, $defi );
	}

	// Pop-up Bravo après un défi terminé
	$termine = sanitize_key( $_GET['defi-termine'] ?? '' );
	if ( $termine && isset( $defis[ $termine ] ) && in_array( $termine, $realises, true ) ) {
		$popups .= mindly_html_bravo( $defis[ $termine ] );
	}

	// Plus aucun défi disponible : un message à la place de la grille vide
	if ( '' === $cartes ) {
		return '<p class="defis-tous-faits">Tu as relevé tous les défis disponibles, d\'autres arrivent bientôt !</p>' . $popups;
	}

	return '<div class="defis-grille">' . $cartes . '</div>' . $popups;
	}
add_shortcode( 'mindly_defis_disponibles', 'mindly_code_court_defis_disponibles' );


/* ===========================================================================
 * 6. PAGE DÉFIS — Partie 7 : code court [mindly_defis_termines]
 * ===========================================================================
 * Le carrousel « Tes défis terminés » : les défis réalisés, puis des cases
 * « ? » (au moins une, et assez pour remplir 3 places). */

function mindly_code_court_defis_termines() {
	if ( ! is_user_logged_in() ) {
		return '';
	}

	$defis    = mindly_liste_defis();
	$realises = mindly_defis_realises();
	$cartes   = '';

	foreach ( $realises as $slug ) {
		if ( ! isset( $defis[ $slug ] ) ) {
			continue;
		}
		$defi    = $defis[ $slug ];
			$cartes .= sprintf(
			'<li class="defi-termine">'
				. '<button type="button" class="defi-termine-bouton">'
					. '<span class="defi-vignette-titre">%1$s</span>'
					. '<span class="defi-vignette-image"><img src="%2$s" alt=""></span>'
					. '<span class="defi-vignette-infos"><span>%3$s</span><span>%4$s</span></span>'
				. '</button>'
			.'</li>',
			esc_html( $defi['titre'] ),
			esc_url( mindly_image_defi( $defi ) ),
			esc_html( $defi['difficulte'] ),
			esc_html( $defi['duree'] )
		);
	}

	$cases_vides = max( 1, 3 - count( $realises ) );
	for ( $i = 0; $i < $cases_vides; $i++ ) {
		$cartes .= '<li class="defi-termine defi-termine-vide">'
			. '<span class="defi-vignette-titre">Un défi terminé apparaîtra ici</span>'
			. '<span class="defi-vignette-image" aria-hidden="true">?</span>'
			. '<span class="defi-vignette-infos"><span>Difficulté</span><span>Temps</span></span>'
			. '</li>';
	}

	return '<div class="defis-carrousel">'
		. '<button type="button" class="carrousel-fleche carrousel-precedent" aria-label="Défis précédents"></button>'
		. '<ul class="carrousel-piste">' . $cartes . '</ul>'
		. '<button type="button" class="carrousel-fleche carrousel-suivant" aria-label="Défis suivants"></button>'
		. '</div>';
}
add_shortcode( 'mindly_defis_termines', 'mindly_code_court_defis_termines' );


/* ===========================================================================
 * 6. PAGE DÉFIS — Partie 8 : les niveaux et le code court [mindly_progression]
 * ===========================================================================
 * Pour chaque niveau :
 *   - debut   : nombre de défis réalisés pour atteindre ce niveau ;
 *   - suivant : nombre de défis réalisés pour atteindre le niveau suivant.
 * Niveaux 4 (Engagé, 9 défis), 5 (Acteur du changement, 14) et
 * 6 (Inspirateur, 20) : à ajouter quand il y aura plus de défis. */

function mindly_infos_niveaux() {
	return array(
		1 => array(
			'nom'     => "Curieux",
			'texte'   => "Tu fais tes premiers pas vers une consommation plus responsable.",
			'image'   => "niveau-1.svg",
			'debut'   => 0,
			'suivant' => 2,
		),
		2 => array(
			'nom'     => "Explorateur",
			'texte'   => "Tu explores de nouvelles façons de consommer et découvres qu'il est possible de faire autrement.",
			'image'   => "niveau-2.svg",
			'debut'   => 2,
			'suivant' => 5,
		),
		3 => array(
			'nom'     => "Apprenti",
			'texte'   => "Tu commences à transformer tes connaissances en habitudes plus responsables.",
			'image'   => "niveau-3.svg",
			'debut'   => 5,
			'suivant' => 9,
		),
	);
}

function mindly_code_court_progression() {
	if ( ! is_user_logged_in() ) {
		return '';
	}

	$numero   = mindly_niveau();
	$niveau   = mindly_infos_niveaux()[ $numero ];
	$total    = count( mindly_defis_realises() );
	$objectif = $niveau['suivant'] - $niveau['debut'];
	$faits    = min( $total - $niveau['debut'], $objectif );
	$pourcent = (int) round( $faits / $objectif * 100 );
	$restants = $objectif - $faits;
	$image    = get_stylesheet_directory_uri() . '/assets/img/defis/' . $niveau['image']
		. '?ver=' . mindly_version( 'assets/img/defis/' . $niveau['image'] );

	$realises_texte = $faits . ( $faits > 1 ? ' défis réalisés' : ' défi réalisé' ) . ' sur ' . $objectif;

	if ( 0 === mindly_nombre_defis_disponibles() ) {
		$encore = 'Tu as relevé tous les défis disponibles, de nouveaux défis arrivent bientôt !';
	} elseif ( $restants > 0 ) {
		$encore = 'Encore ' . $restants . ( $restants > 1 ? ' défis' : ' défi' ) . ' à réaliser pour atteindre le prochain niveau !';
	} else {
		$encore = 'Bravo, tu as réalisé tous les défis de ce niveau !';
	}

	ob_start();
	?>
	<div class="progression">
		<div class="progression-niveau">
			<img class="progression-image" src="<?php echo esc_url( $image ); ?>" alt="">
			<div>
				<p class="progression-titre">Niveau <?php echo (int) $numero; ?><br><?php echo esc_html( $niveau['nom'] ); ?></p>
				<p><?php echo esc_html( $niveau['texte'] ); ?></p>
			</div>
		</div>

		<h3 class="progression-prochain">Prochain niveau</h3>
		<div class="progression-chiffres">
			<span><?php echo esc_html( $realises_texte ); ?></span>
			<span class="progression-pourcent"><?php echo (int) $pourcent; ?>%</span>
		</div>
		<div class="progression-barre" role="progressbar" aria-label="Progression vers le prochain niveau"
			aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo (int) $pourcent; ?>">
			<span style="width: <?php echo (int) $pourcent; ?>%"></span>
		</div>
		<p><?php echo esc_html( $encore ); ?></p>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'mindly_progression', 'mindly_code_court_progression' );


/* ===========================================================================
 * 7. SEO : la meta description de chaque page
 * ===========================================================================
 * La meta description est le petit texte affiché sous le titre dans les
 * résultats de Google. WordPress n'en crée pas : on l'ajoute ici, sans
 * extension (le site en a déjà beaucoup).
 *
 * D'où vient le texte ?
 *   1. de l'« Extrait » de la page, si on l'a rempli dans l'éditeur
 *      (panneau de droite > Page > Extrait) ;
 *   2. sinon, du premier vrai paragraphe de la page (50 caractères minimum) ;
 *   3. sinon (pages sans paragraphe, comme Connexion), du slogan du site
 *      (Réglages > Général > Slogan).
 * Le texte est ensuite coupé à environ 155 caractères, sans couper un mot :
 * au-delà, Google ne l'affiche pas en entier. */

/* Les pages n'ont pas de champ « Extrait » par défaut : on l'active. */
function mindly_extrait_des_pages() {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'mindly_extrait_des_pages' );

/* Le premier paragraphe d'au moins 50 caractères d'un contenu. */
function mindly_premier_paragraphe( $contenu ) {
	preg_match_all( '/<p[^>]*>(.*?)<\/p>/is', $contenu, $paragraphes );
	foreach ( $paragraphes[1] as $paragraphe ) {
		$texte = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $paragraphe ) ) );
		if ( mb_strlen( $texte ) >= 50 ) {
			return $texte;
		}
	}
	return '';
}

/* Coupe un texte à environ 155 caractères, sans couper un mot. */
function mindly_couper( $texte, $limite = 155 ) {
	if ( mb_strlen( $texte ) <= $limite ) {
		return $texte;
	}
	$texte = mb_substr( $texte, 0, $limite );
	$texte = preg_replace( '/\s+\S*$/u', '', $texte ); // retire le mot coupé
	return rtrim( $texte, ' ,;:' ) . '…';
}

function mindly_meta_description() {
	$texte = '';

	// Une page ou un article (l'accueil est aussi une page)
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( has_excerpt( $post ) ) {
			$texte = $post->post_excerpt;
		} else {
			// do_blocks : affiche les blocs de la page (sans les codes courts
			// ni les extensions), pour y trouver le premier paragraphe.
			$texte = mindly_premier_paragraphe( do_blocks( strip_shortcodes( $post->post_content ) ) );
		}
	}

	// Sinon (ou si la page n'a pas de paragraphe) : le slogan du site
	if ( '' === $texte ) {
		$texte = get_bloginfo( 'name' ) . ' : ' . get_bloginfo( 'description' );
	}

	// html_entity_decode : « &rsquo; » redevient « ’ » avant de compter les caractères
	$texte = html_entity_decode( wp_strip_all_tags( $texte ), ENT_QUOTES, 'UTF-8' );
	$texte = mindly_couper( trim( $texte ) );

	// esc_attr : un guillemet dans le texte ne peut pas casser la balise
	echo '<meta name="description" content="' . esc_attr( $texte ) . '">' . "\n";
}
add_action( 'wp_head', 'mindly_meta_description', 1 );

/* ===========================================================================
 * 7. PAGE COACH : la fiche avec le plus de points en premier (coach-ordre.js)
 * =========================================================================== */

function mindly_charger_coach_ordre() {
	// Seulement sur la page Coach.
	if ( ! is_page( 'coach' ) ) {
		return;
	}

	wp_enqueue_script(
		'mindly-coach-ordre',
		get_stylesheet_directory_uri() . '/assets/js/coach-ordre.js',
		array(),
		mindly_version( 'assets/js/coach-ordre.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mindly_charger_coach_ordre' );