# P’tite Chipie — Redesign premium « L’Atelier du Savon Suisse »

Redesign complet de la **page d’accueil** et de la **fiche produit** de
[ptitechipie.ch](https://ptitechipie.ch/), dans une direction noir & blanc
éditoriale et artisanale, avec un carrousel de savons horizontal signature.

## Vue d’ensemble

| Élément | Détail |
| --- | --- |
| Plateforme e-commerce détectée | **WordPress + WooCommerce** (thème **Divi**) |
| Extensions détectées sur le site | Yoast SEO, WP Rocket, CookieYes, FiboSearch (recherche AJAX), extension de prix à l’unité (`/kg`), WooCommerce Blocks |
| Méthode d’intégration | **Thème enfant Divi** `theme/ptite-chipie-premium/` (livrable de production) |
| Aperçu local testable | `preview/` (mêmes CSS/JS, données réelles de la boutique, liens réels) |
| Librairies front | Swiper 11.2.6, GSAP 3.12.7 (hébergées localement), polices locales (Cormorant Garamond + Manrope) |
| Traitement d’images | 100 % local (Python + Pillow) — voir `docs/LOCAL_IMAGE_PROCESSING.md` |

> **Important** — le dossier client ne contenait que des exports HTML statiques
> et des photos : il n’y a **pas d’installation WordPress locale** dans ce
> dépôt. Le thème enfant est prêt à être installé sur le site réel (ou une
> copie de staging) ; l’aperçu local permet de tester le design et les
> interactions sans WordPress. Voir `docs/INTEGRATION_NOTES.md`.

## Structure du dépôt

```
ptitechipie-redesign/
├── theme/ptite-chipie-premium/   ← thème enfant Divi (production)
│   ├── style.css                 ← en-tête du thème enfant (Template: Divi)
│   ├── functions.php             ← enqueues + supports
│   ├── header-premium.php        ← en-tête premium (wp_head conservé)
│   ├── footer-premium.php        ← pied de page 4 colonnes (wp_footer conservé)
│   ├── front-page.php            ← page d’accueil
│   ├── woocommerce/single-product.php ← fiche produit
│   ├── inc/helpers.php           ← données dynamiques (produits, catégories…)
│   ├── inc/woocommerce.php       ← fragments panier, accordéons, galerie
│   └── assets/                   ← css, js, polices, images optimisées
├── preview/                      ← aperçu local (index + fiche Alep)
├── tools/
│   ├── process_images.py         ← pipeline local d’images (Pillow)
│   └── qa.js                     ← tests automatisés + captures (Playwright)
└── docs/                         ← documentation + captures d’écran
```

## Lancer l’aperçu local

```bash
cd ptitechipie-redesign
python3 -m http.server 8000
# puis ouvrir :
#   http://localhost:8000/preview/                              (accueil)
#   http://localhost:8000/preview/produit-savon-alep-dici-40.html (fiche produit)
```

L’aperçu utilise des **données réelles** de la boutique (noms, prix, stock
relevés via l’API publique WooCommerce Store) et des **liens réels** : la
recherche interroge la vraie boutique, le bouton « Ajouter au panier » ajoute
réellement le produit 223 au panier de ptitechipie.ch (paramètre
`add-to-cart` natif WooCommerce).

## Tests automatisés

```bash
npm install          # installe playwright-core (navigateur Chromium requis)
node tools/qa.js     # 54 vérifications + captures dans docs/screenshots/
```

Résultat actuel : **54 / 54 tests OK** (voir `docs/QA_REPORT.md`).

## Retraiter les images

```bash
python3 tools/process_images.py
```

Le script lit les photos originales du dossier client et régénère logo
transparent, détourages de savons, bannières et vignettes optimisées
(PNG / WebP / JPEG). Aucun service externe n’est utilisé.

## Installation sur WordPress (production)

1. Sauvegarder le site (fichiers + base de données) et de préférence passer
   par un environnement de **staging**.
2. Copier `theme/ptite-chipie-premium/` dans `wp-content/themes/`.
3. Dans **Apparence → Thèmes**, activer « P’tite Chipie Premium »
   (thème enfant de Divi : Divi doit rester installé).
4. Vérifier que la page d’accueil est bien configurée dans
   **Réglages → Lecture** (page statique) — le gabarit `front-page.php`
   prend automatiquement le dessus.
5. Vider le cache **WP Rocket** (Réglages → WP Rocket → Vider le cache),
   ainsi que tout cache serveur/CDN.
6. Contrôler : accueil, fiche `produit/savon-alep-dici-40/`, ajout au panier,
   panier, commande, recherche, compte client.

### Retour arrière (rollback)

Réactiver le thème précédent (Divi) dans **Apparence → Thèmes**, puis vider
le cache. Le thème enfant ne modifie ni la base de données, ni les URL, ni
les contenus : le retour arrière est immédiat.

### Réglages optionnels

- **Newsletter** : renseigner l’option `ptc_newsletter_shortcode` (ou le
  filtre du même nom) avec le shortcode d’une vraie extension newsletter
  (MailPoet, etc.). Sans intégration configurée, la section affiche des
  liens réels (Instagram, Facebook, contact) — aucun faux formulaire.
- **Menus** : deux emplacements optionnels `ptc-primary` (tiroir mobile) et
  `ptc-catmenu` (menu sous le héro). Sans menu défini, les catégories
  réelles de la boutique sont utilisées automatiquement.
- **Texte long de l’accueil** : filtre `ptc_story_content` pour remplacer le
  texte par un contenu administrable.

## Politique « aucun service d’IA externe »

- Higgsfield n’a **pas** été utilisé.
- Aucun service externe de génération ou retouche d’images/vidéos n’a été
  appelé.
- Aucune image du client n’a été téléversée vers un service tiers.
- Tout le traitement visuel (logo transparent, détourages, redimensionnements,
  conversions WebP) a été réalisé **localement** avec Python/Pillow.

## Documentation

- `docs/DESIGN_DECISIONS.md` — choix de design et justification
- `docs/ASSET_MANIFEST.md` — inventaire des assets générés
- `docs/LOCAL_IMAGE_PROCESSING.md` — pipeline d’images local détaillé
- `docs/QA_REPORT.md` — rapport de tests complet
- `docs/INTEGRATION_NOTES.md` — intégration WordPress/WooCommerce pas à pas
