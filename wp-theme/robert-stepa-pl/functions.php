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

define( 'ROBERT_STEPA_VERSION', '1.7.5' );

// SEO : titres, métas, Open Graph, favicons, JSON-LD, identité du site.
require get_template_directory() . '/inc/seo.php';

/**
 * Supports de thème.
 */
function robert_stepa_setup() {
	// La balise <title> est émise directement dans header.php via
	// wp_get_document_title() (source unique, garantie même si un plugin de
	// cache/optimisation neutralise le support « title-tag » de WordPress).
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	// Menu principal (optionnel : la nav est codée en dur dans header.php pour la fidélité au design).
	register_nav_menus(
		array(
			'primary' => __( 'Nawigacja główna', 'robert-stepa' ),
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
		'targi-branzowe'          => 'Targi branżowe',
		'wizyty-w-fabrykach'                 => 'Wizyty w fabrykach i audyty',
		'poszukiwanie-partnerow'          => 'Poszukiwanie partnerów',
		'transport-i-logistyka'           => 'Transport i logistyka',
		'transakcje-polsko-francuskie' => 'Transakcje polsko-francuskie',
		'nota-prawna'               => 'Nota prawna',
		'polityka-prywatnosci'      => 'Polityka prywatności',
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
 * URL de la page equivalente sur le site francais (robertstepa.fr).
 *
 * Le selecteur de langue doit traduire « sur place » : on reste sur la page
 * courante et on bascule seulement de locale, au lieu de renvoyer vers l'accueil.
 * Les slugs different entre PL et FR : on mappe donc chaque slug PL vers son
 * equivalent FR. Repli gracieux : l'accueil et toute page sans equivalent connu
 * pointent vers l'accueil FR (jamais d'erreur, jamais de page cassee).
 *
 * @return string URL absolue sur robertstepa.fr.
 */
function robert_stepa_fr_alternate_url() {
	$fr_home = 'https://robertstepa.fr/';

	// Accueil PL -> accueil FR.
	if ( is_front_page() || is_home() ) {
		return $fr_home;
	}

	// Correspondance slug PL => slug FR (meme page, locale differente).
	$pl_to_fr = array(
		'targi-branzowe'               => 'salons-professionnels',
		'wizyty-w-fabrykach'           => 'visites-usines',
		'poszukiwanie-partnerow'       => 'recherche-partenaires',
		'transport-i-logistyka'        => 'transport-logistique',
		'transakcje-polsko-francuskie' => 'transactions-franco-polonaises',
		'nota-prawna'                  => 'mentions-legales',
		'polityka-prywatnosci'         => 'politique-confidentialite',
	);

	$queried = get_queried_object();
	if ( $queried instanceof WP_Post && isset( $pl_to_fr[ $queried->post_name ] ) ) {
		return $fr_home . $pl_to_fr[ $queried->post_name ] . '/';
	}

	// Repli gracieux : accueil FR.
	return $fr_home;
}
