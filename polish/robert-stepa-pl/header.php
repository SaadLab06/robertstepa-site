<?php
/**
 * En-tête du thème : <head>, liseré drapeaux FR/PL et navigation partagée.
 *
 * @package robert-stepa
 */
?><!DOCTYPE html>
<html lang="pl-PL">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo esc_html( wp_get_document_title() ); ?></title>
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
        <span class="brand-tag">polsko-francuskie wsparcie biznesowe</span>
      </span>
    </a>

    <nav class="main-nav" aria-label="Nawigacja główna">
      <div class="nav-drop">
        <button type="button" aria-expanded="false" aria-haspopup="true">
          Usługi
          <svg class="chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"></path></svg>
        </button>
        <div class="drop-menu">
          <a href="<?php echo esc_url( home_url( '/targi-branzowe/' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h20"></path><path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"></path><path d="m7 21 5-5 5 5"></path></svg>Targi branżowe</a>
          <a href="<?php echo esc_url( home_url( '/wizyty-w-fabrykach/' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path><path d="M17 18h1"></path><path d="M12 18h1"></path><path d="M7 18h1"></path></svg>Wizyty w fabrykach i audyty</a>
          <a href="<?php echo esc_url( home_url( '/poszukiwanie-partnerow/' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>Poszukiwanie partnerów</a>
          <a href="<?php echo esc_url( home_url( '/transport-i-logistyka/' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"></path><path d="M15 18H9"></path><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"></path><circle cx="17" cy="18" r="2"></circle><circle cx="7" cy="18" r="2"></circle></svg>Transport i logistyka</a>
          <a href="<?php echo esc_url( home_url( '/transakcje-polsko-francuskie/' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 17a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2Z"></path><path d="m14 8 5.5-5.5a2.12 2.12 0 0 1 3 3L17 11"></path><path d="m15 5 4 4"></path></svg>Transakcje polsko-francuskie</a>
          <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>Indywidualne zlecenie</a>
        </div>
      </div>
      <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Kontakt</a>
    </nav>

    <div style="display: flex; align-items: center; gap: 10px;">
      <div class="lang-switch" role="group" aria-label="Wybór języka">
        <a href="<?php echo esc_url( robert_stepa_fr_alternate_url() ); ?>" hreflang="fr" aria-label="Wersja francuska — robertstepa.fr">FR</a>
        <button type="button" class="active" aria-current="true">PL</button>
      </div>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-label="Otwórz menu">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16"></path><path d="M4 12h16"></path><path d="M4 18h16"></path></svg>
      </button>
    </div>
  </div>

  <nav class="mobile-nav" aria-label="Nawigacja mobilna">
    <div class="mobile-group-label">Usługi</div>
    <div class="mobile-sub">
      <a href="<?php echo esc_url( home_url( '/targi-branzowe/' ) ); ?>">Targi branżowe</a>
      <a href="<?php echo esc_url( home_url( '/wizyty-w-fabrykach/' ) ); ?>">Wizyty w fabrykach i audyty</a>
      <a href="<?php echo esc_url( home_url( '/poszukiwanie-partnerow/' ) ); ?>">Poszukiwanie partnerów</a>
      <a href="<?php echo esc_url( home_url( '/transport-i-logistyka/' ) ); ?>">Transport i logistyka</a>
      <a href="<?php echo esc_url( home_url( '/transakcje-polsko-francuskie/' ) ); ?>">Transakcje polsko-francuskie</a>
      <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Indywidualne zlecenie</a>
    </div>
    <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Kontakt</a>
  </nav>
</header>

<main>
