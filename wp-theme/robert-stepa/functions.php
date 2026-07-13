<?php
/**
 * Robert Stepa — fonctions du thème.
 *
 * Thème vitrine sur mesure : markup statique porté dans des templates PHP.
 * Les assets (CSS/JS/polices) sont chargés ici via les hooks WordPress.
 *
 * @package robert-stepa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Pas d'accès direct.
}

define( 'ROBERT_STEPA_VERSION', '1.7.9' );

// SEO : titres, métas, Open Graph, favicons, JSON-LD, identité du site.
require get_template_directory() . '/inc/seo.php';

/**
 * Supports de thème.
 */
function robert_stepa_setup() {
	// Laisse WordPress (et le plugin SEO) gérer la balise <title>.
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	// Menu principal (optionnel : la nav est codée en dur dans header.php pour la fidélité au design).
	register_nav_menus(
		array(
			'primary' => __( 'Navigation principale', 'robert-stepa' ),
		)
	);
}
add_action( 'after_setup_theme', 'robert_stepa_setup' );

/**
 * Préconnexion aux serveurs de polices Google (perf / Core Web Vitals).
 */
function robert_stepa_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'robert_stepa_resource_hints', 10, 2 );

/**
 * Chargement des styles et scripts.
 */
function robert_stepa_assets() {
	$uri = get_template_directory_uri();

	// Polices Google (Hanken Grotesk + Source Serif 4) — mêmes familles que le site statique.
	wp_enqueue_style(
		'robert-stepa-fonts',
		'https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&family=Source+Serif+4:ital,opsz,wght@1,8..60,400;1,8..60,500&display=swap',
		array(),
		null
	);

	// Feuille de styles principale (copie de styles.css).
	// styles.css reste un <link> bloquant normal ; il ne dépend pas de la police
	// (celle-ci passe en chargement asynchrone, voir robert_stepa_async_font_css).
	wp_enqueue_style(
		'robert-stepa-main',
		$uri . '/assets/css/styles.css',
		array(),
		ROBERT_STEPA_VERSION
	);

	// Le thème WordPress exige que style.css soit reconnu ; on le charge sans poids (en-tête seul).
	wp_enqueue_style( 'robert-stepa-style', get_stylesheet_uri(), array(), ROBERT_STEPA_VERSION );

	// JS interactif (dropdown nav, menu mobile, lecteur audio démo, rotateur, formulaire démo).
	wp_enqueue_script(
		'robert-stepa-app',
		$uri . '/assets/js/app.js',
		array(),
		ROBERT_STEPA_VERSION,
		true // dans le footer.
	);

	// Composant <image-slot> : uniquement la page d'accueil (seul gabarit qui l'emploie).
	if ( is_front_page() ) {
		wp_enqueue_script(
			'robert-stepa-image-slot',
			$uri . '/assets/js/image-slot.js',
			array(),
			ROBERT_STEPA_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'robert_stepa_assets' );

/**
 * Charge la feuille de polices Google sans bloquer le rendu : media="print" puis
 * bascule en "all" au onload, avec repli <noscript>. Économise ~2,3 s de blocage
 * du rendu sur mobile (Slow 4G). L'URL contient déjà &display=swap (pas de FOIT).
 */
function robert_stepa_async_font_css( $tag, $handle ) {
	if ( 'robert-stepa-fonts' !== $handle ) {
		return $tag;
	}
	$async = str_replace( " media='all'", " media='print' onload=\"this.media='all'\"", $tag );
	return $async . '<noscript>' . $tag . '</noscript>';
}
add_filter( 'style_loader_tag', 'robert_stepa_async_font_css', 10, 2 );

/**
 * Diffère les scripts du thème (non critiques) pour alléger le fil principal.
 */
function robert_stepa_defer_scripts( $tag, $handle ) {
	if ( in_array( $handle, array( 'robert-stepa-app', 'robert-stepa-image-slot' ), true ) ) {
		return str_replace( ' src=', ' defer src=', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'robert_stepa_defer_scripts', 10, 2 );

/**
 * Retire les feuilles de style WordPress par défaut inutilisées : la façade
 * est 100 % codée en dur dans les gabarits (aucun bloc Gutenberg).
 */
function robert_stepa_dequeue_defaults() {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'robert_stepa_dequeue_defaults', 100 );

// Émojis : retire le script de détection et les styles inline (jamais utilisés).
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
add_filter( 'emoji_svg_url', '__return_false' );

/**
 * En-têtes de sécurité émis par le thème (façade uniquement).
 * CSP et HSTS restent au niveau serveur (voir README) pour éviter tout blocage.
 */
function robert_stepa_security_headers() {
	if ( is_admin() ) {
		return;
	}
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Cross-Origin-Opener-Policy: same-origin' );
}
add_action( 'send_headers', 'robert_stepa_security_headers' );

/**
 * Pages de services rattachées au thème.
 *
 * Slug exact => titre. Chaque slug correspond à un template page-{slug}.php.
 */
function robert_stepa_service_pages() {
	return array(
		'salons-professionnels'          => 'Salons professionnels',
		'visites-usines'                 => "Visites d'usines et audits",
		'recherche-partenaires'          => 'Recherche de partenaires',
		'transport-logistique'           => 'Transport et logistique',
		'transactions-franco-polonaises' => 'Transactions franco-polonaises',
		'mentions-legales'               => 'Mentions légales',
		'politique-confidentialite'      => 'Politique de confidentialité',
	);
}

/**
 * Crée (une seule fois) les pages WordPress des services.
 *
 * Un template page-{slug}.php ne s'affiche QUE si une page publiée porte
 * exactement ce slug. Sans ces pages, l'URL retombe sur index.php et affiche
 * « Aucun contenu à afficher ». On crée donc les pages avec le bon slug et on
 * leur assigne explicitement leur template. Le contenu reste vide : tout le
 * markup vit dans le template, pour rester fidèle au design.
 */
function robert_stepa_create_service_pages() {
	foreach ( robert_stepa_service_pages() as $slug => $title ) {
		$existing = get_page_by_path( $slug );

		if ( $existing ) {
			// Page déjà présente : on (re)force le bon template et l'état publié.
			update_post_meta( $existing->ID, '_wp_page_template', 'page-' . $slug . '.php' );
			if ( 'publish' !== $existing->post_status ) {
				wp_update_post(
					array(
						'ID'          => $existing->ID,
						'post_status' => 'publish',
					)
				);
			}
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'     => $title,
				'post_name'      => $slug,
				'post_status'    => 'publish',
				'post_type'      => 'page',
				'post_content'   => '',
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			)
		);

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-' . $slug . '.php' );
		}
	}
}
add_action( 'after_switch_theme', 'robert_stepa_create_service_pages' );

/**
 * Filet de sécurité : crée les pages même sans réactivation du thème.
 *
 * Lors d'une simple mise à jour de fichiers (ré-upload du ZIP), le hook
 * after_switch_theme ne se déclenche pas. Cette vérification, gardée par une
 * option, s'exécute une fois au prochain chargement de l'admin.
 */
function robert_stepa_maybe_create_service_pages() {
	// Clé versionnée : un bump force la (re)création après l'ajout de nouvelles pages
	// (ici, les pages légales) lors d'un simple ré-upload du ZIP, sans réactiver le thème.
	if ( get_option( 'robert_stepa_service_pages_created_v2' ) ) {
		return;
	}
	robert_stepa_create_service_pages();
	update_option( 'robert_stepa_service_pages_created_v2', 1 );
}
add_action( 'admin_init', 'robert_stepa_maybe_create_service_pages' );

/**
 * URL de la page equivalente sur le site polonais (robertstepa.pl).
 *
 * Le selecteur de langue doit traduire « sur place » : on reste sur la page
 * courante et on bascule seulement de locale, au lieu de renvoyer vers l'accueil.
 * Les slugs different entre FR et PL : on mappe donc chaque slug FR vers son
 * equivalent PL. Repli gracieux : l'accueil et toute page sans equivalent connu
 * pointent vers l'accueil PL (jamais d'erreur, jamais de page cassee).
 *
 * @return string URL absolue sur robertstepa.pl.
 */
function robert_stepa_pl_alternate_url() {
	$pl_home = 'https://robertstepa.pl/';

	// Accueil FR -> accueil PL.
	if ( is_front_page() || is_home() ) {
		return $pl_home;
	}

	// Correspondance slug FR => slug PL (meme page, locale differente).
	$fr_to_pl = array(
		'salons-professionnels'          => 'targi-branzowe',
		'visites-usines'                 => 'wizyty-w-fabrykach',
		'recherche-partenaires'          => 'poszukiwanie-partnerow',
		'transport-logistique'           => 'transport-i-logistyka',
		'transactions-franco-polonaises' => 'transakcje-polsko-francuskie',
		'mentions-legales'               => 'nota-prawna',
		'politique-confidentialite'      => 'polityka-prywatnosci',
	);

	$queried = get_queried_object();
	if ( $queried instanceof WP_Post && isset( $fr_to_pl[ $queried->post_name ] ) ) {
		return $pl_home . $fr_to_pl[ $queried->post_name ] . '/';
	}

	// Repli gracieux : accueil PL.
	return $pl_home;
}
