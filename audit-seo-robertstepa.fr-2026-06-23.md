# Audit SEO — robertstepa.fr

**Date :** 2026-06-23
**Auditeur :** Expert SEO senior
**Périmètre :** site complet (9 URLs au sitemap), version FR (la version PL est sur robertstepa.pl, hors périmètre)
**Contexte :** audit réalisé juste après le déploiement du thème v1.7.5 et purge du cache LWS Optimize. Les correctifs `<title>`, méta descriptions légales, canoniques, maillage in-text et Google Analytics (Site Kit) sont **confirmés en ligne**.
**Baseline précédente :** `audit-seo-robertstepa.fr.md` (13 juin 2026).

---

## 1. Score global : 79/100

| Catégorie | Score | Justification |
|-----------|-------|---------------|
| Technique | 80/100 | Titres/canoniques/gzip/headers OK. Reste : HTTP non forcé en HTTPS, pas de HSTS, page dupliquée dans le sitemap. |
| On-Page | 84/100 | H1 uniques et pertinents, titres et métas présents partout. Reste : méta accueil trop longue, 2-3 titres > 60 car. |
| Contenu | 70/100 | Pages services solides et bien écrites. Reste : **placeholders légaux non remplis**, photos services en placeholder, pas de blog. |
| Schema | 78/100 | Bonne couverture (ProfessionalService, WebSite, Service, BreadcrumbList). Reste : type `Service` appliqué à tort aux pages légales ; page dupliquée sans schema. |
| Maillage | 88/100 | Nav + footer + maillage in-text ajouté aujourd'hui (34-38 liens/page). Très bon. |
| E-E-A-T / Conformité | 58/100 | **Mentions légales incomplètes (illégal en FR)**, pas de bio/expertise auteur, pas de consentement RGPD sur le formulaire. |

**Le site est techniquement sain.** Les correctifs du jour ont réglé les 5 points du retour client. Les points restants les plus graves ne sont pas du SEO « pur » mais de la **conformité légale** (mentions légales vides) et un **doublon de page** à supprimer.

---

## 2. Résumé exécutif

1. ✅ **Les 5 points du retour client sont corrigés et vérifiés en ligne** : titres présents partout (étaient vides), méta descriptions sur les 2 pages légales, canoniques sur toutes les pages, maillage in-text entre les pages de service, Google Analytics (GA4) qui se déclenche.
2. 🔴 **Mentions légales non conformes** : `[SIRET À COMPLÉTER]`, `[ADRESSE À COMPLÉTER]`, hébergeur non renseigné sont **visibles en production**. Obligation légale en France.
3. 🔴 **Page de confidentialité dupliquée** : `/politique-de-confidentialite/` (texte WordPress par défaut) coexiste avec la vraie `/politique-confidentialite/`, est indexable, sans méta, et **contredit** la vraie politique (parle de cookies de commentaires/Gravatar alors que le site déclare n'utiliser aucun cookie de suivi).
4. 🟠 **Pas de hreflang** alors que le site est bilingue (FR ↔ robertstepa.pl). Manque à gagner en SEO international, d'autant que le thème a déjà le helper pour générer les URLs équivalentes.
5. 🟠 **Méta description de l'accueil trop longue** (185 car., tronquée par Google) + 2-3 titres > 60 caractères qui seront coupés dans les résultats.

---

## 3. Tableau des problèmes par priorité

### 🔴 Critique (à corriger immédiatement)

| # | Problème | Pages | Impact |
|---|----------|-------|--------|
| C1 | Placeholders légaux non remplis | `/mentions-legales/`, `/politique-confidentialite/` | Non-conformité légale FR, perte de confiance, E-E-A-T |
| C2 | Page de confidentialité dupliquée (WP par défaut) | `/politique-de-confidentialite/` | Contenu dupliqué/mince indexé, confusion, contradiction RGPD |
| C3 | HTTP non redirigé vers HTTPS + pas de HSTS | tout le site (http://) | Contenu dupliqué http/https, sécurité |

### 🟠 Important (sous 2 semaines)

| # | Problème | Pages | Impact |
|---|----------|-------|--------|
| I1 | Absence de hreflang (site bilingue FR/PL) | toutes | SEO international, mauvais ciblage pays/langue |
| I2 | Méta description accueil trop longue (185 car.) | `/` | Description tronquée en SERP |
| I3 | Schema `Service` appliqué aux pages légales | `/mentions-legales/`, `/politique-confidentialite/` | Données structurées trompeuses |
| I4 | Formulaire de contact sans case de consentement RGPD | `/` (section contact) | Conformité RGPD, base légale du traitement |
| I5 | Titres > 60 caractères (troncature SERP) | `/recherche-partenaires/`, `/visites-usines/`, `/transactions-franco-polonaises/` | CTR réduit |

### 🟡 Mineur (à planifier)

| # | Problème | Pages | Impact |
|---|----------|-------|--------|
| M1 | Photos de service en placeholder (« Photo 1 — … ») | 5 pages services | Contenu visuel pauvre, pas d'images à indexer |
| M2 | Méta descriptions courtes (108-118 car.) | `/transport-logistique/`, `/visites-usines/` | Densité de SERP sous-exploitée |
| M3 | og:image générique identique sur toutes les pages | toutes | Partage social moins pertinent |
| M4 | Pas de blog / contenu informationnel | — | Manque de trafic top-funnel |

---

## 4. Détail par section

### 4.1 — Conformité & contenu légal (🔴 C1)

**Constat (texte exact en ligne sur `/mentions-legales/`) :**
```
SIRET : [SIRET À COMPLÉTER]
Adresse : [ADRESSE À COMPLÉTER]
Hébergement : [NOM DE L'HÉBERGEUR À COMPLÉTER], [ADRESSE DE L'HÉBERGEUR À COMPLÉTER], [CONTACT HÉBERGEUR À COMPLÉTER]
```
Sur `/politique-confidentialite/` :
```
Dernière mise à jour : [DATE À COMPLÉTER]
```

**Impact :** en France, les mentions légales (LCEN art. 6) doivent comporter l'identité de l'éditeur, le SIRET et l'identité/coordonnées de l'hébergeur. Des placeholders visibles = non-conformité + signal de négligence (mauvais pour la confiance et l'E-E-A-T que Google évalue).

**Solution :** ces valeurs ne peuvent pas être inventées — **le client doit fournir** :
- SIRET de la micro-entreprise
- Adresse de l'éditeur (ou « adresse communiquée sur demande » pour un auto-entrepreneur à domicile — a minima la ville)
- Hébergeur : nom + adresse + contact (probablement **LWS** vu le plugin LWS Optimize : `LWS — 10 rue de Penthièvre, 75008 Paris — lws.fr`, à confirmer)
- Date de dernière mise à jour de la politique de confidentialité (ex. `23 juin 2026`)

> Source à éditer : `Robert/mentions-legales.html` et `Robert/politique-confidentialite.html` (le contenu des pages est régénéré depuis ces fichiers HTML, pas depuis le PHP). Dès que tu me donnes les valeurs, je les intègre et je rebuild.

---

### 4.2 — Page de confidentialité dupliquée (🔴 C2)

**Constat :** deux pages de politique de confidentialité coexistent et sont **toutes deux indexables et dans le sitemap** :

| URL | Source | Méta description | Schema | Contenu |
|-----|--------|------------------|--------|---------|
| `/politique-confidentialite/` | Thème (la bonne) | ✅ 151 car. | ✅ | « Le site n'utilise pas de cookies de suivi » |
| `/politique-de-confidentialite/` | **WordPress par défaut** | ❌ vide | ❌ aucun | Texte générique : Gravatar, cookies de commentaires, cookies de connexion… |

Extrait exact du contenu de la page WP par défaut (`/politique-de-confidentialite/`) :
> « Une chaîne anonymisée créée à partir de votre adresse e-mail (hash) peut être envoyée au service Gravatar… Lorsque vous vous connecterez, nous mettrons en place un certain nombre de cookies… »

Ce texte **contredit** la vraie politique (qui annonce « aucun cookie de suivi ») et parle de fonctionnalités inexistantes (commentaires, comptes utilisateurs) sur un site vitrine.

**Title exact de la page dupliquée :** `Politique de confidentialité du site robertstepa.fr`

**Impact :** contenu dupliqué + mince + contradictoire indexé ; dilue le signal ; risque d'afficher la mauvaise page en SERP.

**Solution (wp-admin) :**
1. **Pages → Corbeille** la page `politique-de-confidentialite` (slug avec « de »).
2. Réglages → **Confidentialité** : pointer la « page de politique de confidentialité » vers la vraie `/politique-confidentialite/` (ou « aucune »).
3. Mettre une **redirection 301** `/politique-de-confidentialite/` → `/politique-confidentialite/` (plugin Redirection, ou LWS). Sans 301, l'URL renverra un 404 une fois la page supprimée — acceptable mais le 301 est plus propre.
4. Le sitemap se nettoiera automatiquement après suppression.

---

### 4.3 — HTTP non forcé en HTTPS + HSTS (🔴 C3)

**Constat (tests de redirection exacts) :**
```
http://robertstepa.fr/          -> 200 (PAS de redirection vers https)
http://www.robertstepa.fr/      -> 301 -> http://robertstepa.fr/   (reste en HTTP)
https://www.robertstepa.fr/     -> 301 -> https://robertstepa.fr/  ✅
https://robertstepa.fr/xxx      -> 301 -> https://robertstepa.fr/xxx/ ✅ (trailing slash OK)
```
La version HTTP répond en **200** au lieu de rediriger en 301 vers HTTPS. Header **`Strict-Transport-Security` absent**.

**Impact :** versions http:// et https:// accessibles = contenu dupliqué potentiel ; pas de forçage TLS = risque sécurité (la canonique en https limite la casse SEO mais la redirection reste la bonne pratique).

**Solution :**
- Forcer HTTPS (LWS Optimize a souvent une option « Forcer HTTPS », ou via `.htaccess`) :
```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```
- Ajouter HSTS (après avoir validé que tout est en HTTPS) :
```apache
Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
```

---

### 4.4 — Hreflang manquant (🟠 I1)

**Constat :** `HREFLANG: NONE` sur **toutes** les pages. Le site existe en FR (robertstepa.fr) et PL (robertstepa.pl), avec un sélecteur de langue fonctionnel, mais aucune annotation hreflang.

**Impact :** Google ne sait pas que les deux versions sont des équivalents linguistiques → mauvais ciblage, risque de cannibalisation, mauvaise version servie selon le pays.

**Solution :** le thème possède déjà `robert_stepa_pl_alternate_url()` qui calcule l'URL PL équivalente. Ajouter dans `inc/seo.php` (fonction `robert_stepa_head_meta`) :
```php
// --- Hreflang FR <-> PL (site bilingue cross-domaine) ---
$fr_url = is_front_page() ? home_url( '/' ) : ( is_singular() ? get_permalink() : '' );
if ( $fr_url ) {
    $pl_url = function_exists( 'robert_stepa_pl_alternate_url' ) ? robert_stepa_pl_alternate_url() : '';
    echo '<link rel="alternate" hreflang="fr" href="' . esc_url( $fr_url ) . '">' . "\n";
    if ( $pl_url ) {
        echo '<link rel="alternate" hreflang="pl" href="' . esc_url( $pl_url ) . '">' . "\n";
    }
    echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $fr_url ) . '">' . "\n";
}
```
> ⚠️ Réciprocité obligatoire : la même chose doit exister côté PL (robertstepa.pl) pointant vers les pages FR. À vérifier/ajouter dans le thème `robert-stepa-pl`. Sans réciprocité, Google ignore les hreflang.

---

### 4.5 — Méta description accueil trop longue (🟠 I2)

**Constat (texte exact, 185 caractères) :**
> `Traducteur et interprète franco-polonais, Robert Stepa accompagne les entreprises françaises dans leurs projets en Pologne : sourcing, salons, transport, transactions et implantation.`

**Impact :** Google tronque ~155-160 caractères → fin de phrase coupée en SERP.

**Solution (dans `inc/seo.php`, entrée `front` → `description`, ~155 car.) :**
> `Interprète et traducteur franco-polonais, Robert Stepa accompagne les entreprises françaises en Pologne : sourcing, salons, transport et transactions sécurisées.`

---

### 4.6 — Schema `Service` sur les pages légales (🟠 I3)

**Constat (JSON-LD exact en ligne) :**
```json
{"@type":"Service","name":"Mentions légales", ... "provider":{"@type":"ProfessionalService","name":"Robert Stepa"...}}
{"@type":"Service","name":"Politique de confidentialité", ...}
```
Les pages légales sont déclarées comme des **services commerciaux** offerts par l'entreprise — sémantiquement faux.

**Impact :** données structurées trompeuses (Google peut ignorer/dévaluer le balisage).

**Solution :** dans `robert_stepa_json_ld()` (`inc/seo.php`), exclure les slugs légaux du bloc `Service` et émettre un `WebPage` (+ BreadcrumbList conservé) :
```php
$legal = array( 'mentions-legales', 'politique-confidentialite' );
$slug  = is_singular() ? get_post_field( 'post_name', get_queried_object_id() ) : '';
$main_type = in_array( $slug, $legal, true ) ? 'WebPage' : 'Service';
// utiliser $main_type au lieu de 'Service' en dur dans le graphe non-front
```

---

### 4.7 — Formulaire de contact sans consentement RGPD (🟠 I4)

**Constat :** `<form class="contact-form" novalidate>` sur l'accueil, **0 case à cocher**. Le formulaire collecte nom, e-mail, téléphone, message. La politique de confidentialité indique que la base légale est le **consentement**, mais aucun mécanisme de consentement n'existe sur le formulaire.

**Impact :** conformité RGPD (cohérence base légale ↔ recueil du consentement).

**Solution :** ajouter avant le bouton d'envoi (dans `Robert/Accueil.html`, section contact) :
```html
<label class="consent">
  <input type="checkbox" name="consent" required>
  J'accepte que mes données soient utilisées pour être recontacté, conformément à la
  <a href="politique-confidentialite.html">politique de confidentialité</a>.
</label>
```

---

### 4.8 — Titres > 60 caractères (🟠 I5)

| URL | Title actuel (longueur rendue) | Proposition (≤ 60) |
|-----|-------------------------------|--------------------|
| `/recherche-partenaires/` | `Interprète pour le sourcing et la recherche de fournisseurs en Pologne` (69) | `Sourcing & recherche de fournisseurs en Pologne \| Robert Stepa` (59) |
| `/visites-usines/` | `Interprète & accompagnateur pour vos audits d'usines en Pologne` (~66) | `Audit & visite d'usine en Pologne — accompagnateur FR/PL` (56) |
| `/transactions-franco-polonaises/` | `Traducteur & accompagnateur pour vos transactions franco-polonaises` (~64) | `Sécuriser vos transactions franco-polonaises \| Robert Stepa` (57) |

> À modifier dans `inc/seo.php` (tableau `robert_stepa_seo_pages()`).

---

### 4.9 — Points mineurs

- **M1 — Photos services en placeholder :** les 5 pages services affichent « Photo 1 — zone industrielle », « Photo 2 — réunion »… au lieu de vraies photos (1 seule image réelle par page). Remplacer par de vraies photos (terrain, usines, salons) avec `alt` descriptif → contenu visuel + images indexables. Source : `Robert/*.html`.
- **M2 — Métas courtes :** `/transport-logistique/` (108 car.) et `/visites-usines/` (111 car.) — enrichir vers ~150.
- **M3 — og:image générique :** toutes les pages partagent `og-image.jpg`. Optionnel : image par service.
- **M4 — Pas de blog :** voir section 7 (opportunités).

---

## 5. Quick wins (< 30 min chacun)

1. **Supprimer/rediriger** `/politique-de-confidentialite/` (wp-admin, 5 min) — règle C2.
2. **Forcer HTTPS** via option LWS Optimize ou `.htaccess` (10 min) — règle C3.
3. **Raccourcir la méta description accueil** dans `inc/seo.php` (5 min) — règle I2.
4. **Raccourcir les 3 titres trop longs** dans `inc/seo.php` (10 min) — règle I5.
5. **Renseigner la date** de la politique de confidentialité (2 min) — partie de C1.

---

## 6. Données structurées à implémenter

### 6.1 — Correction `Service` → `WebPage` sur pages légales
Voir 4.6.

### 6.2 — FAQPage sur les pages services (recommandé)
Ajouter une section FAQ visible + balisage sur chaque page service. Exemple pour `/recherche-partenaires/` :
```json
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {"@type":"Question","name":"Combien coûte un accompagnement au sourcing en Pologne ?",
     "acceptedAnswer":{"@type":"Answer","text":"Chaque mission est sur devis selon la durée et le secteur. Réponse sous 24 h."}},
    {"@type":"Question","name":"Intervenez-vous dans toute la Pologne ?",
     "acceptedAnswer":{"@type":"Answer","text":"Oui : Varsovie, Poznań, Wrocław, Cracovie, Gdańsk et toutes les régions industrielles."}},
    {"@type":"Question","name":"Vérifiez-vous la fiabilité des fournisseurs ?",
     "acceptedAnswer":{"@type":"Answer","text":"Oui : solidité financière, capacités réelles, certifications et réputation avant tout engagement."}}
  ]
}
```

### 6.3 — Person schema (E-E-A-T)
Ajouter un `Person` lié au `ProfessionalService` pour incarner l'expertise :
```json
{"@type":"Person","name":"Robert Stepa","jobTitle":"Interprète et accompagnateur d'affaires franco-polonais",
 "knowsLanguage":["fr","pl"],"worksFor":{"@id":"https://robertstepa.fr/#business"}}
```

---

## 7. Opportunités mots-clés & contenu

### 7.1 — 20 mots-clés prioritaires

| # | Mot-clé | Intention | Volume estimé | Page actuelle | Action |
|---|---------|-----------|---------------|---------------|--------|
| 1 | interprète français polonais | transactionnel | élevé | `/` | Optimiser |
| 2 | traducteur franco-polonais | transactionnel | élevé | `/` | Optimiser |
| 3 | sourcing fournisseurs Pologne | transactionnel | moyen | `/recherche-partenaires/` | Optimiser |
| 4 | trouver un fournisseur en Pologne | transactionnel | moyen | `/recherche-partenaires/` | Enrichir + FAQ |
| 5 | interprète salon professionnel polonais | transactionnel | moyen | `/salons-professionnels/` | Optimiser |
| 6 | accompagnement entreprise Pologne | transactionnel | moyen | `/` | Enrichir |
| 7 | acheter tracteur occasion Pologne | transactionnel | moyen | `/transactions-franco-polonaises/` | Article + lien |
| 8 | acheter camion Pologne | transactionnel | moyen | `/transactions-franco-polonaises/` | Article + lien |
| 9 | achat matériel agricole Pologne | transactionnel | moyen | `/transactions-franco-polonaises/` | Enrichir |
| 10 | audit usine Pologne | transactionnel | faible-moyen | `/visites-usines/` | Optimiser |
| 11 | visite fournisseur Pologne | transactionnel | faible | `/visites-usines/` | Enrichir |
| 12 | interprète transport routier Pologne | transactionnel | faible | `/transport-logistique/` | Optimiser |
| 13 | assistance chauffeur bloqué Pologne | transactionnel | faible | `/transport-logistique/` | Article + lien |
| 14 | import Pologne France | informationnel | moyen | aucune | Article |
| 15 | faire affaire avec la Pologne | informationnel | moyen | aucune | Article |
| 16 | négocier avec un fournisseur polonais | informationnel | faible | aucune | Article |
| 17 | régions industrielles Pologne | informationnel | faible | aucune | Article |
| 18 | CMR lettre de voiture Pologne | informationnel | faible | aucune | Article |
| 19 | interprète b2b Pologne | transactionnel | faible | `/salons-professionnels/` | Enrichir |
| 20 | accompagnateur d'affaires Pologne | transactionnel | faible | `/` | Enrichir |

> Note : si Robert n'est pas traducteur **assermenté**, ne pas cibler « traducteur assermenté polonais » (intention différente, attente non satisfaite).

### 7.2 — 10 articles de blog à créer

| # | Titre | Mot-clé cible | Type |
|---|-------|---------------|------|
| 1 | Comment trouver un fournisseur fiable en Pologne (guide 2026) | trouver fournisseur Pologne | Guide |
| 2 | Acheter un tracteur d'occasion en Pologne : pièges et démarches | acheter tracteur Pologne | Guide transactionnel |
| 3 | Importer du matériel industriel de Pologne : douane, TVA, transport | import Pologne France | Guide |
| 4 | Les régions industrielles de Pologne : où sourcer selon son secteur | régions industrielles Pologne | Informationnel |
| 5 | Visite d'usine en Pologne : la checklist avant de signer | visite usine Pologne | Checklist |
| 6 | Contrôle routier en Pologne : que faire si votre camion est bloqué | camion bloqué Pologne | Guide |
| 7 | CMR et lettre de voiture : les documents de transport PL-FR | CMR lettre de voiture | Informationnel |
| 8 | Négocier avec un fournisseur polonais : codes culturels | négocier fournisseur polonais | Informationnel |
| 9 | Acheter un véhicule en Pologne : vérifications et sécurisation | acheter véhicule Pologne | Guide transactionnel |
| 10 | Salon professionnel en Pologne : préparer ses rendez-vous B2B | salon professionnel Pologne | Guide |

Chaque article doit pointer (maillage) vers la page service correspondante.

### 7.3 — FAQ à ajouter par page
- **Recherche partenaires :** coût ? couverture géographique ? vérification fiabilité ? (cf. 6.2)
- **Visites usines :** durée d'une visite ? interventions hors Pologne ? rapport après visite ?
- **Transport :** disponibilité en urgence ? interventions de nuit/week-end ? zones couvertes ?
- **Transactions :** types de biens ? sécurisation du paiement ? accompagnement au transport ?
- **Salons :** réservation à l'avance ? langues ? suivi après le salon ?

---

## 8. Plan d'action 30 jours

**Semaine 1 — Conformité & corrections critiques**
- J1 : Renseigner mentions légales (SIRET, adresse, hébergeur) + date politique de confidentialité → me transmettre les valeurs, je rebuild.
- J2 : Supprimer + 301 la page `/politique-de-confidentialite/` ; régler Réglages → Confidentialité.
- J3 : Forcer HTTPS + HSTS.
- J4 : Raccourcir méta accueil + 3 titres longs (`inc/seo.php`), rebuild.
- J5 : Ajouter la case de consentement RGPD au formulaire de contact, rebuild.

**Semaine 2 — Schema & international**
- Corriger schema `Service` → `WebPage` sur pages légales.
- Implémenter hreflang FR/PL + x-default (FR et PL, réciprocité).
- Ajouter Person schema + FAQPage sur les 5 pages services.

**Semaine 3 — Contenu & visuels**
- Remplacer les photos placeholder par de vraies images (alt descriptifs) sur les 5 pages services.
- Enrichir les 2 métas courtes (transport, visites).
- Rédiger les 3 premiers articles de blog (1, 2, 5).

**Semaine 4 — Contenu & suivi**
- Publier 3 articles supplémentaires (3, 6, 9).
- Mettre en place le maillage articles → pages services.
- Vérifier l'indexation dans Search Console (Site Kit) + soumettre le sitemap.
- Relancer un scan de contrôle.

---

## 9. Annexe — Données brutes

### robots.txt
```
User-agent: *
Disallow:
Sitemap: https://robertstepa.fr/sitemap_index.xml
```
Propre. Rien d'important bloqué.

### Sitemap (page-sitemap.xml) — 9 URLs
```
/  · /salons-professionnels/ · /visites-usines/ · /recherche-partenaires/
/transport-logistique/ · /transactions-franco-polonaises/ · /mentions-legales/
/politique-confidentialite/ · /politique-de-confidentialite/  <- À RETIRER (doublon)
```

### Headers HTTP (homepage)
```
HTTP/1.1 200 OK
X-Frame-Options: SAMEORIGIN (OK)
X-Content-Type-Options: nosniff (OK)
Referrer-Policy: strict-origin-when-cross-origin (OK)
Content-Encoding: gzip (OK)
Vary: Accept-Encoding (OK)
X-Cache-Status: HIT (LWS Optimize edge cache)
Manquants : Strict-Transport-Security, Content-Security-Policy, Permissions-Policy
x-powered-by : masqué (OK)
```

### Performance (curl, après purge)
| Page | TTFB | Total | Poids |
|------|------|-------|-------|
| `/` | 0,43 s | 0,63 s | 61 KB |
| `/salons-professionnels/` | 1,37 s* | 1,39 s | 40 KB |
| `/recherche-partenaires/` | 0,55 s | 0,56 s | 38 KB |
| `/mentions-legales/` | 1,17 s* | 1,17 s | 29 KB |

*\* cache MISS (page régénérée après purge) ; rapide en HIT.* Tous < 100 KB (OK). gzip actif (OK).

### Récap on-page (vérifié en ligne après v1.7.5)
| Page | Title (car.) | Méta (car.) | Canonical | H1 | Schema |
|------|------|------|-----------|-----|--------|
| `/` | 54 OK | **185 ⚠️** | OK | 1 OK | ProfessionalService, WebSite OK |
| salons | 62 OK | 131 OK | OK | 1 OK | Service, BreadcrumbList OK |
| visites | ~66 ⚠️ | 111 🟡 | OK | 1 OK | Service, BreadcrumbList OK |
| recherche | 69 ⚠️ | 136 OK | OK | 1 OK | Service, BreadcrumbList OK |
| transport | 51 OK | 108 🟡 | OK | 1 OK | Service, BreadcrumbList OK |
| transactions | ~64 ⚠️ | 118 OK | OK | 1 OK | Service, BreadcrumbList OK |
| mentions-legales | 58 OK | 156 OK | OK | 1 OK | Service ⚠️ (devrait être WebPage) |
| politique-confidentialite | 44 OK | 151 OK | OK | 1 OK | Service ⚠️ (devrait être WebPage) |
| **politique-de-confidentialite** | 52 | **vide ❌** | self ⚠️ | 1 | **aucun ❌** (doublon WP) |

### Images
- Accueil : 56 images, **0 sans alt** (OK)
- Pages services : 1 image réelle/page (le reste en placeholders « Photo X — … ») 🟡
- Pages légales : 0 image

### Maillage in-text (vérifié en ligne — v1.7.5)
```
recherche-partenaires -> visites-usines ("visite d'usine sur site")
visites-usines        -> recherche-partenaires ("sélectionner un fournisseur") + transactions ("transaction sécurisée")
salons-professionnels -> recherche-partenaires + visites-usines
transport-logistique  -> recherche-partenaires ("sous-traitants polonais")
transactions          -> visites-usines ("lors des visites sur place") + transport ("pendant le transport")
```

### Analytics / Search Console
- **GA4** : `gtag(...)` présent en ligne (OK) — via Google Site Kit.
- **Search Console** : vérifiée via le compte Google connecté à Site Kit (pas de balise meta `google-site-verification` nécessaire).
- Pas de balise `google-site-verification` dans le HTML — normal avec Site Kit.

---

*Fin de l'audit. Les éléments bloquants restants nécessitent soit une action wp-admin (doublon, HTTPS), soit des données client (mentions légales). Dis-moi quelles corrections tu veux que je prenne en charge côté thème — je les intègre dans la source statique et je rebuild.*
