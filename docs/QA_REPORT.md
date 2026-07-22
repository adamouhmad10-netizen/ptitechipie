# Rapport de QA — Redesign P’tite Chipie

Date : 22.07.2026 · Outil : Playwright (Chromium headless) — `node tools/qa.js`
Résultat global : **54 / 54 tests OK** (exécution répétée deux fois, stable).
Détail machine-lisible : `docs/qa-results.json`.

## Tests réalisés (tous PASS)

### Accueil (1440 px)
- Aucune erreur console, aucune ressource 404, aucun ID dupliqué, un seul H1
- Pas de débordement horizontal (avant et après drag du carrousel)
- En-tête sticky au défilement
- Héro : flèche suivante, flèche précédente, navigation clavier, compteur
- Menu catégories : 5 liens réels vers `ptitechipie.ch/categorie-produit/…`
- Carrousel savons : flèche + compteur, changement de couleur de fond,
  **drag à la souris**, navigation clavier, clavier localisé (ne pilote pas
  le héro), CTA vers fiches produits réelles
- Recherche : ouverture du voile, focus dans le champ, formulaire vers la
  boutique réelle, fermeture par Échap
- Lien d’évitement en premier focus ; toutes les images ont un `alt`
- Pied de page : 4 colonnes, année dynamique

### Accueil mobile (390 px, tactile)
- Pas de débordement horizontal
- Tiroir de menu : ouverture, liens présents, fermeture par Échap
- **Swipe du carrousel savons**

### Fiche produit (1440 px et 390 px)
- Aucune erreur console, aucune 404, un seul H1, pas de débordement
- Fil d’Ariane vers pages réelles
- Prix `CHF 9.90`, prix au kilo `CHF 110.00 /kg`, stock « En stock »
- Formulaire d’achat vers la boutique réelle, ID produit réel (223)
- Quantité : boutons + / −, **limite de stock respectée (max 50)**
- Accordéons : fermé par défaut, aria-expanded, contenu INCI, clavier
- Zoom de la galerie
- Produits liés vers fiches réelles
- Mobile : barre d’achat sticky visible au défilement

### Mouvement réduit (prefers-reduced-motion)
- Autoplay du héro désactivé, contenu visible sans animation,
  contrôles restant fonctionnels

### Responsive
Captures et vérification de débordement à 1440 / 1280 / 1024 / 768 / 430 /
390 / 360 px. Captures finales : `docs/screenshots/` (accueil + produit en
desktop, tablette, mobile).

## Problèmes découverts et corrigés pendant la QA

1. **TypeError Swiper (galerie 1 image)** — `navigation: undefined`
   provoquait une erreur bloquant les inits suivantes (quantité, zoom, barre
   mobile). Correctif : configuration conditionnelle + try/catch par module.
2. **CTA du héro invisible** — `.ptc-body a { color: inherit }` prévalait
   sur `.ptc-btn--light` (texte blanc sur fond blanc). Correctif :
   spécificité des règles boutons.
3. **Cartes catégories écrasées** — `span.ptc-cat-card__media` inline
   cassait `aspect-ratio`. Correctif : `display: block`.
4. **Drag souris ignoré à vitesse lente** — `longSwipesRatio` par défaut
   (50 %) faisait rebondir les drags lents. Correctif : `0.2` + seuil 5 px.
5. **Glisser natif des images** interceptait le drag → `draggable=false` +
   `user-drag: none`.
6. **Clavier global des carrousels** — les flèches pilotaient tous les
   carrousels visibles. Correctif : gestion clavier localisée au focus.
7. **Décor chevauchant le CTA sur mobile** — décor bas-droit masqué < 700 px.
8. **SVG olivier** peu lisible (ressemblait à des ciseaux) — redessiné.
9. **Autoplay pendant les tests** — pause au survol étendue à toute la
   section héro (les contrôles sont hors du conteneur Swiper).

## Ce qui n’a pas pu être testé ici (environnement sans WordPress/PHP)

- Rendu PHP du thème enfant (lint et exécution) — le code suit les API
  standard ; **validation sur staging WordPress requise** avant production.
- Ajout au panier AJAX + fragments dans WordPress (testé uniquement le
  formulaire `add-to-cart` réel via l’aperçu).
- FiboSearch en overlay (l’aperçu utilise la recherche native).

## Accessibilité (WCAG 2.2 AA — vérifications effectuées)

Repères sémantiques, H1 unique, lien d’évitement, focus visibles, dialogues
avec piège de focus + Échap, aria-expanded sur accordéons, labels français,
`alt` sur toutes les images (vides sur images décoratives), contrastes noir
`#111` sur blanc/blanc cassé (≥ 15:1) et libellés muets `#666` (≥ 5.7:1),
cibles tactiles ≥ 44 px, mouvement réduit respecté.

## Performance

Polices locales woff2 (6 fichiers, ~135 Ko au total), preload de la seule
première image du héro, `loading="lazy"` sous la ligne de flottaison,
dimensions explicites (pas de CLS mesurable dans les captures), WebP +
JPEG de secours, JS différé (~230 Ko vendorisés Swiper+GSAP minifiés),
animations coupées hors écran et onglet inactif, aucune requête externe.

## Recommandations

- Brancher une vraie intégration newsletter (`ptc_newsletter_shortcode`).
- Ajouter des photos de galerie supplémentaires aux fiches produits (le
  carrousel de galerie et les miniatures sont prêts).
- Sur staging : audit Lighthouse complet et test de commande de bout en bout.
