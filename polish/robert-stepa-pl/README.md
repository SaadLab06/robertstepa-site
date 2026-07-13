# Thème WordPress — Robert Stepa (version POLONAISE)

Version polonaise du thème vitrine `robert-stepa`, destinée au site **robertstepa.pl**
(installation WordPress distincte de robertstepa.fr). Tout le contenu visible est traduit en
polonais ; le markup, les styles et la logique sont identiques à la version FR. Markup statique
porté en templates PHP, édité par l'agence. Pas d'éditeur de pages : les modifications de contenu
se font dans les fichiers du thème.

> Thème **autonome** : il n'est PAS régénéré par `build-theme.mjs` (qui ne produit que la version
> FR depuis `Robert/*.html`). Toute modification se fait directement dans ce dossier.

## Contenu du thème

| Fichier | Rôle |
|---|---|
| `style.css` | En-tête de thème WordPress (les vrais styles sont dans `assets/css/styles.css`). |
| `functions.php` | Charge polices Google, `styles.css`, `app.js` (toutes pages) et `image-slot.js` (accueil seulement). Crée aussi automatiquement les pages services. |
| `header.php` | `<head>`, liseré drapeaux, navigation partagée, sélecteur FR/PL (PL actif, FR → robertstepa.fr). |
| `footer.php` | Pied de page partagé. |
| `front-page.php` | Page d'accueil. |
| `page-{slug}.php` | Une page par service (auto-utilisée si le slug de la page correspond). |
| `inc/seo.php` | Titres, métas, Open Graph (`og:locale = pl_PL`), JSON-LD (`inLanguage = pl-PL`). |
| `assets/` | `css/`, `js/`, `images/`, `logos/`. |

## Déploiement (sur le WordPress de robertstepa.pl)

1. **Installer le thème** : zipper le dossier `robert-stepa-pl/` puis
   *Wygląd → Motywy → Dodaj → Wyślij motyw*. Activer. (Ou copier le dossier dans
   `wp-content/themes/` par SFTP.)

2. **Langue du site** : *Ustawienia → Ogólne → Język witryny* = **polski (pl_PL)**.

3. **Permaliens** : *Ustawienia → Bezpośrednie odnośniki* → **Nazwa wpisu** (`/%postname%/`).
   Indispensable pour que `/targi-branzowe/` etc. fonctionnent.

4. **Pages services** : créées **automatiquement** par `functions.php` à l'activation du thème
   (slug + template assignés). Si besoin de les recréer, réactiver le thème. Slugs utilisés :

   | Titre de page | Slug |
   |---|---|
   | Targi branżowe | `targi-branzowe` |
   | Wizyty w fabrykach i audyty | `wizyty-w-fabrykach` |
   | Poszukiwanie partnerów | `poszukiwanie-partnerow` |
   | Transport i logistyka | `transport-i-logistyka` |
   | Transakcje polsko-francuskie | `transakcje-polsko-francuskie` |
   | Nota prawna | `nota-prawna` |
   | Polityka prywatności | `polityka-prywatnosci` |

   Le contenu (titre/corps) des pages peut rester vide : tout le HTML est dans le template.

5. **Page d'accueil statique** : *Ustawienia → Czytanie* → « Strona główna wyświetla » =
   **Strona statyczna** → créer/choisir une page « Strona główna ». `front-page.php` s'utilise
   alors automatiquement (le slug de cette page n'a pas d'importance).

6. **Vérifier** : ouvrir l'accueil et chaque service, contrôler la nav, le sélecteur FR/PL,
   les images/logos, le liseré drapeaux, le lecteur audio (démo), le rotateur et le formulaire.

## À compléter / à faire plus tard

- **Nota prawna & Polityka prywatności** : relire avec un juriste PL. La nota prawna conserve
  l'identité légale **française** réelle de Robert (micro-entreprise, SIRET, TVA art. 293 B) ;
  compléter les placeholders `[... DO UZUPEŁNIENIA]`. La politique de confidentialité référence
  déjà le **RODO** et l'**UODO** (ul. Stawki 2, Warszawa) ; compléter `[DATA DO UZUPEŁNIENIA]`.
- **Formulaire de contact réel** : remplacer le formulaire démo (`app.js` affiche seulement un
  message) par WPForms / Contact Form 7, envoyant un e-mail à Robert.
- **Audio réel** : fournir les enregistrements FR/PL pour le lecteur « Posłuchaj Roberta ».
- **Coordonnées** : tél. `+33 6 52 66 22 16` et `contact@robertstepa.fr` partagés avec le site FR ;
  remplacer si un n° / e-mail PL dédié est souhaité.
- **hreflang (recommandé)** : relier réciproquement les pages FR↔PL (alternate) une fois les deux
  sites en ligne, pour un SEO multilingue optimal. Le sélecteur FR/PL est déjà câblé côté PL.

## Sécurité — en-têtes au niveau serveur

Le thème émet déjà X-Frame-Options, X-Content-Type-Options, Referrer-Policy et
Cross-Origin-Opener-Policy (fonction `robert_stepa_security_headers` dans functions.php).

Les en-têtes ci-dessous se règlent au niveau **serveur** (hébergeur / .htaccess), pas dans le
thème. Déployer la CSP en **Report-Only** d'abord ; activer **HSTS** uniquement après avoir
confirmé un HTTPS stable sur tout le site :

```apache
<IfModule mod_headers.c>
    Header always set Strict-Transport-Security "max-age=15552000"
    Header always set Content-Security-Policy-Report-Only "default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; script-src 'self'; frame-ancestors 'self'; base-uri 'self'; object-src 'none'"
</IfModule>
```
