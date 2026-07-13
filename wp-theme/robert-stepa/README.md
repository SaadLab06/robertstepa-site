# Thème WordPress — Robert Stepa

Thème vitrine sur mesure (interprète franco-polonais). Markup statique porté en templates PHP,
édité par l'agence. Pas d'éditeur de pages : les modifications de contenu se font dans les
fichiers du thème.

## Contenu du thème

| Fichier | Rôle |
|---|---|
| `style.css` | En-tête de thème WordPress (les vrais styles sont dans `assets/css/styles.css`). |
| `functions.php` | Charge polices Google, `styles.css`, `app.js` (toutes pages) et `image-slot.js` (accueil seulement). |
| `header.php` | `<head>`, liseré drapeaux, navigation partagée. |
| `footer.php` | Pied de page partagé. |
| `front-page.php` | Page d'accueil (auto-utilisée pour la page d'accueil statique). |
| `page-{slug}.php` | Une page par service (auto-utilisée si le slug de la page correspond). |
| `assets/` | `css/`, `js/`, `images/`, `logos/`. |

## Déploiement (WordPress déjà en ligne)

1. **Installer le thème** : zipper le dossier `robert-stepa/` puis
   *Apparence → Thèmes → Ajouter → Téléverser un thème*. Activer. (Ou copier le dossier dans
   `wp-content/themes/` par SFTP.)

2. **Permaliens** : *Réglages → Permaliens* → choisir **Titre de la publication** (`/%postname%/`).
   Indispensable pour que `/salons-professionnels/` etc. fonctionnent.

3. **Créer 6 pages** (*Pages → Ajouter*) avec ces **slugs exacts** — le bon template s'applique
   automatiquement via la convention `page-{slug}.php` :

   | Titre de page | Slug requis |
   |---|---|
   | Accueil | `accueil` (peu importe — voir étape 4) |
   | Salons professionnels | `salons-professionnels` |
   | Visites d'usines et audits | `visites-usines` |
   | Recherche de partenaires | `recherche-partenaires` |
   | Transport et logistique | `transport-logistique` |
   | Transactions franco-polonaises | `transactions-franco-polonaises` |

   Le contenu (titre/corps) des pages services peut rester vide : tout le HTML est dans le template.

4. **Page d'accueil statique** : *Réglages → Lecture* → « Votre page d'accueil affiche » =
   **Une page statique** → Page d'accueil = la page « Accueil ». `front-page.php` s'utilise alors
   automatiquement (le slug de cette page n'a pas d'importance).

5. **SEO** : `title-tag` est activé → laisser le plugin SEO (Yoast/Rank Math) gérer titres et
   meta-descriptions par page. Définir un titre + description uniques pour chacune des 6 pages.

6. **Vérifier** : ouvrir l'accueil et chaque service, contrôler la nav, les images/logos, le
   liseré drapeaux, le lecteur audio (démo), le rotateur « Bien plus qu'un interprète » et le
   formulaire de contact (démo).

## À faire plus tard (hors périmètre actuel)

- **Formulaire de contact réel** : remplacer le formulaire démo (`app.js` affiche seulement un
  message) par WPForms / Contact Form 7, stylé pour correspondre, envoyant un e-mail à Robert.
- **Audio réel** : fournir les enregistrements FR/PL pour le lecteur « Écoutez Robert ».
- **Coordonnées** : le tél. `+33 6 52 66 22 16` et `contact@robertstepa.fr` sont des **placeholders**
  (présents dans `header.php`/`footer.php`/`front-page.php` — section contact).
- **Mentions légales / Politique de confidentialité** : pages créées (templates `page-mentions-legales.php`
  et `page-politique-confidentialite.php`, auto-créées par `functions.php`, liées dans le footer).
  Reste à **compléter les placeholders** `[SIRET]`, `[ADRESSE]`, `[HÉBERGEUR]` et `[DATE]` dans
  `Robert/mentions-legales.html` + `Robert/politique-confidentialite.html`, puis rebuild.
- **Version polonaise** : le sélecteur FR/PL est en FR seulement (PL « wkrótce »).

## Régénérer les templates depuis les sources statiques

Les templates sont générés depuis `E:\saad\robert\Robert\*.html` par
`E:\saad\robert\wp-theme\build-theme.mjs` (Node, sans dépendance) :

```
cd E:/saad/robert/wp-theme && node build-theme.mjs
```

`render-check.mjs` (même dossier) produit des prévisualisations HTML hors WordPress pour le
contrôle visuel ; ses fichiers `_preview-*.html` ne doivent pas être livrés dans le thème.


## Sécurité — en-têtes au niveau serveur

Le thème émet déjà X-Frame-Options, X-Content-Type-Options, Referrer-Policy et
Cross-Origin-Opener-Policy (fonction `robert_stepa_security_headers` dans functions.php).

Les en-têtes ci-dessous se règlent au niveau **serveur** (hébergeur / .htaccess),
pas dans le thème. Déployer la CSP en **Report-Only** d'abord ; activer **HSTS**
uniquement après avoir confirmé un HTTPS stable sur tout le site :

```apache
<IfModule mod_headers.c>
    Header always set Strict-Transport-Security "max-age=15552000"
    Header always set Content-Security-Policy-Report-Only "default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; script-src 'self'; frame-ancestors 'self'; base-uri 'self'; object-src 'none'"
</IfModule>
```
