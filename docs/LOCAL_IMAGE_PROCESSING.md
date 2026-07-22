# Traitement local des images

**Outil : Python 3 + Pillow 11.3 (script `tools/process_images.py`). Aucun
service externe, aucune IA générative, aucun téléversement d’images client.**

## Logo

| | |
| --- | --- |
| Source | `logo_01 (1).jpg` (872 × 423, lettrage noir sur fond blanc) |
| Méthode | alpha = inverse de la luminance (préserve contre-formes et anticrénelage, aucun halo), recolorisation noir `#111111`, recadrage automatique |
| Sorties | `assets/img/logo/logo-ptite-chipie-black.png` (436 × 207), `…@2x.png` (872 × 415), `….webp` (lossless), `logo-ptite-chipie-white.png` (variante pied de page) |
| Vérification | contrôle visuel sur blanc, blanc cassé `#F7F6F2`, gris clair `#ECECE8` et noir — aucun halo, contre-formes intactes |
| Corrections manuelles | aucune nécessaire |

## Détourages savons (carrousel + cartes produits)

Méthode commune : **remplissage par diffusion avec hystérésis** depuis les
bords de l’image — graines = pixels de bord quasi blancs (min RGB ≥ 242),
croissance sur pixels clairs peu saturés (valeur ≥ 205, chroma ≤ 16, ce qui
absorbe les ombres portées neutres sans toucher aux zones claires internes
du produit) ; érosion 1 px + flou gaussien 1,1 px du masque (bords nets sans
halo) ; recadrage avec marge 3 %. Forme, couleur, gravure, texture,
étiquette kraft et proportions du produit sont intégralement préservées.

| Source (dossier client) | Sorties (`assets/img/soaps|products/`) | Dimensions | Utilisation |
| --- | --- | --- | --- |
| `Savon-Alep-dici-40-1.png` | `savon-alep-dici-40-cutout.{png,webp}` + `-520` | 900 × 780 | carrousel savons |
| `Savon-Lune-de-Miel-600x600.png` | `savon-lune-de-miel-cutout…` | 588 × 510 | carrousel + liés |
| `Savon-surgras-Lavande-600x600.png` | `savon-lavande-cutout…` | 587 × 484 | carrousel + liés |
| `Savon-artisanal-au-sel-de-lHimalaya-1.png` | `savon-sel-rose-himalaya-cutout…` | 900 × 721 | carrousel + liés |
| `Savon-surgras-Tea-Tree-600x600.png` | `savon-tea-tree-cutout…` | 593 × 503 | carrousel + liés |
| `Savon-The-Seventies-au-patchouli-600x600.png` | `savon-the-seventies-cutout…` | 552 × 510 | carrousel savons |
| `Savon-surgras-Grenade-600x600.png` | `savon-grenade-600.{png,webp}` | 600 × 497 | « Nos essentiels » |
| `Savon-Pain-depices-600x600.png` | `savon-pain-depices-600…` | 600 × 509 | « Nos essentiels » |
| `Savon-artisanal-Framboise-1-600x600.png` | `savon-framboise-600…` | 575 × 488 | « Nos essentiels » |
| `Savon-a-raser-Vetiver.png` | `savon-a-raser-vetiver-600…` | 600 × 517 | « Nos essentiels » |

Contrôle qualité : planche-contact des six détourages composités sur les
fonds colorés du carrousel — aucun halo, aucune amputation du produit,
étiquettes et gravures intactes. Aucune retouche Photoshop nécessaire.

## Image de la fiche produit

| | |
| --- | --- |
| Source | `Savon-Alep-dici-40-1.png` (photo studio originale conservée, non détourée) |
| Sorties | `savon-alep-dici-40-original-{1080,600}.{webp,jpg}` (qualité 86, JPEG progressif) |
| Utilisation | galerie de la fiche produit (aperçu) — sur WordPress, la galerie utilise la médiathèque du produit |

## Bannières du héro et images éditoriales

| Source (site actuel / export) | Sorties (`assets/img/banners/`) | Utilisation |
| --- | --- | --- |
| `banner03.jpg` (1920 × 544) | `hero-lavage-mains-{1280,768}.{webp,jpg}` | héro slide 1 |
| `PtiteChipie_-34-scaled.jpeg` (2560 × 1700) | `hero-savons-coeur-{2000,1280,768}…` | héro slide 2 + carte « Les savons » |
| `kelly-sikkema-…-unsplash.png` (1920 × 544, image utilisée par le site) | `hero-bulles-savon-{1280,768}…` | héro slide 3 |
| `PtiteChipie_-87-scaled.jpeg` (2560 × 1700) | `hero-atelier-flatlay-{2000,1280,768}…` | section savoir-faire |
| `Lavande-fleurs-ae.jpg` (800 × 800) | `story-lavande-{900,600}…` | section histoire |

Redimensionnements Lanczos, WebP qualité 82–84 + JPEG progressif de secours.

## Vignettes catégories

Images réelles des tuiles de l’accueil actuel (`Picture3.png`,
`Design-sans-titre{11,17,18,19,20}.png`) → `assets/img/categories/cat-*-900.{webp,jpg}`
(≤ 900 px, qualité 84). Sur WordPress, la vignette définie dans la
catégorie WooCommerce est prioritaire ; ces fichiers servent de secours.

## Icônes de paiement

`visa.svg`, `mastercard.svg`, `maestro.svg`, `amex.svg` copiés depuis les
assets existants du site (export). TWINT et Virement affichés en libellés
texte (aucun pictogramme inventé). Moyens de paiement vérifiés dans les CGV.
