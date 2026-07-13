<?php
/**
 * En-tête du thème : <head>, liseré drapeaux FR/PL et navigation partagée.
 *
 * @package robert-stepa
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="flag-ribbon"></div>

<!-- ===================== 1. HEADER ===================== -->
<header class="site-header" data-screen-label="01 Header">
  <div class="container header-inner">
    <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <span class="flag-pair" aria-hidden="true">
        <svg class="flag" viewBox="0 0 21 14"><rect width="7" height="14" fill="#122E52"></rect><rect x="7" width="7" height="14" fill="#FFFFFF"></rect><rect x="14" width="7" height="14" fill="#DC143C"></rect></svg>
        <svg class="flag" viewBox="0 0 21 14"><rect width="21" height="7" fill="#FFFFFF"></rect><rect y="7" width="21" height="7" fill="#DC143C"></rect></svg>
      </span>
      <span class="brand-text">
        <span class="brand-name">Robert Stepa</span>
        <span class="brand-tag">accompagnement d'affaires franco-polonais</span>
      </span>
    </a>

    <nav class="main-nav" aria-label="Navigation principale">
      <div class="nav-drop">
        <button type="button" aria-expanded="false" aria-haspopup="true">
          Services
          <svg class="chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg>
        </button>
        <div class="drop-menu">
          <a href="<?php echo esc_url( home_url( '/salons-professionnels/' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h20"></path><path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"></path><path d="m7 21 5-5 5 5"></path></svg>Salons professionnels</a>
          <a href="<?php echo esc_url( home_url( '/visites-usines/' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path><path d="M17 18h1"></path><path d="M12 18h1"></path><path d="M7 18h1"></path></svg>Visites d'usines et audits</a>
          <a href="<?php echo esc_url( home_url( '/recherche-partenaires/' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>Recherche de partenaires</a>
          <a href="<?php echo esc_url( home_url( '/transport-logistique/' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"></path><path d="M15 18H9"></path><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"></path><circle cx="17" cy="18" r="2"></circle><circle cx="7" cy="18" r="2"></circle></svg>Transport et logistique</a>
          <a href="<?php echo esc_url( home_url( '/transactions-franco-polonaises/' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 17a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2Z"></path><path d="m14 8 5.5-5.5a2.12 2.12 0 0 1 3 3L17 11"></path><path d="m15 5 4 4"></path></svg>Transactions franco-polonaises</a>
          <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>Mission sur mesure</a>
        </div>
      </div>
      <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact</a>
    </nav>

    <div style="display: flex; align-items: center; gap: 10px;">
      <div class="lang-switch" role="group" aria-label="Choix de la langue">
        <button type="button" class="active" aria-current="true">FR</button>
        <a href="<?php echo esc_url( robert_stepa_pl_alternate_url() ); ?>" hreflang="pl" aria-label="Version polonaise — robertstepa.pl">PL</a>
      </div>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-label="Ouvrir le menu">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16"></path><path d="M4 12h16"></path><path d="M4 18h16"></path></svg>
      </button>
    </div>
  </div>

  <nav class="mobile-nav" aria-label="Navigation mobile">
    <div class="mobile-group-label">Services</div>
    <div class="mobile-sub">
      <a href="<?php echo esc_url( home_url( '/salons-professionnels/' ) ); ?>">Salons professionnels</a>
      <a href="<?php echo esc_url( home_url( '/visites-usines/' ) ); ?>">Visites d'usines et audits</a>
      <a href="<?php echo esc_url( home_url( '/recherche-partenaires/' ) ); ?>">Recherche de partenaires</a>
      <a href="<?php echo esc_url( home_url( '/transport-logistique/' ) ); ?>">Transport et logistique</a>
      <a href="<?php echo esc_url( home_url( '/transactions-franco-polonaises/' ) ); ?>">Transactions franco-polonaises</a>
      <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Mission sur mesure</a>
    </div>
    <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact</a>
  </nav>
</header>

<main>
