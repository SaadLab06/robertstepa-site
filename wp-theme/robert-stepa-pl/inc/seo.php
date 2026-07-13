<?php
/**
 * SEO du thème Robert Stepa : titres, méta descriptions, Open Graph,
 * favicons, données structurées et correction de l'identité du site.
 *
 * Tout est piloté par le thème pour rester indépendant des plugins.
 *
 * @package robert-stepa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Le thème est l'UNIQUE source SEO (titres, métas, Open Graph, JSON-LD).
 * On neutralise la sortie front-end des plugins SEO (Yoast, etc.) pour
 * supprimer les balises en double et le graphe Yoast resté en « Mon site ».
 * Le sitemap XML de Yoast (référencé dans robots.txt) reste actif.
 */
add_filter( 'wpseo_frontend_presenters', '__return_empty_array' ); // métas, OG, canonique, Twitter, titre.
add_filter( 'wpseo_json_ld_output', '__return_false' );            // graphe JSON-LD de Yoast.
add_filter( 'wpseo_debug_markers', '__return_false' );             // commentaires <!-- Yoast -->.

/**
 * Force l'identité du site à « Robert Stepa » à l'exécution, quelle que soit
 * la valeur enregistrée dans Réglages > Général. Idempotent : corrige
 * « Mon site » / « Mon site WordPress » partout où WordPress les lit.
 */
function robert_stepa_filter_blogname( $value ) {
	$defaults = array( 'Mon site', 'My site', '' );
	return in_array( trim( (string) $value ), $defaults, true ) ? 'Robert Stepa' : $value;
}
add_filter( 'option_blogname', 'robert_stepa_filter_blogname' );

function robert_stepa_filter_blogdescription( $value ) {
	$defaults = array( 'Mon site WordPress', 'Just another WordPress site', '' );
	return in_array( trim( (string) $value ), $defaults, true )
		? 'Tłumacz i doradca biznesowy polsko-francuski'
		: $value;
}
add_filter( 'option_blogdescription', 'robert_stepa_filter_blogdescription' );

/**
 * Données SEO par page. Clé = 'front' ou slug de page de service.
 * Titres ≈ 50-60 caractères, descriptions ≈ 150-160 caractères, en français.
 */
function robert_stepa_seo_pages() {
	return array(
		'front'                          => array(
			'title'       => 'Tłumacz i doradca biznesowy polsko-francuski',
			'description' => 'Robert Stepa, tłumacz polsko-francuski, wspiera francuskie firmy w projektach w Polsce: pozyskiwanie dostawców, targi, transport, transakcje i wejście na rynek.',
		),
		'targi-branzowe'          => array(
			'title'       => 'Tłumacz biznesowy polsko-francuski na targi branżowe',
			'description' => 'Usługi tłumacza biznesowego i tłumacza polsko-francuskiego na Państwa wydarzenia i targi branżowe w Polsce i we Francji.',
		),
		'wizyty-w-fabrykach'                 => array(
			'title'       => 'Tłumacz i doradca na audyty fabryk w Polsce',
			'description' => 'Odwiedzą Państwo swoje zakłady produkcyjne i dostawców w Polsce z doradcą biznesowym polsko-francuskim u boku.',
		),
		'poszukiwanie-partnerow'          => array(
			'title'       => 'Tłumacz do pozyskiwania dostawców i partnerów w Polsce',
			'description' => 'Znajdą Państwo właściwych dostawców i podwykonawców w Polsce. Polsko-francuskie wsparcie biznesowe, które zabezpiecza Państwa pozyskiwanie dostawców.',
		),
		'transport-i-logistyka'           => array(
			'title'       => 'Tłumacz transport i logistyka polsko-francuski',
			'description' => 'Tłumacz polsko-francuski dostępny szybko do Państwa operacji transportowych i logistycznych w Polsce.',
		),
		'transakcje-polsko-francuskie' => array(
			'title'       => 'Tłumacz i doradca do transakcji polsko-francuskich',
			'description' => 'Zakup pojazdu, maszyn rolniczych lub sprzętu przemysłowego w Polsce: zabezpieczą Państwo swoje transakcje polsko-francuskie.',
		),
		'contact'                        => array(
			'title'       => 'Kontakt | Robert Stepa – tłumacz i doradca polsko-francuski',
			'description' => 'Skontaktuj się z Robertem Stepą, aby uzyskać indywidualne wsparcie między Francją a Polską: pozyskiwanie dostawców, transport, targi, audyt fabryki lub transakcja.',
		),
	);
}

/**
 * Retourne les données SEO de la requête courante, ou null hors pages connues.
 */
function robert_stepa_current_seo() {
	$pages = robert_stepa_seo_pages();

	if ( is_front_page() ) {
		return $pages['front'];
	}

	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( $pages[ $slug ] ) ) {
			return $pages[ $slug ];
		}
	}

	return null;
}

/**
 * Balise <title> sur mesure (court-circuite « Titre – Mon site »).
 */
function robert_stepa_document_title( $title ) {
	$seo = robert_stepa_current_seo();
	return $seo ? $seo['title'] : $title;
}
add_filter( 'pre_get_document_title', 'robert_stepa_document_title', 99 );

/**
 * Méta description, canonique, Open Graph, Twitter Card et favicons.
 * Priorité 1 : émis en tout début de <head>.
 */
function robert_stepa_head_meta() {
	$seo = robert_stepa_current_seo();
	$uri = get_template_directory_uri();

	// --- Favicons (le réglage « icône du site » de WordPress reste prioritaire). ---
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( $uri . '/assets/images/favicon.ico' ) . '" sizes="32x32">' . "\n";
		echo '<link rel="icon" href="' . esc_url( $uri . '/assets/images/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( $uri . '/assets/images/apple-touch-icon.png' ) . '">' . "\n";
	}

	if ( ! $seo ) {
		return;
	}

	$url = is_front_page() ? home_url( '/' ) : get_permalink();

	echo '<meta name="description" content="' . esc_attr( $seo['description'] ) . '">' . "\n";

	// Canonique : WordPress ne l'émet pas quand l'accueil affiche les derniers articles.
	if ( is_front_page() && ! is_singular() ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}

	// --- Open Graph ---
	$og_image = $uri . '/assets/images/og-image.jpg';
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:locale" content="pl_PL">' . "\n";
	echo '<meta property="og:site_name" content="Robert Stepa">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $seo['title'] ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $seo['description'] ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $og_image ) . '">' . "\n";
	echo '<meta property="og:image:width" content="1200">' . "\n";
	echo '<meta property="og:image:height" content="630">' . "\n";
	echo '<meta property="og:image:alt" content="Robert Stepa — tłumacz i doradca biznesowy polsko-francuski">' . "\n";

	// --- Twitter Card ---
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $seo['title'] ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $seo['description'] ) . '">' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $og_image ) . '">' . "\n";
}
add_action( 'wp_head', 'robert_stepa_head_meta', 1 );

/**
 * Sert /favicon.ico (requête directe des navigateurs et des crawlers).
 */
function robert_stepa_favicon_ico() {
	if ( ! has_site_icon() ) {
		wp_redirect( get_template_directory_uri() . '/assets/images/favicon.ico', 301 );
		exit;
	}
}
add_action( 'do_faviconico', 'robert_stepa_favicon_ico', 1 );

/**
 * Données structurées JSON-LD : ProfessionalService + WebSite sur l'accueil,
 * Service + BreadcrumbList sur les pages de services.
 */
function robert_stepa_json_ld() {
	$seo = robert_stepa_current_seo();
	if ( ! $seo ) {
		return;
	}

	$home     = home_url( '/' );
	$logo     = get_template_directory_uri() . '/assets/images/icon-512.png';
	$business = array(
		'@type'             => 'ProfessionalService',
		'@id'               => $home . '#business',
		'name'              => 'Robert Stepa',
		'url'               => $home,
		'image'             => $logo,
		'description'       => robert_stepa_seo_pages()['front']['description'],
		'email'             => 'info@robertstepa.pl',
		'areaServed'        => array(
			array( '@type' => 'Country', 'name' => 'Francja' ),
			array( '@type' => 'Country', 'name' => 'Polska' ),
		),
		'availableLanguage' => array( 'fr', 'pl' ),
		'sameAs'            => array(
			'https://www.linkedin.com/in/robert-stepa',
			'https://www.youtube.com/@robertstepa',
			'https://www.instagram.com/robertstepa',
			'https://www.facebook.com/robertstepa',
		),
	);

	if ( is_front_page() ) {
		$graph = array(
			$business,
			array(
				'@type'      => 'WebSite',
				'@id'        => $home . '#website',
				'url'        => $home,
				'name'       => 'Robert Stepa',
				'inLanguage' => 'pl-PL',
				'publisher'  => array( '@id' => $home . '#business' ),
			),
		);
	} else {
		$graph = array(
			array(
				'@type'       => 'Service',
				'name'        => get_the_title(),
				'description' => $seo['description'],
				'url'         => get_permalink(),
				'inLanguage'  => 'pl-PL',
				'provider'    => $business,
			),
			array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => 'Strona główna',
						'item'     => $home,
					),
					array(
						'@type'    => 'ListItem',
						'position' => 2,
						'name'     => get_the_title(),
						'item'     => get_permalink(),
					),
				),
			),
		);
	}

	echo '<script type="application/ld+json">' .
		wp_json_encode(
			array(
				'@context' => 'https://schema.org',
				'@graph'   => $graph,
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		) .
		'</script>' . "\n";
}
add_action( 'wp_head', 'robert_stepa_json_ld', 2 );

/**
 * Site mono-auteur de type brochure : les archives WordPress par défaut
 * n'ont aucune valeur SEO et génèrent du contenu fin/dupliqué indexable
 * (/author/admin/, archives de date, pièces jointes). On les redirige
 * définitivement (301) vers l'accueil.
 */
function robert_stepa_redirect_useless_archives() {
	if ( is_admin() ) {
		return;
	}
	if ( is_author() || is_date() || is_attachment() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'robert_stepa_redirect_useless_archives' );

/**
 * Noindex pour les pages d'index sans intérêt SEO restantes (recherche,
 * catégories, étiquettes). Concentre le budget de crawl sur les pages utiles.
 * S'appuie sur wp_robots() (émet la balise <meta name="robots">).
 */
function robert_stepa_noindex_archives( $robots ) {
	if ( is_search() || is_category() || is_tag() ) {
		$robots['noindex'] = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'robert_stepa_noindex_archives' );
