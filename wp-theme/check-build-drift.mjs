// READ-ONLY: replicate build-theme.mjs transforms for service pages + front-page
// and diff against the currently-generated PHP. Detects hand-edits that a build would overwrite.
import { readFileSync } from 'node:fs';
import { join } from 'node:path';

const SRC = 'E:/saad/robert/Robert';
const OUT = 'E:/saad/robert/wp-theme/robert-stepa';
const read = (d, f) => readFileSync(join(d, f), 'utf8');
const TPL = "<?php echo esc_url( get_template_directory_uri() ); ?>";

function rewriteAssets(html) {
  return html
    .replace(/src="\.\.\/images\//g, `src="${TPL}/assets/images/`)
    .replace(/src="images\//g, `src="${TPL}/assets/images/`)
    .replace(/src="logos\//g, `src="${TPL}/assets/logos/`);
}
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
  for (const [from, to] of map) html = html.split(`href="${from}"`).join(`href="${to}"`);
  return html;
}
function rewriteBareAnchors(html) {
  return html
    .split('href="#contact"').join(`href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"`)
    .split('href="#a-propos"').join(`href="<?php echo esc_url( home_url( '/#a-propos' ) ); ?>"`);
}
function extractMain(html) {
  const m = html.match(/<main>([\s\S]*?)<\/main>/);
  if (!m) throw new Error('no <main>');
  return m[1];
}

const services = [
  { file: 'salons-professionnels.html', slug: 'salons-professionnels', name: 'Salons professionnels' },
  { file: 'visites-usines.html', slug: 'visites-usines', name: "Visites d'usines et audits" },
  { file: 'recherche-partenaires.html', slug: 'recherche-partenaires', name: 'Recherche de partenaires' },
  { file: 'transport-logistique.html', slug: 'transport-logistique', name: 'Transport et logistique' },
  { file: 'transactions-franco-polonaises.html', slug: 'transactions-franco-polonaises', name: 'Transactions franco-polonaises' },
];

const legalPages = [
  { file: 'mentions-legales.html', slug: 'mentions-legales', name: 'Mentions légales' },
  { file: 'politique-confidentialite.html', slug: 'politique-confidentialite', name: 'Politique de confidentialité' },
];

function firstDiff(a, b) {
  const n = Math.min(a.length, b.length);
  for (let i = 0; i < n; i++) if (a[i] !== b[i]) {
    return { i, a: a.slice(Math.max(0, i - 40), i + 40), b: b.slice(Math.max(0, i - 40), i + 40) };
  }
  if (a.length !== b.length) return { i: n, a: a.slice(n, n + 80), b: b.slice(n, n + 80) };
  return null;
}

let drift = false;

// front-page
{
  const accueil = read(SRC, 'Accueil.html');
  let homeMain = rewriteLinks(rewriteAssets(extractMain(accueil)));
  const expected = `<?php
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
  const actual = read(OUT, 'front-page.php');
  const d = firstDiff(expected, actual);
  console.log(d ? `front-page.php   DRIFT @${d.i}` : `front-page.php   OK (build matches source)`);
  if (d) { drift = true; console.log('   src :', JSON.stringify(d.a)); console.log('   php :', JSON.stringify(d.b)); }
}

// services
for (const s of services) {
  const html = read(SRC, s.file);
  const main = rewriteBareAnchors(rewriteLinks(rewriteAssets(extractMain(html))));
  const expected = `<?php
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
  const actual = read(OUT, `page-${s.slug}.php`);
  const d = firstDiff(expected, actual);
  console.log(d ? `page-${s.slug}.php   DRIFT @${d.i}` : `page-${s.slug}.php   OK (build matches source)`);
  if (d) { drift = true; console.log('   src :', JSON.stringify(d.a)); console.log('   php :', JSON.stringify(d.b)); }
}

// pages légales
for (const p of legalPages) {
  const html = read(SRC, p.file);
  const main = rewriteBareAnchors(rewriteLinks(rewriteAssets(extractMain(html))));
  const expected = `<?php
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
  const actual = read(OUT, `page-${p.slug}.php`);
  const d = firstDiff(expected, actual);
  console.log(d ? `page-${p.slug}.php   DRIFT @${d.i}` : `page-${p.slug}.php   OK (build matches source)`);
  if (d) { drift = true; console.log('   src :', JSON.stringify(d.a)); console.log('   php :', JSON.stringify(d.b)); }
}

console.log('\n=> ' + (drift
  ? 'DRIFT DETECTED: a generated PHP differs from what the build would produce. If those edits are wanted, they must be ported into the Robert/*.html source BEFORE building, or the build will overwrite them.'
  : 'No drift: every generated PHP matches its source. Build is safe.'));
