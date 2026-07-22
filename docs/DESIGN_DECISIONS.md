# Décisions de design — « L’Atelier du Savon Suisse »

## Direction générale

Inspiration : la clarté éditoriale de savonnerie-neptune.ch (noir & blanc,
espace blanc, hiérarchie typographique) — **sans copie** de leur logo, de
leurs images, de leurs textes ni de leurs mesures exactes. L’interface est
construite avec l’identité, les produits et les photos de P’tite Chipie.

## Couleurs

Interface principalement **noir & blanc** (jetons dans `premium.css`) :
`#111111`, `#FFFFFF`, `#F7F6F2`, `#ECECE8`, `#666666`,
`rgba(17,17,17,0.16)`.

Seul le **carrousel savons** utilise des fonds colorés désaturés, déduits de
la couleur réelle de chaque savon :

| Savon (produit réel) | Fond | Justification |
| --- | --- | --- |
| Savon Alep d’Ici 40 % | `#afae94` olive éteint | huile d’olive/laurier (composition réelle) |
| Savon Lune de Miel | `#d8c5a0` beige miel | miel (nom + photo du produit) |
| Savon Lavande | `#c2c4ce` gris-lavande | savon bleu-gris à la lavande |
| Savon Sel rose de l’Himalaya | `#d7bfb5` rose minéral | sel rose (nom + photo) |
| Savon Tea Tree | `#a9bcaa` vert éteint | feuillage tea tree, savon charbon foncé |
| Savon The Seventies | `#c0a28e` terracotta éteint | patchouli (photo du produit au patchouli) |

## Typographie

- **Cormorant Garamond** (variable, 400–700) : titres éditoriaux, prix.
- **Manrope** (variable, 200–800) : texte courant, interface, majuscules
  espacées pour la navigation et les micro-libellés.
- `clamp()` pour une typographie fluide ; corps ≥ 16 px sur mobile.
- Polices **hébergées localement** (woff2, sous-ensembles latin + latin-ext
  pour « œ », etc.) : pas de requête Google Fonts (performance + LPD suisse).

## Logo

Le logo original (`logo_01 (1).jpg`, lettrage noir sur fond blanc) a été
converti localement en PNG transparent par **alpha = inverse de la
luminance** : les contre-formes des lettres sont préservées, aucun halo
blanc, lettrage et proportions strictement identiques. Une variante blanche
(mêmes formes) est générée pour le pied de page noir. Le logo n’a pas été
redessiné.

## En-tête

Bandeau d’annonce noir avec le texte réel « Livraison offerte dès
CHF 85.– » (présent sur le site actuel). En-tête blanc : recherche (voile
plein écran, recherche réelle de produits), logo centré, sélecteur de langue
FR (indicateur discret, branché sur Polylang/WPML si installés — le site est
uniquement en français aujourd’hui, aucun faux lien de langue), compte
client, panier avec compteur dynamique (fragments WooCommerce). Sticky avec
réduction de hauteur au défilement.

## Héro

Le client souhaitait conserver les bannières existantes : les trois slides
utilisent uniquement des **images déjà présentes sur le site**
(`banner03.jpg`, `PtiteChipie_-34-scaled.jpeg`, photo « bulles de savon »
utilisée par le site). Crossfade doux + très léger Ken Burns (échelle 1 →
1.035), textes en fondu montant, flèches, compteur 01 / 03, navigation
clavier, pause au survol / au focus / onglet inactif, désactivation de
l’autoplay en mouvement réduit. Textes concis validés par le contenu du
site (« Savons artisanaux suisses », « Surgras & saponifiés à froid », …).

## Menu sous le héro

Libellés et URL réels de la navigation actuelle : Savon, Accessoires,
Natur’Mel, Coffrets & bons cadeaux, Promotions. Défilement horizontal
accessible sur mobile avec dégradé indiquant la suite.

## Carrousel savons horizontal (signature)

Inspiré de la vidéo de référence type Pinterest : un carrousel **draggable
horizontalement** (Swiper) — la page, elle, défile normalement à la
verticale, aucun scroll hijacking. Six savons réels et vérifiés (en stock au
moment de la sélection). Chaque slide : détourage réel du savon (traitement
local), grand mot éditorial en arrière-plan (révélation par masque),
décorations SVG d’ingrédients **vérifiés par la composition réelle**
(olivier/laurier, miel, lavande, sel, tea tree, patchouli), fond coloré
désaturé animé en fondu, rotation d’entrée ≤ 3,5°, compteur 01 / 06, CTA
« Découvrir le savon » vers la fiche réelle. Pas d’ajout au panier dans
cette section. GSAP anime les couches à vitesses légèrement différentes ;
en mouvement réduit, transitions d’opacité courtes uniquement.

## Catégories en vedette

Grille asymétrique (carte large « Les savons » + cartes standard) avec
images, noms et URL réels des catégories. Zoom léger au survol, lien
« Découvrir » accessible.

## Texte long / histoire

Le site actuel n’a **pas de texte long sur la page d’accueil** (contenu en
images) ; le texte de marque vit sur « Notre philosophie ». Décision : la
section « Une savonnerie née d’une passion » reprend **verbatim** les
paragraphes clés de cette page (préservés intégralement, avec lien « Lire
notre philosophie »), présentés en deux colonnes avec citation en exergue et
photo réelle (savon Lavande aux fleurs). Le filtre `ptc_story_content`
permet d’administrer ce texte.

## Nos essentiels

Sélection éditoriale (pas de « best sellers » : aucune donnée de ventes
disponible) de quatre produits réels — Grenade, Pain d’épices, Framboise,
Savon à raser Vétiver — prix et promotions dynamiques via
`$product->get_price_html()`.

## Savoir-faire

« Saponifiés à froid, en petites séries » sur photo réelle de l’atelier
(flat-lay ingrédients). Quatre valeurs, toutes vérifiées sur le site
actuel : fabrication artisanale (sous-titre du logo), saponification à froid
(fiche Alep), ingrédients bio* (mention « *Issu de l’agriculture
biologique » des fiches), sans huile de palme (méta-description du site).
Aucune certification inventée.

## Newsletter

Aucune intégration newsletter détectée sur le site actuel. Pour ne créer
**aucune fausse fonctionnalité**, la section « Les nouvelles de l’atelier »
affiche des liens réels (Instagram, Facebook, contact) tant qu’aucun
shortcode n’est configuré via `ptc_newsletter_shortcode`. La validation
e-mail française est prête dans `premium.js` dès qu’un vrai formulaire est
branché.

## Pied de page

Quatre colonnes : marque (logo blanc + description vérifiée + réseaux),
boutique (catégories réelles), informations (liens réels du pied de page
actuel : philosophie, points de vente, infos, contact, CGV, impressum),
atelier (horaires réels, livraison réelle CGV, compte, panier). Bas de
page : année dynamique, CGV/Impressum, moyens de paiement réels des CGV
(carte de crédit → icônes Visa/Mastercard existantes du site, TWINT,
virement).

## Fiche produit

Grille 58 / 42, galerie sticky sur fond `#F7F6F2` avec zoom, données 100 %
dynamiques (prix + prix/kg de l’extension d’unité, stock, quantités avec
limites de stock, formulaire natif WooCommerce). Accordéons accessibles
construits à partir des **onglets réels** du produit (aucune information
perdue) ; le doublon d’intitulé anglais « Soap for the whole body » de la
fiche actuelle est remplacé par le seul titre français. Accordéon
« Livraison & retours » basé sur les CGV réelles. Puces « points forts »
générées depuis les caractéristiques réelles du produit. Produits liés via
le moteur WooCommerce. Barre d’achat sticky mobile reliée au vrai bouton.
