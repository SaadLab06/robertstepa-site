<?php
/**
 * Template Name: Service — Transactions franco-polonaises
 * Modèle de page services (auto-appliqué via le slug "transakcje-polsko-francuskie").
 *
 * @package robert-stepa
 */
get_header();
?>
<section class="svc-hero" data-screen-label="Transakcje — hero">
    <div class="container svc-hero-grid">
      <div>
        <span class="crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a> <span aria-hidden="true">/</span> Transakcje polsko-francuskie</span>
        <h1>Bezpieczne zakupy i sprzedaż między Polską a Francją</h1>
        <p class="lead">Maszyny przemysłowe, pojazdy, sprzęt rolniczy, dobra o wysokiej wartości, zabezpieczam każdy etap Państwa transakcji między Francją a Polską.</p>
        <div class="svc-hero-cta">
          <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Porozmawiajmy o Państwa projekcie</a>
          <a class="btn btn-outline" href="#deroulement">Jak to przebiega</a>
        </div>
      </div>
      <figure class="svc-hero-photo">
        <img class="svc-hero-img" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/transaction.webp" alt="Bezpieczna transakcja polsko-francuska: maszyny, pojazdy i sprzęt" fetchpriority="high" decoding="async" width="1000" height="800">
      </figure>
    </div>
  </section>

  <section class="section" data-screen-label="Transakcje — szansa">
    <div class="container">
      <div class="about-grid why-grid">
        <div>
          <div class="section-head" style="margin-bottom: 16px;">
            <h2>Szansa, którą warto zabezpieczyć</h2>
          </div>
          <p style="color: #3C4458; margin-bottom: 14px;">Transakcja międzynarodowa to nie tylko znalezienie sprzedającego lub kupującego. Prawdziwa trudność polega na zweryfikowaniu przekazanych informacji, zrozumieniu lokalnych praktyk, ocenie wiarygodności rozmówcy i zabezpieczeniu każdego etapu operacji.</p>
          <p style="color: #3C4458;">Nieprecyzyjny opis, źle zinterpretowany dokument czy nieporozumienie co do warunków sprzedaży mogą mieć poważne konsekwencje. Koszt błędu często znacznie przewyższa koszt profesjonalnego wsparcia.</p>
        </div>
        <blockquote class="quote">Zrozumieć specyfikę rynku i lokalne praktyki handlowe, aby zapewnić wiarygodność całej operacji.</blockquote>
      </div>
    </div>
  </section>

  <section class="section tinted" data-screen-label="Transakcje — weryfikacja">
    <div class="container">
      <div class="svc-split">
      <div>
        <div class="section-head" style="margin-bottom: 16px;">
          <h2>Bezpieczny zakup maszyn i pojazdów</h2>
          <p class="section-sub">Zakup ciągnika, maszyny budowlanej, samochodu ciężarowego czy sprzętu przemysłowego to znacząca inwestycja. Przed podjęciem jakiegokolwiek zobowiązania sprawdzam:</p>
        </div>
        <ul class="check-list">
          <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>Spójność przekazanych informacji</li>
          <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>Tożsamość sprzedającego</li>
          <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>Rzeczywisty stan sprzętu</li>
          <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>Dokumenty związane z transakcją</li>
        </ul>
      </div>
      <figure class="svc-split-photo" style="margin: 0;">
        <div class="ph-box">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"></path></svg>
          <span class="ph-label">Zdjęcie: Robert podczas inspekcji przed zakupem</span>
        </div>
        <p class="photo-hint">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"></path></svg>
          Przeciągnij tutaj zdjęcie w sytuacji roboczej: weryfikacja maszyny lub pojazdu (format pionowy).
        </p>
      </figure>
      </div>
    </div>
  </section>

  <section class="section" id="deroulement" data-screen-label="Transakcje — przebieg">
    <div class="container">
      <div class="section-head">
        <h2>Wsparcie na każdym etapie</h2>
        <p class="section-sub">Od wstępnej weryfikacji aż po finalizację zabezpieczam całą operację.</p>
      </div>
      <div class="phase-grid">
        <article class="phase-card is-1">
          <div class="phase-head">
            <span class="process-num">1</span>
            <div>
              <span class="phase-tag">Przed transakcją</span>
              <h3>Weryfikacja</h3>
            </div>
          </div>
          <ul>
            <li>Kontrola informacji i dokumentów</li>
            <li>Weryfikacja tożsamości sprzedającego</li>
            <li>Ocena wiarygodności rozmówcy</li>
          </ul>
        </article>
        <article class="phase-card is-2">
          <div class="phase-head">
            <span class="process-num">2</span>
            <div>
              <span class="phase-tag">Podczas negocjacji</span>
              <h3>Negocjacje</h3>
            </div>
          </div>
          <ul>
            <li>Tłumaczenie ustne rozmów</li>
            <li>Wizyta i inspekcja na miejscu</li>
            <li>Doprecyzowanie warunków sprzedaży</li>
          </ul>
        </article>
        <article class="phase-card is-3">
          <div class="phase-head">
            <span class="process-num">3</span>
            <div>
              <span class="phase-tag">Aż do finalizacji</span>
              <h3>Finalizacja</h3>
            </div>
          </div>
          <ul>
            <li>Tłumaczenie dokumentów transakcyjnych</li>
            <li>Nadzór aż do zawarcia transakcji</li>
            <li>Zabezpieczenie odbioru dobra</li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  <section class="section section-navy" data-screen-label="Transakcje — ROI">
    <div class="container">
      <div class="section-head">
        <h2>Prawdziwy zwrot z inwestycji</h2>
        <p class="section-sub">Jedna nietrafiona transakcja może kosztować kilka tysięcy euro. Profesjonalne wsparcie mierzy się poprzez:</p>
      </div>
      <ul class="roi-list">
        <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>Błędy, których uniknięto przy dobrach o wysokiej wartości</li>
        <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>Zaoszczędzone niepotrzebne wyjazdy</li>
        <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>Ułatwione negocjacje</li>
        <li><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>Ograniczone ryzyko na każdym etapie</li>
      </ul>
      <p class="roi-note">Transakcje o wysokiej wartości, pojazdy kolekcjonerskie, łodzie, sprzęt z najwyższej półki, <strong>wymagają szczególnej czujności</strong>, w której Państwa wspieram.</p>
    </div>
  </section>

  <section class="section" data-screen-label="Transakcje — w terenie">
    <div class="container">
      <div class="section-head">
        <h2>Obecny na miejscu, w całej Polsce i Europie</h2>
        <p class="section-sub">Działam przed transakcją, przy poszukiwaniu sprzedających lub kupujących, podczas negocjacji, podczas wizyt na miejscu, w ramach obsługi administracyjnej i handlowej oraz podczas transportu, w Warszawie, Poznaniu, Wrocławiu, Krakowie, Gdańsku, w całym kraju i w pozostałej części Europy.</p>
      </div>
      <div class="photo-gallery" aria-label="Galeria zdjęć wkrótce">
        <figure>
          <div class="ph-box">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"></path></svg>
            <span class="ph-label">Zdjęcie: inspekcja pojazdu</span>
          </div>
          <p class="photo-hint"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"></path></svg>Zdjęcie 1, inspekcja pojazdu lub maszyny.</p>
        </figure>
        <figure>
          <div class="ph-box">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"></path></svg>
            <span class="ph-label">Zdjęcie: weryfikacja sprzętu</span>
          </div>
          <p class="photo-hint"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"></path></svg>Zdjęcie 2, kontrola sprzętu przemysłowego.</p>
        </figure>
        <figure>
          <div class="ph-box">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"></path></svg>
            <span class="ph-label">Zdjęcie: przekazanie dobra</span>
          </div>
          <p class="photo-hint"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"></path></svg>Zdjęcie 3, przekazanie lub dostawa dobra.</p>
        </figure>
      </div>
      <div class="cta-banner">
        <div>
          <h2>Planują Państwo zakup lub sprzedaż?</h2>
          <p>Odpowiedź w ciągu 24&nbsp;godzin. Każde zlecenie dostosowuję do Państwa potrzeb, jednorazowych lub długoterminowych.</p>
        </div>
        <a class="btn" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Porozmawiajmy o Państwa projekcie</a>
      </div>
    </div>
  </section>
<?php
get_footer();
