<?php
/**
 * Template Name: Mentions légales
 * Modèle de page légale (auto-appliqué via le slug "mentions-legales").
 *
 * @package robert-stepa
 */
get_header();
?>
<section class="page-hero" data-screen-label="Mentions légales — hero">
    <div class="container">
      <span class="crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a> <span aria-hidden="true">/</span> Mentions légales</span>
      <h1>Mentions légales</h1>
      <p class="lead">Les informations légales concernant l'éditeur et l'hébergeur du site robertstepa.fr, ainsi que les conditions d'utilisation de ses contenus.</p>
    </div>
  </section>

  <section class="page-body" data-screen-label="Mentions légales — contenu">
    <div class="container">
      <div class="prose">
        <h2>Éditeur du site</h2>
        <p>Le site robertstepa.fr est édité par Robert Stepa, entrepreneur individuel exerçant sous le régime de la micro-entreprise, en qualité d'interprète et accompagnateur d'affaires franco-polonais.</p>
        <ul>
          <li>SIRET : <strong>[SIRET À COMPLÉTER]</strong></li>
          <li>Adresse : <strong>[ADRESSE À COMPLÉTER]</strong></li>
          <li>Téléphone : <a href="tel:+33652662216">+33 6 52 66 22 16</a></li>
          <li>E-mail : <a href="mailto:info@robertstepa.fr">info@robertstepa.fr</a></li>
        </ul>
        <p>TVA non applicable, article 293 B du Code général des impôts.</p>

        <h2>Directeur de la publication</h2>
        <p>Robert Stepa, en sa qualité d'éditeur du site.</p>

        <h2>Hébergement</h2>
        <p>Le site est hébergé par <strong>[NOM DE L'HÉBERGEUR À COMPLÉTER]</strong>, dont le siège est situé <strong>[ADRESSE DE L'HÉBERGEUR À COMPLÉTER]</strong>. Vous pouvez contacter l'hébergeur à l'adresse <strong>[CONTACT HÉBERGEUR À COMPLÉTER]</strong>.</p>

        <h2>Propriété intellectuelle</h2>
        <p>L'ensemble des contenus du site (textes, logo, mise en page, illustrations et photographies) reste la propriété de Robert Stepa, sauf mention contraire. Toute reproduction ou réutilisation, totale ou partielle, sans accord écrit préalable, n'est pas autorisée.</p>
        <p>Les marques et logos des partenaires éventuellement cités appartiennent à leurs titulaires respectifs.</p>

        <h2>Responsabilité</h2>
        <p>Les informations publiées sur ce site sont fournies à titre indicatif et tenues à jour avec soin. Robert Stepa ne peut toutefois garantir l'exactitude ou l'exhaustivité de chaque contenu, et décline toute responsabilité en cas d'erreur ou d'interruption du service.</p>
        <p>Le site peut renvoyer vers des sites tiers (réseaux sociaux, partenaires). Ces sites ont leurs propres conditions d'utilisation, sur lesquelles Robert Stepa n'exerce aucun contrôle.</p>

        <h2>Données personnelles</h2>
        <p>Le traitement des données collectées via le formulaire de contact est détaillé dans la <a href="<?php echo esc_url( home_url( '/politique-confidentialite/' ) ); ?>">politique de confidentialité</a>. Vous y trouverez la nature des données, leur finalité et la manière d'exercer vos droits.</p>

        <h2>Droit applicable</h2>
        <p>Le présent site et ses mentions légales sont soumis au droit français. En cas de litige, et à défaut de résolution amiable, les tribunaux français sont compétents.</p>
      </div>
    </div>
  </section>
<?php
get_footer();
