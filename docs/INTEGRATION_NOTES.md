# Notes d’intégration WordPress / WooCommerce

## Contexte

Le dossier client fourni ne contient **aucun code source WordPress
déployable** (uniquement des exports HTML statiques et des photos). Le site
réel tourne sur **WordPress + Divi + WooCommerce** (détecté dans l’export :
`et_pb_*`, gabarits Divi Theme Builder, WooCommerce, Yoast, WP Rocket,
CookieYes, FiboSearch, extension de prix à l’unité `/kg`).

Le livrable de production est donc un **thème enfant Divi**
(`theme/ptite-chipie-premium/`) qui ne redessine que l’accueil et la fiche
produit ; tout le reste du site (boutique, panier, commande, compte, pages
légales) continue d’utiliser Divi et les gabarits actuels.

## Ce que le thème enfant fait

- `front-page.php` remplace la page d’accueil (priorité de la hiérarchie de
  gabarits WordPress sur la page Divi).
- `woocommerce/single-product.php` remplace la fiche produit (mécanisme de
  surcharge officiel WooCommerce).
- `header-premium.php` / `footer-premium.php` fournissent l’en-tête et le
  pied de page premium **sur ces deux gabarits uniquement** ; `wp_head()` et
  `wp_footer()` sont conservés : Yoast (titres, schémas, canoniques),
  CookieYes (bannière cookies), WP Rocket, analytics et tout autre plugin
  continuent de fonctionner.
- Données 100 % dynamiques : prix (`$product->get_price_html()`, inclut le
  suffixe `/kg` de l’extension d’unité), stock (`get_availability()`),
  quantités (formulaire natif `woocommerce_template_single_add_to_cart()`
  avec limites de stock et nonce), compteur panier (fragments AJAX via
  `woocommerce_add_to_cart_fragments`), catégories (`get_term_link`),
  produits liés (`wc_get_related_products`), onglets produit rendus en
  accordéons (`woocommerce_product_tabs` — aucun contenu perdu).
- Recherche : shortcode FiboSearch si l’extension est active, sinon
  formulaire natif `?s=…&post_type=product`.
- Sélecteur de langue : Polylang/WPML si présents, sinon indicateur FR.

## Ce que le thème enfant ne touche pas

- Cœur WordPress / WooCommerce / extensions : aucun fichier modifié.
- URL publiques, identifiants produits, contenus : inchangés.
- Panier, commande, paiement, compte : gabarits actuels conservés.
- Consentement cookies (CookieYes) : intact (chargé par `wp_head`).

## Points de vérification après activation (staging conseillé)

1. Accueil : héro, menu catégories, carrousel savons (6 produits en stock),
   catégories, texte long, essentiels, savoir-faire, pied de page.
2. Fiche `produit/savon-alep-dici-40/` : prix + `/kg`, stock, quantité
   (min/max), **ajout au panier**, notices, accordéons, produits liés,
   fil d’Ariane.
3. Panier : compteur de l’en-tête mis à jour sans rechargement
   (fragments AJAX).
4. Recherche : résultats réels (FiboSearch).
5. SEO : titres et méta Yoast inchangés, schémas produit présents
   (Yoast + WooCommerce les génèrent — le thème n’en ajoute pas en double).
6. Purge du cache WP Rocket après chaque modification.

## Sélections éditoriales (à ajuster librement)

- Carrousel savons : slugs dans `ptc_soap_showcase()` (filtre
  `ptc_soap_showcase_config`). Un produit supprimé ou en rupture est
  automatiquement ignoré. Pour changer un savon : ajouter le slug + fournir
  un détourage local (voir `tools/process_images.py`).
- « Nos essentiels » : filtre `ptc_curated_product_slugs`.
- Bannières du héro : filtre `ptc_hero_banners` (possibilité de passer sur
  des images de la médiathèque).
- Texte long : filtre `ptc_story_content`.
- Newsletter : option/filtre `ptc_newsletter_shortcode` (ex. MailPoet).
  Sans intégration, liens réels (réseaux + contact) — aucun faux formulaire.

## Aperçu local (`preview/`)

L’aperçu réplique les deux gabarits avec les mêmes CSS/JS et des données
réelles relevées le 22.07.2026 via l’API publique WooCommerce Store
(`/wp-json/wc/store/v1/products`). Les liens, la recherche et l’ajout au
panier pointent vers la **vraie boutique**. L’aperçu n’est pas destiné à la
production : c’est un banc d’essai design/QA. Prix et stocks affichés dans
l’aperçu sont des instantanés ; sur WordPress ils sont dynamiques.

## Limitations connues

- Le thème n’a pas pu être exécuté localement (pas d’installation WordPress
  ni de PHP dans l’environnement de travail) : validation finale à faire sur
  staging. Le code suit les API standard WordPress/WooCommerce et est
  entièrement échappé (esc_html/esc_url/wp_kses_post).
- Si le site utilise un « thème enfant Divi » existant avec des
  personnalisations, les migrer dans `ptite-chipie-premium` avant activation
  (aucun thème enfant n’était visible dans l’export fourni).
- La désactivation de l’en-tête/pied Divi Theme Builder sur les deux
  gabarits repose sur le filtre `et_builder_get_template_settings` ; selon la
  version de Divi, il peut être nécessaire d’exclure l’accueil et les fiches
  produit dans Divi → Theme Builder (réglage d’exclusion par page).
