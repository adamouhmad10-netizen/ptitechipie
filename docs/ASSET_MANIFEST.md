# Inventaire des assets

Tous les assets sont hébergés dans le thème
(`theme/ptite-chipie-premium/assets/`). Aucune ressource externe n’est
chargée à l’exécution.

## CSS (`assets/css/`)

| Fichier | Rôle |
| --- | --- |
| `fonts.css` | déclarations @font-face des polices locales |
| `swiper-bundle.min.css` | styles Swiper 11.2.6 (copie locale) |
| `premium.css` | design system + tous les composants du redesign |
| `wp-woo.css` | adaptation du balisage natif WooCommerce (WordPress uniquement) |

## JavaScript (`assets/js/`)

| Fichier | Rôle |
| --- | --- |
| `vendor/swiper-bundle.min.js` | Swiper 11.2.6 (copie locale, licence MIT) |
| `vendor/gsap.min.js` | GSAP 3.12.7 (copie locale, licence GreenSock standard) |
| `premium.js` | interactions : en-tête sticky, recherche, tiroir, héro, carrousel savons, accordéons, galerie/zoom, quantités, barre mobile, révélations, mouvement réduit |
| `wp-woo.js` | boutons ± sur la quantité native WooCommerce, anti double-soumission, relais barre mobile (WordPress uniquement) |

## Polices (`assets/fonts/`) — hébergées localement

| Fichier | Famille / usage |
| --- | --- |
| `cormorant-garamond-var-latin{,-ext}.woff2` | titres (variable 400–700) |
| `cormorant-garamond-italic-latin{,-ext}.woff2` | italiques (citations) |
| `manrope-var-latin{,-ext}.woff2` | texte / interface (variable 200–800) |

## Images (`assets/img/`)

- `logo/` : logo transparent noir (1x, 2x, webp) + variante blanche.
- `banners/` : 4 visuels réels du site en 768/1280/2000 px, WebP + JPEG.
- `soaps/` : détourages des 6 savons du carrousel (PNG + WebP, master ≤ 900 px
  et 520 px) + photo originale Alep optimisée pour la fiche produit.
- `products/` : détourages des 4 produits « Nos essentiels » (600 px).
- `categories/` : vignettes réelles des catégories (≤ 900 px).
- `decor/` : 6 SVG d’ingrédients dessinés sur mesure (olive, miel, lavande,
  sel, tea tree, patchouli) — traits fins, aucun asset tiers.
- `pay/` : icônes de paiement existantes du site (SVG).

## Provenance et licences

- Photos produits, bannières, logo : **assets du client** (dossier fourni +
  export du site actuel). Aucune image n’a quitté la machine.
- `kelly-sikkema-…` : photo Unsplash déjà utilisée par le site actuel
  (licence Unsplash).
- Swiper (MIT), GSAP (licence GreenSock standard, usage gratuit),
  Cormorant Garamond & Manrope (SIL Open Font License).
