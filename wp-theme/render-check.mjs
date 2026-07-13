// Vérification sans PHP : résout les tokens <?php ?> connus pour produire un HTML
// rendu identique à ce que WordPress générerait, puis le compare visuellement à l'original.
import { readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';

const THEME = 'E:/saad/robert/wp-theme/robert-stepa';
const r = (f) => readFileSync(join(THEME, f), 'utf8');

const header = r('header.php');
const footer = r('footer.php');

// Map home_url(...) -> fichiers de prévisualisation
const HOME = {
  "'/'": '_preview-index.html',
  "'/salons-professionnels/'": '_preview-salons-professionnels.html',
  "'/visites-usines/'": '_preview-visites-usines.html',
  "'/recherche-partenaires/'": '_preview-recherche-partenaires.html',
  "'/transport-logistique/'": '_preview-transport-logistique.html',
  "'/transactions-franco-polonaises/'": '_preview-transactions-franco-polonaises.html',
  "'/#contact'": '_preview-index.html#contact',
  "'/#a-propos'": '_preview-index.html#a-propos',
};

const FONTS = '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&family=Source+Serif+4:ital,opsz,wght@1,8..60,400;1,8..60,500&display=swap" rel="stylesheet">';

function resolvePhp(html, { title, isFront }) {
  // get_template_directory_uri() -> "." (les previews sont à la racine du thème)
  html = html.replace(/<\?php echo esc_url\( get_template_directory_uri\(\) \); \?>/g, '.');

  // home_url('/x/') -> fichier preview
  html = html.replace(/<\?php echo esc_url\( home_url\( (.*?) \) \); \?>/g, (_, arg) => HOME[arg.trim()] ?? '#');

  // wp_head() -> fonts + styles + titre (imite functions.php)
  const head = `${FONTS}\n<link rel="stylesheet" href="./assets/css/styles.css">\n<title>${title}</title>`;
  html = html.replace(/<\?php wp_head\(\); \?>/g, head);

  // wp_footer() -> scripts (app.js partout, image-slot.js sur l'accueil seulement)
  const scripts = (isFront ? '<script src="./assets/js/image-slot.js"></script>\n' : '') +
    '<script src="./assets/js/app.js"></script>';
  html = html.replace(/<\?php wp_footer\(\); \?>/g, scripts);

  // Attributs dynamiques simples
  html = html.replace(/<html <\?php language_attributes\(\); \?>>/g, '<html lang="fr">');
  html = html.replace(/<body <\?php body_class\(\); \?>>/g, '<body>');
  html = html.replace(/<\?php bloginfo\( 'charset' \); \?>/g, 'UTF-8');

  // Nettoyage des appels restants (get_header/get_footer/wp_body_open + blocs PHP de template)
  html = html.replace(/<\?php[\s\S]*?\?>/g, '');
  html = html.replace(/<\?php[\s\S]*$/g, ''); // get_footer(); final sans ?>

  return html;
}

function renderPage(bodyFile, { title, isFront }) {
  let body = r(bodyFile);
  // Retire l'en-tête de commentaire PHP + get_header(); et le get_footer(); final
  body = body.replace(/^<\?php[\s\S]*?get_header\(\);\s*\?>/, '');
  body = body.replace(/<\?php\s*get_footer\(\);\s*$/, '');
  const full = header + '\n' + body + '\n' + footer;
  return resolvePhp(full, { title, isFront });
}

const pages = [
  { body: 'front-page.php', out: '_preview-index.html', title: 'Robert Stepa — Interprète franco-polonais', isFront: true },
  { body: 'page-salons-professionnels.php', out: '_preview-salons-professionnels.html', title: 'Salons professionnels — Robert Stepa', isFront: false },
  { body: 'page-visites-usines.php', out: '_preview-visites-usines.html', title: "Visites d'usines — Robert Stepa", isFront: false },
  { body: 'page-recherche-partenaires.php', out: '_preview-recherche-partenaires.html', title: 'Recherche de partenaires — Robert Stepa', isFront: false },
  { body: 'page-transport-logistique.php', out: '_preview-transport-logistique.html', title: 'Transport et logistique — Robert Stepa', isFront: false },
  { body: 'page-transactions-franco-polonaises.php', out: '_preview-transactions-franco-polonaises.html', title: 'Transactions — Robert Stepa', isFront: false },
];

for (const p of pages) {
  const html = renderPage(p.body, { title: p.title, isFront: p.isFront });
  writeFileSync(join(THEME, p.out), html, 'utf8');
  // sécurité : aucun <?php résiduel
  const leftover = (html.match(/<\?php/g) || []).length;
  console.log(`${p.out}  (php résiduels: ${leftover})`);
}
console.log('Prévisualisations générées dans le dossier du thème.');
