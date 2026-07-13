// Build script: porte les pages statiques de Robert/ vers le thème WordPress robert-stepa/.
// Node ESM. Aucune dépendance externe.
import { readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';

const SRC = 'E:/saad/robert/Robert';
const OUT = 'E:/saad/robert/wp-theme/robert-stepa';

const read = (f) => readFileSync(join(SRC, f), 'utf8');

// --- Réécritures partagées (chemins d'assets + liens internes) ---
const TPL = "<?php echo esc_url( get_template_directory_uri() ); ?>";

function rewriteAssets(html) {
  return html
    .replace(/src="\.\.\/images\//g, `src="${TPL}/assets/images/`)
    .replace(/src="images\//g, `src="${TPL}/assets/images/`)
    .replace(/src="logos\//g, `src="${TPL}/assets/logos/`);
}

// Liens .html -> permaliens WordPress. L'ordre compte (ancre avant page nue).
function rewriteLinks(html) {
  const map = [
    ['Accueil.html#contact', "<?php echo esc_url( home_url( '/#contact' ) ); ?>"],
    ['Accueil.html#a-propos', "<?php echo esc_url( home_url( '/#a-propos' ) ); ?>"],
    ['salons-professionnels.html', "<?php echo esc_url( home_url( '/salons-professionnels/' ) ); ?>"],
    ['visites-usines.html', "<?php echo esc_url( home_url( '/visites-usines/' ) ); ?>"],
    ['recherche-partenaires.html', "<?php echo esc_url( home_url( '/recherche-partenaires/' ) ); ?>"],
    ['transport-logistique.html', "<?php echo esc_url( home_url( '/transport-logistique/' ) ); ?>"],
    ['transactions-franco-polonaises.html', "<?php echo esc_url( home_url( '/transactions-franco-polonaises/' ) ); ?>"],
    ['mentions-legales.html', "<?php echo esc_url( home_url( '/mentions-legales/' ) ); ?>"],
    ['politique-confidentialite.html', "<?php echo esc_url( home_url( '/politique-confidentialite/' ) ); ?>"],
    ['Accueil.html', "<?php echo esc_url( home_url( '/' ) ); ?>"],
  ];
  for (const [from, to] of map) {
    html = html.split(`href="${from}"`).join(`href="${to}"`);
  }
  return html;
}

// Ancres nues (#contact / #a-propos) -> accueil. À utiliser pour le header/footer
// et les pages services (ces sections n'existent que sur l'accueil).
function rewriteBareAnchors(html) {
  return html
    .split('href="#contact"').join(`href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"`)
    .split('href="#a-propos"').join(`href="<?php echo esc_url( home_url( '/#a-propos' ) ); ?>"`);
}

// Sélecteur de langue : le lien PL est codé en dur vers l'accueil PL. On le remplace
// par un appel au helper du thème (robert_stepa_pl_alternate_url, défini dans
// functions.php) qui traduit « sur place » — page courante -> page équivalente sur
// robertstepa.pl — avec repli gracieux sur l'accueil PL. Header uniquement.
function rewriteLangSwitch(html) {
  return html
    .split('href="https://robertstepa.pl/" hreflang="pl"')
    .join('href="<?php echo esc_url( robert_stepa_pl_alternate_url() ); ?>" hreflang="pl"');
}

const accueil = read('Accueil.html');

// --- Extraction du header partagé : du liseré drapeau jusqu'à </header> ---
const headerStart = accueil.indexOf('<div class="flag-ribbon">');
const headerEnd = accueil.indexOf('</header>') + '</header>'.length;
let headerBlock = accueil.slice(headerStart, headerEnd);
headerBlock = rewriteLangSwitch(rewriteBareAnchors(rewriteLinks(rewriteAssets(headerBlock))));

// --- Extraction du footer partagé ---
const footerBlock0 = accueil.slice(accueil.indexOf('<footer'), accueil.indexOf('</footer>') + '</footer>'.length);
let footerBlock = rewriteBareAnchors(rewriteLinks(rewriteAssets(footerBlock0)));

// --- header.php ---
const headerPhp = `<?php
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

${headerBlock}

<main>
`;
writeFileSync(join(OUT, 'header.php'), headerPhp, 'utf8');

// --- footer.php ---
const footerPhp = `<?php
/**
 * Pied de page du thème.
 *
 * @package robert-stepa
 */
?></main>

${footerBlock}

<?php wp_footer(); ?>
</body>
</html>
`;
writeFileSync(join(OUT, 'footer.php'), footerPhp, 'utf8');

// --- Extraction du <main> d'une page ---
function extractMain(html) {
  const m = html.match(/<main>([\s\S]*?)<\/main>/);
  if (!m) throw new Error('Pas de <main> trouvé');
  return m[1];
}

// --- front-page.php (accueil) : on garde les ancres nues pour le défilement fluide ---
let homeMain = extractMain(accueil);
homeMain = rewriteLinks(rewriteAssets(homeMain)); // PAS de rewriteBareAnchors ici.
const frontPhp = `<?php
/**
 * Template Name: Accueil Robert Stepa
 * Page d'accueil (front-page) : hero, audio, à propos, services, réseaux, contact.
 *
 * @package robert-stepa
 */
get_header();
?>
${homeMain.trim()}
<?php
get_footer();
`;
writeFileSync(join(OUT, 'front-page.php'), frontPhp, 'utf8');

// --- Pages services ---
const services = [
  { file: 'salons-professionnels.html', slug: 'salons-professionnels', name: 'Salons professionnels' },
  { file: 'visites-usines.html', slug: 'visites-usines', name: "Visites d'usines et audits" },
  { file: 'recherche-partenaires.html', slug: 'recherche-partenaires', name: 'Recherche de partenaires' },
  { file: 'transport-logistique.html', slug: 'transport-logistique', name: 'Transport et logistique' },
  { file: 'transactions-franco-polonaises.html', slug: 'transactions-franco-polonaises', name: 'Transactions franco-polonaises' },
];

for (const s of services) {
  const html = read(s.file);
  let main = extractMain(html);
  main = rewriteBareAnchors(rewriteLinks(rewriteAssets(main)));
  const php = `<?php
/**
 * Template Name: Service — ${s.name}
 * Modèle de page services (auto-appliqué via le slug "${s.slug}").
 *
 * @package robert-stepa
 */
get_header();
?>
${main.trim()}
<?php
get_footer();
`;
  writeFileSync(join(OUT, `page-${s.slug}.php`), php, 'utf8');
}

// --- Pages légales (mentions légales, politique de confidentialité) ---
const legalPages = [
  { file: 'mentions-legales.html', slug: 'mentions-legales', name: 'Mentions légales' },
  { file: 'politique-confidentialite.html', slug: 'politique-confidentialite', name: 'Politique de confidentialité' },
];

for (const p of legalPages) {
  const html = read(p.file);
  let main = extractMain(html);
  main = rewriteBareAnchors(rewriteLinks(rewriteAssets(main)));
  const php = `<?php
/**
 * Template Name: ${p.name}
 * Modèle de page légale (auto-appliqué via le slug "${p.slug}").
 *
 * @package robert-stepa
 */
get_header();
?>
${main.trim()}
<?php
get_footer();
`;
  writeFileSync(join(OUT, `page-${p.slug}.php`), php, 'utf8');
}

console.log('Thème généré : header.php, footer.php, front-page.php + ' + services.length + ' pages services + ' + legalPages.length + ' pages légales.');
