# Audit SEO complet — robertstepa.fr

**Date de l'audit :** 13 juin 2026
**Auditeur :** Expert SEO senior
**Pages crawlées :** 10 / 10 (site complet, exhaustif)
**Stack détectée :** WordPress + thème personnalisé `robert-stepa` + **Yoast SEO** (actif) + hébergement LWS (`lwsoptimize` edge cache) — site **mono-langue FR** (aucun hreflang, aucune version `/pl/` malgré une cible bilingue fr/pl)

---

## 1. Score global : 62 / 100

| Catégorie | Score | Justification |
|---|---|---|
| **Technique** | 14/20 | Site rapide (TTFB 0,33–0,58 s), gzip actif, HTTPS + redirections www→non-www OK, 404 fonctionnel. MAIS : **duplication systématique des balises `<head>` (thème + Yoast)**, 0 en-tête de sécurité, pages WordPress par défaut indexables. |
| **On-Page** | 11/20 | H1 corrects et uniques, descriptions de services bien rédigées. MAIS : **5 titles finissent par « Mon site »**, entité HTML non décodée dans un title, pages démo/archives indexées. |
| **Contenu** | 14/20 | Pages services solides (515–649 mots), bon maillage interne. MAIS : article démo « Bonjour tout le monde » (18 mots) en ligne, catégorie « Non classé » vide. |
| **Schema** | 9/20 | Schema riche (ProfessionalService, Service, Breadcrumb). MAIS : **2 graphes JSON-LD conflictuels par page**, WebSite `@id` dupliqué avec noms contradictoires (« Mon site » vs « Robert Stepa »), breadcrumb en anglais (« Home »), entité `&rsquo;` non décodée, homepage typée `CollectionPage`. |
| **Maillage** | 9/10 | Excellent : chaque page service lie vers les 5 autres + ancre #contact. Rien à signaler de critique. |
| **E-E-A-T** | 5/10 | Auteur = « admin » (schema `Person` + archive `/author/admin/`), aucune bio, aucune mention de l'expertise/parcours de Robert dans le balisage. |

**Constat central :** le site est techniquement sain et bien rédigé, mais **deux sources SEO se superposent** (le thème custom génère ses propres balises `<head>` ET Yoast est actif) et **les réglages WordPress de base n'ont jamais été configurés** (titre du site resté « Mon site »). C'est l'origine de ~70 % des problèmes ci-dessous.

---

## 2. Résumé exécutif (5 points)

1. **« Mon site » partout** — Le titre WordPress n'a jamais été changé. 5 balises `<title>` se terminent par « - Mon site », le schema dit `"name":"Mon site"` / `"description":"Mon site WordPress"`, et `og:site_name` affiche « Mon site » sur les pages internes. **Impact direct sur la marque dans les SERP.**
2. **Double balisage `<head>` (thème + Yoast)** — Sur chaque page : 2 `<meta name="description">`, 2 `<link rel="canonical">`, 2 `og:title`, 2 `og:description`, 2 `og:site_name` (dont une « Mon site » et une « Robert Stepa » qui se contredisent), et 2 graphes JSON-LD. Google reçoit des signaux contradictoires.
3. **Contenu WordPress par défaut indexable** — L'article démo `/2025/09/05/bonjour-tout-le-monde/` (18 mots), la catégorie `/category/non-classe/` (« Non classé ») et l'archive `/author/admin/` sont dans le sitemap, indexables, et balisées. Ça dilue la qualité perçue du site.
4. **0 en-tête de sécurité** — Aucun HSTS, X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy ni CSP. Impact SEO indirect (signal de qualité/HTTPS) et sécurité réelle.
5. **E-E-A-T faible + entités HTML non décodées** — Auteur « admin », et le caractère `'` mal encodé (`&#039;` dans un title, `&rsquo;` dans le schema des visites d'usines).

---

## 3. Tableau des problèmes par priorité

### 🔴 Critique (à corriger immédiatement)

| # | Problème | Pages affectées (URLs exactes) | Impact |
|---|---|---|---|
| C1 | Titre du site = « Mon site » (réglage WP par défaut) | `/salons-professionnels/`, `/visites-usines/`, `/recherche-partenaires/`, `/transport-logistique/`, `/transactions-franco-polonaises/`, `/2025/09/05/bonjour-tout-le-monde/`, `/author/admin/` | Marque cassée dans les SERP et le partage social |
| C2 | Double balisage `<head>` thème + Yoast (meta desc, canonical, OG, JSON-LD en double) | **Toutes** les pages | Signaux contradictoires envoyés à Google |
| C3 | Schema WebSite conflictuel : même `@id` `#website`, noms différents (« Mon site » / « Robert Stepa ») + 2 graphes JSON-LD | **Toutes** les pages | Confusion entité / Knowledge Graph |
| C4 | Pages WP par défaut indexables (démo, « Non classé », `/author/admin/`) | `/2025/09/05/bonjour-tout-le-monde/`, `/category/non-classe/`, `/author/admin/` | Dilution qualité, contenu thin indexé |

### 🟠 Important (sous 2 semaines)

| # | Problème | Pages affectées | Impact |
|---|---|---|---|
| I1 | Entité HTML non décodée dans le `<title>` | `/visites-usines/` (`&#039;`) | Title moche dans les SERP |
| I2 | Entité `&rsquo;` non décodée dans le schema (name + breadcrumb) | `/visites-usines/` | Rich result dégradé |
| I3 | Breadcrumb Yoast en anglais (« Home ») sur un site FR + breadcrumb sans `item` | **Toutes** (graphe Yoast) | Fil d'Ariane incohérent |
| I4 | E-E-A-T : auteur « admin », aucune bio/expertise dans le balisage | `/author/admin/`, `/2025/09/05/bonjour-tout-le-monde/`, schema global | Signal d'autorité faible |
| I5 | 0 en-tête de sécurité (HSTS, CSP, X-Frame-Options…) | Toutes | Sécurité + signal qualité |
| I6 | Titles des pages services non optimisés mots-clés (pas d'« interprète »/« Pologne ») | Les 5 pages services | Manque à gagner sur le CTR / pertinence |

### 🟡 Mineur (à planifier)

| # | Problème | Pages affectées | Impact |
|---|---|---|---|
| M1 | Homepage typée `CollectionPage` au lieu de `WebPage` (Yoast) | `/` | Mauvais type d'entité |
| M2 | Meta description Yoast trop courte (« Interprète et accompagnateur d'affaires franco-polonais », 56 car.) | `/` (graphe Yoast) | Doublon court inutile |
| M3 | `Vary: User-Agent` réduit l'efficacité du cache CDN | Toutes | Performance marginale |
| M4 | Aucune version polonaise / hreflang alors que la cible est bilingue fr-pl | Tout le site | Opportunité marché PL non captée |
| M5 | Pas de `telephone` / `address` / `priceRange` dans le schema ProfessionalService | Schema global | Rich result local incomplet |

---

## 4. Détail par section (avec exemples concrets)

### 🔴 C1 — Titre du site resté « Mon site »

**Constat — texte exact relevé dans les `<title>` :**
- `/salons-professionnels/` → `<title>Salons professionnels - Mon site</title>`
- `/visites-usines/` → `<title>Visites d&#039;usines et audits - Mon site</title>`
- `/recherche-partenaires/` → `<title>Recherche de partenaires - Mon site</title>`
- `/transport-logistique/` → `<title>Transport et logistique - Mon site</title>`
- `/transactions-franco-polonaises/` → `<title>Transactions franco-polonaises - Mon site</title>`
- `/2025/09/05/bonjour-tout-le-monde/` → `<title>Bonjour tout le monde ! - Mon site</title>`
- `/author/admin/` → `<title>admin, Author at Mon site</title>`

Et dans le schema (page salons) : `"name":"Mon site"`, `"description":"Mon site WordPress"`, `<meta property="og:site_name" content="Mon site">`.

**Impact SEO :** la marque affichée dans Google et lors des partages réseaux sociaux est « Mon site ». Perte de confiance et de CTR.

**Solution (1 réglage qui corrige 7 pages) :**
`WordPress → Réglages → Général` :
- **Titre du site** : `Mon site` → `Robert Stepa`
- **Slogan** : `Mon site WordPress` → `Interprète et accompagnateur d'affaires franco-polonais`

> Les titles deviennent automatiquement « Salons professionnels - Robert Stepa », etc.

---

### 🔴 C2 — Double balisage `<head>` (thème custom + Yoast)

**Constat — sur la homepage, 2 meta description coexistent :**
```html
<meta name="description" content="Interprète et accompagnateur d’affaires franco-polonais : salons, visites d’usines, recherche de partenaires, transport et transactions France–Pologne.">
<meta name="description" content="Interprète et accompagnateur d’affaires franco-polonais">
```
**2 canonical :**
```html
<link rel="canonical" href="https://robertstepa.fr/">
<link rel="canonical" href="https://robertstepa.fr/" />
```
**2 og:title + 2 og:description + 2 og:site_name :**
```html
<meta property="og:title" content="Robert Stepa — Interprète d’affaires français-polonais">
<meta property="og:title" content="Robert Stepa">
<meta property="og:site_name" content="Robert Stepa">   <!-- thème -->
<meta property="og:site_name" content="Mon site">       <!-- Yoast, sur les pages internes -->
```

**Impact SEO :** Google voit deux descriptions/canonical/OG par page et choisit lui-même → perte de contrôle, signaux dilués, OG social aléatoire.

**Solution — choisir UNE seule source SEO :**
- **Option recommandée (la plus propre) :** garder Yoast comme source unique et **retirer du thème** les balises SEO qu'il génère. Dans le thème `robert-stepa`, fichier `header.php` (et/ou `functions.php`), supprimer/commenter les sorties de : `<meta name="description">`, `<link rel="canonical">`, les `<meta property="og:*">` et le bloc JSON-LD custom. Puis configurer Yoast proprement (titre, sitename, OG par défaut).
- **Option alternative :** garder le thème comme source et **désactiver Yoast** (mais on perd l'admin SEO no-code → déconseillé pour ce client).

---

### 🔴 C3 — Schema WebSite conflictuel + 2 graphes JSON-LD

**Constat — page `/salons-professionnels/` contient DEUX `@graph` :**

Graphe Yoast :
```json
{"@type":"WebSite","@id":"https://robertstepa.fr/#website","url":"https://robertstepa.fr/","name":"Mon site","description":"Mon site WordPress", ...}
```
Graphe thème :
```json
{"@type":"WebSite","@id":"https://robertstepa.fr/#website","url":"https://robertstepa.fr/","name":"Robert Stepa", ...}
```
→ **Même `@id` (`#website`), deux `name` contradictoires** (« Mon site » vs « Robert Stepa »). C'est une erreur de cohérence d'entité directe.

**Impact SEO :** Google ne peut pas consolider l'entité « site » de façon fiable → Knowledge Graph et rich results fragilisés.

**Solution :** résolu par **C2** (une seule source de JSON-LD) **+ C1** (nom corrigé). Après correction, valider sur https://validator.schema.org/ et https://search.google.com/test/rich-results.

---

### 🔴 C4 — Pages WordPress par défaut indexables

**Constat — ces 3 URLs renvoient HTTP 200, sont dans le sitemap et balisées :**
- `https://robertstepa.fr/2025/09/05/bonjour-tout-le-monde/` → article démo. Schema : `"headline":"Bonjour tout le monde !","wordCount":18,"author":{"name":"admin"}`. Contenu thin (18 mots).
- `https://robertstepa.fr/category/non-classe/` → `<title>Non classé Archives - Robert Stepa</title>`, aucune meta description, archive de catégorie vide/par défaut.
- `https://robertstepa.fr/author/admin/` → `<title>admin, Author at Mon site</title>`, schema `ProfilePage` + `Person` `"name":"admin"`.

**Présents dans les sitemaps :** `post-sitemap.xml` contient l'article démo ; `category-sitemap.xml` contient `non-classe` ; `author-sitemap.xml` contient `admin`.

**Impact SEO :** contenu de faible qualité indexable → dilue la qualité globale perçue du domaine, gaspille du budget de crawl, et expose le login probable « admin ».

**Solution :**
1. **Supprimer** l'article « Bonjour tout le monde ! » (Articles → Corbeille).
2. **Renommer** la catégorie « Non classé » (ou la passer en `noindex` via Yoast → `Réglages → Types de contenu → Catégories → Non` dans les résultats de recherche).
3. **Yoast → Réglages → Archives d'auteur → désactiver** (passe `/author/*` en noindex et le retire du sitemap) — recommandé pour un site à auteur unique.
4. Renommer l'utilisateur d'affichage « admin » → « Robert Stepa » (`Utilisateurs → Profil → Nom à afficher publiquement`).

---

### 🟠 I1 / I2 — Entités HTML non décodées

**I1 — Title de `/visites-usines/` :**
- Texte exact : `Visites d&#039;usines et audits - Mon site`
- Correction attendue : `Visites d'usines et audits - Robert Stepa`
- Cause : l'apostrophe a été saisie comme entité `&#039;` dans le champ titre de la page.

**I2 — Schema de `/visites-usines/` (graphe thème ET breadcrumb Yoast) :**
```json
"name":"Visites d&rsquo;usines et audits"
{"@type":"ListItem","position":2,"name":"Visites d&rsquo;usines et audits"}
```
- Devrait être : `"name":"Visites d'usines et audits"` (apostrophe réelle, pas `&rsquo;`).

**Impact :** title/rich result dégradés visuellement dans les SERP.
**Solution :** ré-éditer le titre de la page « Visites d'usines » en tapant une vraie apostrophe `'` (ou `'`), sans entité.

---

### 🟠 I3 — Breadcrumb Yoast en anglais + sans `item`

**Constat — graphe Yoast, page `/salons-professionnels/` :**
```json
{"@type":"BreadcrumbList","@id":"https://robertstepa.fr/salons-professionnels/#breadcrumb",
 "itemListElement":[
   {"@type":"ListItem","position":1,"name":"Home","item":"https://robertstepa.fr/"},
   {"@type":"ListItem","position":2,"name":"Salons professionnels"}   // <-- pas de "item"
 ]}
```
Le graphe du thème, lui, est correct (`"name":"Accueil"`, avec `item` sur les 2 niveaux). On a donc **deux breadcrumbs concurrents**, l'un en anglais (« Home ») et incomplet.

**Impact :** fil d'Ariane incohérent ; sur un site FR, « Home » est anormal.
**Solution :** résolu par **C2** (supprimer le JSON-LD du thème OU celui de Yoast). Si on garde Yoast : `Yoast → Réglages → Avancé → Fils d'Ariane`, et vérifier la langue FR du site. Le label racine doit être « Accueil ».

---

### 🟠 I4 — E-E-A-T

**Constat :**
- Schema `Person` global : `"name":"admin"` (sur `/author/admin/` et sur l'article démo).
- Aucune page « À propos » dédiée listée dans le sitemap (il existe une ancre `/#a-propos` sur la home, mais pas de page profonde).
- Aucune mention structurée de l'expérience, des langues maternelles, des références clients dans le balisage (les logos clients existent en visuel sur la home, mais pas exploités en `Review`/`Organization`).

**Impact :** pour une prestation de service à forte composante confiance (interprète d'affaires), l'autorité de l'auteur est un facteur clé. « admin » est un signal négatif.
**Solution :**
1. Nom d'affichage → « Robert Stepa » (cf C4).
2. Enrichir le schema `Person`/`ProfessionalService` avec `jobTitle`, `knowsLanguage:["fr","pl"]`, `description` (parcours), `sameAs` (LinkedIn déjà présent).
3. Idéalement créer une page « À propos / Qui suis-je » indexable.

---

### 🟠 I5 — En-têtes de sécurité absents

**Constat — `curl -I https://robertstepa.fr/` ne renvoie aucun de :**
`Strict-Transport-Security`, `X-Content-Type-Options`, `X-Frame-Options`, `Content-Security-Policy`, `Referrer-Policy`, `Permissions-Policy`. Seul `Content-Encoding: gzip` est présent. (Point positif : `Server` et `X-Powered-By` ne sont **pas** exposés.)

**Impact :** signal de qualité/sécurité ; HSTS recommandé dès lors que HTTPS est en place.
**Solution — ajouter dans `.htaccess` (Apache/LWS) :**
```apache
<IfModule mod_headers.c>
  Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
  Header always set X-Content-Type-Options "nosniff"
  Header always set X-Frame-Options "SAMEORIGIN"
  Header always set Referrer-Policy "strict-origin-when-cross-origin"
  Header always set Permissions-Policy "geolocation=(), microphone=(), camera=()"
</IfModule>
```

---

### 🟠 I6 — Titles des pages services non optimisés mots-clés

**Constat — les `<title>` actuels reprennent juste le nom de la page** (« Salons professionnels - Mon site ») alors que les H1, eux, sont excellents et riches en mots-clés. Exemples :
- salons : H1 = « Interprète d'affaires en Pologne : faire de chaque salon un vrai levier commercial » → mais `<title>` = « Salons professionnels - Mon site ».

**Impact :** le `<title>` est le facteur on-page #1 ; il ne contient ni « interprète » ni « Pologne ».

**Solution — titles proposés (avec « Robert Stepa » en suffixe) :**
| Page | Title proposé (≤ 60 car. idéal) |
|---|---|
| `/salons-professionnels/` | `Interprète salons professionnels en Pologne | Robert Stepa` |
| `/visites-usines/` | `Interprète visites d'usines & audits en Pologne | R. Stepa` |
| `/recherche-partenaires/` | `Recherche de partenaires & sourcing Pologne | Robert Stepa` |
| `/transport-logistique/` | `Interprète transport-logistique franco-polonais | R. Stepa` |
| `/transactions-franco-polonaises/` | `Transactions franco-polonaises sécurisées | Robert Stepa` |

---

### 🟡 M1 — Homepage typée `CollectionPage`

**Constat — graphe Yoast home :**
```json
{"@type":"CollectionPage","@id":"https://robertstepa.fr/","name":"Robert Stepa - ...","inLanguage":"fr-FR"}
```
La home est une page d'accueil de service, pas une archive → devrait être `WebPage`.
**Solution :** Yoast → réglage de la page d'accueil ; ou résolu si on bascule sur le JSON-LD du thème (C2).

### 🟡 M2 — Meta description Yoast trop courte sur la home
Doublon court « Interprète et accompagnateur d'affaires franco-polonais » (56 car.) → supprimé via C2.

### 🟡 M3 — `Vary: User-Agent`
`Vary: User-Agent,Accept-Encoding` sur toutes les pages → fragmente le cache CDN. Garder `Accept-Encoding`, retirer `User-Agent` si le thème n'a pas de version mobile séparée.

### 🟡 M4 — Pas de version polonaise
Le site cible explicitement un public bilingue (`availableLanguage:["fr","pl"]` dans le schema) mais n'existe qu'en français. Opportunité : créer `/pl/` avec hreflang `fr` / `pl` / `x-default`.

### 🟡 M5 — Schema ProfessionalService incomplet
Manque `telephone` (le `+33 6 52 66 22 16` est pourtant sur le site), `address`/`areaServed` plus précis, `priceRange`. Voir §6.

---

## 5. Quick wins (< 30 min chacun)

1. **Changer le titre du site** (corrige 7 pages d'un coup) — `Réglages → Général` → Titre = `Robert Stepa`, Slogan = `Interprète et accompagnateur d'affaires franco-polonais`. ⏱️ 2 min.
2. **Supprimer l'article démo** « Bonjour tout le monde ! ». ⏱️ 1 min.
3. **Renommer l'utilisateur « admin »** → nom d'affichage « Robert Stepa ». ⏱️ 2 min.
4. **Désactiver les archives d'auteur dans Yoast** (noindex + hors sitemap). ⏱️ 2 min.
5. **Corriger l'apostrophe** dans le titre de la page « Visites d'usines » (retaper `'`). ⏱️ 2 min.
6. **Passer la catégorie « Non classé » en noindex** (Yoast → Catégories → Non). ⏱️ 2 min.
7. **Ajouter les en-têtes de sécurité** dans `.htaccess` (bloc fourni I5). ⏱️ 10 min.

> Le seul point qui demande un développeur : **C2 (déduplication thème/Yoast)** — édition de `header.php`/`functions.php` du thème.

---

## 6. Schema JSON-LD à implémenter

Après avoir retiré le JSON-LD en double (C2), enrichir le `ProfessionalService` (à placer une seule fois, idéalement via Yoast ou le thème, sur la home) :

```json
{
  "@context": "https://schema.org",
  "@type": "ProfessionalService",
  "@id": "https://robertstepa.fr/#business",
  "name": "Robert Stepa — Interprète et accompagnateur d'affaires franco-polonais",
  "url": "https://robertstepa.fr/",
  "image": "https://robertstepa.fr/wp-content/themes/robert-stepa/assets/images/icon-512.png",
  "description": "Interprète et accompagnateur d'affaires franco-polonais : salons, visites d'usines, recherche de partenaires, transport et transactions France–Pologne.",
  "email": "contact@robertstepa.fr",
  "telephone": "+33652662216",
  "priceRange": "€€",
  "areaServed": [
    { "@type": "Country", "name": "France" },
    { "@type": "Country", "name": "Pologne" }
  ],
  "availableLanguage": ["fr", "pl"],
  "founder": {
    "@type": "Person",
    "name": "Robert Stepa",
    "jobTitle": "Interprète et accompagnateur d'affaires franco-polonais",
    "knowsLanguage": ["fr", "pl"]
  },
  "sameAs": [
    "https://www.linkedin.com/in/robert-stepa",
    "https://www.youtube.com/@robertstepa",
    "https://www.instagram.com/robertstepa",
    "https://www.facebook.com/robertstepa"
  ]
}
```

Chaque page service conserve un `Service` propre (déjà présent) avec `provider` pointant vers `#business`, et **un seul** `BreadcrumbList` en français :
```json
{
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Accueil", "item": "https://robertstepa.fr/" },
    { "@type": "ListItem", "position": 2, "name": "Salons professionnels", "item": "https://robertstepa.fr/salons-professionnels/" }
  ]
}
```

---

## 7. Opportunités mots-clés & contenu

### 20 mots-clés prioritaires

| # | Mot-clé | Intention | Volume estimé | Page actuelle | Action |
|---|---|---|---|---|---|
| 1 | interprète français polonais | transactionnelle | élevé | `/` | optimiser title/H1 |
| 2 | interprète d'affaires pologne | transactionnelle | moyen | `/salons-professionnels/` | optimiser |
| 3 | traducteur franco-polonais | transactionnelle | élevé | `/` | optimiser |
| 4 | accompagnement salon pologne | transactionnelle | faible | `/salons-professionnels/` | enrichir |
| 5 | interprète salon professionnel | transactionnelle | moyen | `/salons-professionnels/` | optimiser title |
| 6 | audit usine pologne | transactionnelle | faible | `/visites-usines/` | enrichir |
| 7 | visite usine fournisseur pologne | transactionnelle | faible | `/visites-usines/` | optimiser |
| 8 | sourcing pologne | comparatif | moyen | `/recherche-partenaires/` | enrichir |
| 9 | trouver fournisseur polonais | transactionnelle | moyen | `/recherche-partenaires/` | optimiser |
| 10 | sous-traitant industriel pologne | transactionnelle | faible | `/recherche-partenaires/` | enrichir |
| 11 | transport france pologne | transactionnelle | élevé | `/transport-logistique/` | optimiser |
| 12 | interprète logistique | informationnelle | faible | `/transport-logistique/` | enrichir |
| 13 | acheter matériel en pologne | transactionnelle | moyen | `/transactions-franco-polonaises/` | enrichir |
| 14 | transaction sécurisée pologne | transactionnelle | faible | `/transactions-franco-polonaises/` | optimiser |
| 15 | vérifier entreprise polonaise | informationnelle | moyen | aucune | **créer article** |
| 16 | acheter remorque en pologne | transactionnelle | moyen | aucune | **créer page/article** |
| 17 | importer de pologne | informationnelle | élevé | aucune | **créer guide** |
| 18 | KRS vérification société pologne | informationnelle | faible | aucune | **créer article** |
| 19 | interprète assermenté polonais | transactionnelle | moyen | aucune | évaluer création |
| 20 | faire affaire en pologne | informationnelle | moyen | aucune | **créer guide pilier** |

### 10 articles de blog à créer

1. **« Comment vérifier une entreprise polonaise avant d'acheter (KRS, NIP, REGON) »** — kw : vérifier entreprise polonaise — guide pratique.
2. **« Acheter une remorque / du matériel en Pologne : le guide complet »** — kw : acheter matériel en pologne — guide transactionnel.
3. **« Importer de Pologne vers la France : démarches, transport, TVA »** — kw : importer de pologne — guide pilier.
4. **« Salon professionnel en Pologne : préparer ses rendez-vous B2B »** — kw : salon pologne — howto.
5. **« Audit d'usine en Pologne : check-list pour sécuriser un fournisseur »** — kw : audit usine pologne — check-list.
6. **« Interprète vs traducteur automatique pour négocier en Pologne »** — kw : interprète d'affaires — comparatif.
7. **« Les pièges culturels d'une négociation franco-polonaise »** — kw : négociation pologne — informationnel/E-E-A-T.
8. **« Transport France–Pologne : délais, coûts et bonnes pratiques »** — kw : transport france pologne — guide.
9. **« Trouver un sous-traitant industriel fiable en Pologne »** — kw : sous-traitant pologne — guide.
10. **« Transaction franco-polonaise : sécuriser le paiement et le contrat »** — kw : transaction sécurisée pologne — guide.

### Pages « X vs Y » / alternatives
- « Interprète sur place vs interprétation à distance pour vos missions en Pologne »
- « Faire appel à un accompagnateur d'affaires plutôt qu'une agence de sourcing : avantages »

### FAQ à ajouter (par page)
- **`/salons-professionnels/`** : « Quels salons couvrez-vous en Pologne ? » / « Intervenez-vous le jour J uniquement ou aussi en préparation ? » / « Parlez-vous le polonais couramment ? »
- **`/visites-usines/`** : « Pouvez-vous faire un audit technique en plus de la traduction ? » / « Couvrez-vous toute la Pologne ? »
- **`/recherche-partenaires/`** : « Comment vérifiez-vous la fiabilité d'un partenaire polonais ? » / « Quel est le délai moyen pour identifier un fournisseur ? »
- **`/transport-logistique/`** : « Intervenez-vous en cas de litige avec un transporteur polonais ? »
- **`/transactions-franco-polonaises/`** : « Pouvez-vous sécuriser le paiement ? » / « Rédigez-vous les contrats ? »

> Chaque FAQ doit être balisée en `FAQPage` JSON-LD (rich result possible).

---

## 8. Plan d'action 30 jours

### Semaine 1 — Fondations (quick wins)
- **J1 :** Titre du site → « Robert Stepa » + slogan (C1). Renommer « admin » → « Robert Stepa » (C4). Supprimer l'article démo (C4).
- **J2 :** Yoast : désactiver archives d'auteur, passer « Non classé » en noindex (C4). Corriger l'apostrophe du title visites (I1/I2).
- **J3 :** Ajouter les en-têtes de sécurité `.htaccess` (I5). Vérifier `Vary` (M3).
- **J4–J5 :** Réécrire les 5 `<title>` services optimisés mots-clés (I6).

### Semaine 2 — Déduplication technique (dév)
- **J8–J10 :** Retirer du thème les balises SEO doublonnées (meta desc, canonical, OG, JSON-LD) → Yoast source unique (C2/C3). Tester chaque page : 1 seul canonical, 1 seule meta desc, 1 seul graphe JSON-LD.
- **J11 :** Configurer Yoast (titre, sitename, OG par défaut, type de la home en WebPage — M1).
- **J12 :** Valider sur validator.schema.org + test des résultats enrichis Google.

### Semaine 3 — Schema & E-E-A-T
- **J15–J16 :** Implémenter le `ProfessionalService` enrichi (téléphone, founder, knowsLanguage — §6 / M5).
- **J17–J19 :** Créer une page « À propos / Qui est Robert Stepa » (parcours, langues maternelles, références) (I4).
- **J19 :** Ajouter les blocs FAQ + `FAQPage` sur les 5 pages services (§7).

### Semaine 4 — Contenu & acquisition
- **J22–J26 :** Rédiger et publier les 3 premiers articles piliers (importer de Pologne, vérifier une entreprise polonaise, acheter du matériel en Pologne).
- **J27–J28 :** Maillage interne articles ↔ pages services.
- **J29 :** Soumettre le sitemap à Google Search Console, demander l'indexation des pages corrigées.
- **J30 :** Contrôle : re-crawl, vérifier 0 doublon de balise, 0 « Mon site », schema valide.

---

## 9. Annexe — Données brutes

### robots.txt (intégral)
```
# START YOAST BLOCK
# ---------------------------
User-agent: *
Disallow:

Sitemap: https://robertstepa.fr/sitemap_index.xml
# ---------------------------
# END YOAST BLOCK
```
✅ Rien d'important n'est bloqué.

### Structure du sitemap
- `sitemap_index.xml` → `post-sitemap.xml` (2 URL : home + article démo ⚠️), `page-sitemap.xml` (7 pages), `category-sitemap.xml` (1 : non-classe ⚠️), `author-sitemap.xml` (1 : admin ⚠️).
- ⚠️ Le sitemap inclut l'article démo, la catégorie « Non classé » et l'auteur « admin » → à exclure (cf C4).

### Tests de redirection
| URL testée | Résultat |
|---|---|
| `http://robertstepa.fr/` | 200 (sert en clair — voir note HSTS) |
| `https://robertstepa.fr/` | 200 ✅ |
| `http://www.robertstepa.fr/` | 301 → `http://robertstepa.fr/` |
| `https://www.robertstepa.fr/` | 301 → `https://robertstepa.fr/` ✅ |
| URL inexistante | 404 ✅ |

> Note : `http://` ne redirige pas vers `https://` (renvoie 200 en clair) → l'en-tête **HSTS** (I5) est d'autant plus recommandé ; idéalement forcer aussi une redirection 301 http→https.

### En-têtes HTTP (homepage, extrait)
```
HTTP/1.1 200 OK
Content-Type: text/html; charset=UTF-8
Vary: User-Agent,Accept-Encoding
Cache-Control: public, max-age=0, no-cache, must-revalidate
Content-Encoding: gzip
Edge-Cache-Platform: lwsoptimize
X-Cache-Status: MISS
Alt-Svc: h3=":443"   (HTTP/3 actif ✅)
```
Absents : HSTS, X-Content-Type-Options, X-Frame-Options, CSP, Referrer-Policy, Permissions-Policy.

### Performance (TTFB / poids gzip)
| Page | HTTP | TTFB | Poids (gzip) |
|---|---|---|---|
| `/` | 200 | 0,50 s | 15,6 Ko |
| `/salons-professionnels/` | 200 | 0,42 s | 10,2 Ko |
| `/visites-usines/` | 200 | 0,37 s | 10,1 Ko |
| `/recherche-partenaires/` | 200 | 0,43 s | 10,3 Ko |
| `/transport-logistique/` | 200 | 0,33 s | 10,3 Ko |
| `/transactions-franco-polonaises/` | 200 | 0,58 s | 10,4 Ko |
| `/politique-de-confidentialite/` | 200 | 0,48 s | 10,8 Ko |
| `/2025/09/05/bonjour-tout-le-monde/` | 200 | 0,47 s | 17,7 Ko |
| `/category/non-classe/` | 200 | 0,41 s | 8,6 Ko |
| `/author/admin/` | 200 | 0,46 s | 14,6 Ko |

✅ Toutes les pages < 18 Ko (gzip), TTFB < 0,6 s. Performance serveur excellente.

### Résumé on-page par type de page
| Page | Title (long.) | Meta desc (long.) | H1 | Robots meta | Canonical |
|---|---|---|---|---|---|
| home | « Robert Stepa - Interprète… » (73) | 158 ✅ + doublon Yoast 56 | « Traducteur & interprète français-polonais… » (unique ✅) | absent | **×2** ⚠️ |
| salons | « …- Mon site » (32) ⚠️ | 164 (théme) | unique ✅ | absent | ×1 |
| visites | « Visites d&#039;usines…- Mon site » ⚠️ | 159 | unique ✅ | absent | ×1 |
| partenaires | « …- Mon site » (35) ⚠️ | 159 | unique ✅ | absent | ×1 |
| transport | « …- Mon site » (34) ⚠️ | 155 | unique ✅ | absent | ×1 |
| transactions | « …- Mon site » (41) ⚠️ | 152 | unique ✅ | absent | ×1 |
| politique | (52) ✅ | 125 | unique ✅ | absent | ×1 |
| post-bonjour | « Bonjour tout le monde !- Mon site » ⚠️ | absente | « Bonjour tout le monde ! » | absent | ×1 |
| cat non-classé | « Non classé Archives… » ⚠️ | absente | — | absent | ×1 |
| author/admin | « admin, Author at Mon site » ⚠️ | absente | — | absent | ×1 |

### Images
- Homepage : **56 `<img>`, 0 sans alt** ✅ (alt = noms d'entreprises, ex. `alt="Batimat"`, `alt="Wood Energy Group"`). Aucune image en défaut sur tout le site.
- Pages services : 0 `<img>` (visuels en CSS/SVG de fond).

### Liens
- Homepage : 36 liens internes, 10 externes (réseaux sociaux + WhatsApp `wa.me/33652662216`). Aucun lien d'affiliation, aucun lien cassé détecté.
- Maillage interne : ✅ excellent — chaque page service lie vers les 5 autres services + ancre `#contact`.

---

*Fin du rapport. Le levier #1 est de corriger « Mon site » (1 réglage = 7 pages) puis de dédupliquer le balisage thème/Yoast (C2) — ces deux actions font remonter le score Technique + On-Page + Schema de façon significative.*
