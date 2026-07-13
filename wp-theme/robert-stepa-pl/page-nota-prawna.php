<?php
/**
 * Template Name: Mentions légales
 * Modèle de page légale (auto-appliqué via le slug "nota-prawna").
 *
 * @package robert-stepa
 */
get_header();
?>
<section class="page-hero" data-screen-label="Nota prawna — hero">
    <div class="container">
      <span class="crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a> <span aria-hidden="true">/</span> Nota prawna</span>
      <h1>Nota prawna</h1>
      <p class="lead">Informacje prawne dotyczące wydawcy i podmiotu hostującego serwis robertstepa.pl, a także zasady korzystania z jego treści.</p>
    </div>
  </section>

  <section class="page-body" data-screen-label="Nota prawna — treść">
    <div class="container">
      <div class="prose">
        <h2>Wydawca serwisu</h2>
        <p>Serwis robertstepa.pl jest wydawany przez Roberta Stepę, przedsiębiorcę prowadzącego jednoosobową działalność w ramach francuskiego statusu micro-entreprise, działającego jako polsko-francuski tłumacz ustny i doradca biznesowy.</p>
        <ul>
          <li>SIRET: <strong>[SIRET DO UZUPEŁNIENIA]</strong></li>
          <li>Adres: <strong>[ADRES DO UZUPEŁNIENIA]</strong></li>
          <li>Telefon: <a href="tel:+48732430062">+48 732 430 062</a></li>
          <li>E-mail: <a href="mailto:info@robertstepa.pl">info@robertstepa.pl</a></li>
        </ul>
        <p>VAT nie ma zastosowania, artykuł 293 B francuskiego Kodeksu Podatkowego (Code général des impôts).</p>

        <h2>Redaktor odpowiedzialny za publikację</h2>
        <p>Robert Stepa, jako wydawca serwisu.</p>

        <h2>Hosting</h2>
        <p>Serwis jest hostowany przez <strong>[NAZWA PODMIOTU HOSTUJĄCEGO DO UZUPEŁNIENIA]</strong>, z siedzibą pod adresem <strong>[ADRES PODMIOTU HOSTUJĄCEGO DO UZUPEŁNIENIA]</strong>. Z podmiotem hostującym można skontaktować się pod adresem <strong>[KONTAKT DO PODMIOTU HOSTUJĄCEGO DO UZUPEŁNIENIA]</strong>.</p>

        <h2>Własność intelektualna</h2>
        <p>Wszystkie treści serwisu (teksty, logo, układ strony, ilustracje i fotografie) pozostają własnością Roberta Stepy, o ile nie zaznaczono inaczej. Jakiekolwiek powielanie lub ponowne wykorzystanie, w całości lub w części, bez uprzedniej pisemnej zgody, nie jest dozwolone.</p>
        <p>Ewentualnie wymienione znaki towarowe i logo partnerów należą do ich właścicieli.</p>

        <h2>Odpowiedzialność</h2>
        <p>Informacje publikowane w tym serwisie mają charakter orientacyjny i są starannie aktualizowane. Robert Stepa nie może jednak zagwarantować dokładności ani kompletności każdej treści i nie ponosi odpowiedzialności w przypadku błędu lub przerwy w działaniu serwisu.</p>
        <p>Serwis może odsyłać do witryn osób trzecich (media społecznościowe, partnerzy). Witryny te mają własne warunki korzystania, nad którymi Robert Stepa nie sprawuje żadnej kontroli.</p>

        <h2>Dane osobowe</h2>
        <p>Przetwarzanie danych zbieranych za pośrednictwem formularza kontaktowego jest szczegółowo opisane w <a href="<?php echo esc_url( home_url( '/polityka-prywatnosci/' ) ); ?>">polityce prywatności</a>. Znajdą tam Państwo rodzaj danych, cel ich przetwarzania oraz sposób korzystania z przysługujących Państwu praw.</p>

        <h2>Prawo właściwe</h2>
        <p>Niniejszy serwis i jego nota prawna podlegają prawu francuskiemu. W razie sporu, w przypadku braku polubownego rozwiązania, właściwe są sądy francuskie.</p>
      </div>
    </div>
  </section>
<?php
get_footer();
