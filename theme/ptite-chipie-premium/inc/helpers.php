<?php
/**
 * Aides du thème : données dynamiques (produits, catégories, bannières).
 * Aucun prix, stock ou identifiant n'est codé en dur : tout provient de
 * WooCommerce ; les listes ci-dessous ne contiennent que des slugs éditoriaux
 * (sélection artistique), vérifiés à l'exécution.
 *
 * @package ptite-chipie-premium
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bandeau d'annonce (texte actuel du site, modifiable par filtre).
 */
function ptc_announcement_text() {
	return apply_filters( 'ptc_announcement_text', __( 'Livraison offerte dès CHF 85.–', 'ptite-chipie-premium' ) );
}

/**
 * Bannières du héro : images réelles du site, optimisées localement.
 * Remplaçables par filtre (ex. images de la médiathèque).
 */
function ptc_hero_banners() {
	$img = PTC_PREMIUM_URI . '/assets/img/banners';

	$banners = array(
		array(
			'eyebrow'   => __( 'P’tite Chipie — savon artisanal', 'ptite-chipie-premium' ),
			'title'     => __( 'Savons artisanaux suisses', 'ptite-chipie-premium' ),
			'cta'       => __( 'Découvrir les savons', 'ptite-chipie-premium' ),
			'url'       => ptc_category_url( 'savon' ),
			'alt'       => __( 'Savon surgras P’tite Chipie utilisé entre les mains, sous l’eau', 'ptite-chipie-premium' ),
			'jpg'       => $img . '/hero-lavage-mains-1280.jpg',
			'webp_768'  => $img . '/hero-lavage-mains-768.webp',
			'webp_1280' => $img . '/hero-lavage-mains-1280.webp',
			'webp_2000' => '',
			'w'         => 1280,
			'h'         => 363,
		),
		array(
			'eyebrow'   => __( 'Surgras & saponifiés à froid', 'ptite-chipie-premium' ),
			'title'     => __( 'Naturellement essentiels', 'ptite-chipie-premium' ),
			'cta'       => __( 'Voir la collection', 'ptite-chipie-premium' ),
			'url'       => ptc_category_url( 'savon' ),
			'alt'       => __( 'Savons artisanaux en forme de flocon, de cœur et de sourire', 'ptite-chipie-premium' ),
			'jpg'       => $img . '/hero-savons-coeur-1280.jpg',
			'webp_768'  => $img . '/hero-savons-coeur-768.webp',
			'webp_1280' => $img . '/hero-savons-coeur-1280.webp',
			'webp_2000' => $img . '/hero-savons-coeur-2000.webp',
			'w'         => 1280,
			'h'         => 850,
		),
		array(
			'eyebrow'   => __( 'Pour toute la famille', 'ptite-chipie-premium' ),
			'title'     => __( 'Fabriqués avec soin', 'ptite-chipie-premium' ),
			'cta'       => __( 'Offrir un coffret', 'ptite-chipie-premium' ),
			'url'       => ptc_category_url( 'coffrets-bons-cadeaux' ),
			'alt'       => __( 'Bulles de savon dans des mains d’enfant', 'ptite-chipie-premium' ),
			'jpg'       => $img . '/hero-bulles-savon-1280.jpg',
			'webp_768'  => $img . '/hero-bulles-savon-768.webp',
			'webp_1280' => $img . '/hero-bulles-savon-1280.webp',
			'webp_2000' => '',
			'w'         => 1280,
			'h'         => 363,
		),
	);

	return apply_filters( 'ptc_hero_banners', $banners );
}

/**
 * URL réelle d'une catégorie produit à partir de son slug (dynamique).
 */
function ptc_category_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( $term && ! is_wp_error( $term ) ) {
		$link = get_term_link( $term );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return home_url( '/' );
}

/**
 * Menu catégories sous le héro : menu WP « ptc-catmenu » si défini,
 * sinon les catégories réelles de la boutique.
 */
function ptc_catmenu_items() {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['ptc-catmenu'] ) ) {
		$items = wp_get_nav_menu_items( $locations['ptc-catmenu'] );
		if ( $items ) {
			$out = array();
			foreach ( $items as $item ) {
				$out[] = array( 'label' => $item->title, 'url' => $item->url );
			}
			return $out;
		}
	}

	$defaults = array( 'savon', 'accessoires', 'naturmel', 'coffrets-bons-cadeaux', 'promotion' );
	$out      = array();
	foreach ( $defaults as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$out[] = array( 'label' => $term->name, 'url' => get_term_link( $term ) );
		}
	}
	return $out;
}

/**
 * Carrousel savons : sélection éditoriale (slugs vérifiés), données dynamiques.
 * Un produit manquant, non publié ou en rupture est simplement ignoré.
 */
function ptc_soap_showcase() {
	$img    = PTC_PREMIUM_URI . '/assets/img/soaps';
	$decor  = PTC_PREMIUM_URI . '/assets/img/decor';
	$config = array(
		'savon-alep-dici-40' => array(
			'word'  => 'Olive',
			'color' => '#afae94',
			'decor' => $decor . '/olive.svg',
			'image' => $img . '/savon-alep-dici-40-cutout.webp',
		),
		'savon-lune-de-miel-reconvilier-mielsuisse-savonsurgras' => array(
			'word'  => 'Miel',
			'color' => '#d8c5a0',
			'decor' => $decor . '/miel.svg',
			'image' => $img . '/savon-lune-de-miel-cutout.webp',
		),
		'savon-lavande' => array(
			'word'  => 'Lavande',
			'color' => '#c2c4ce',
			'decor' => $decor . '/lavande.svg',
			'image' => $img . '/savon-lavande-cutout.webp',
		),
		'savon-sel-rose-de-lhimalaya-2' => array(
			'word'  => 'Minéral',
			'color' => '#d7bfb5',
			'decor' => $decor . '/sel.svg',
			'image' => $img . '/savon-sel-rose-himalaya-cutout.webp',
		),
		'savon-tea-tree' => array(
			'word'  => 'Tea Tree',
			'color' => '#a9bcaa',
			'decor' => $decor . '/teatree.svg',
			'image' => $img . '/savon-tea-tree-cutout.webp',
		),
		'savon-seventies' => array(
			'word'  => 'Patchouli',
			'color' => '#c0a28e',
			'decor' => $decor . '/patchouli.svg',
			'image' => $img . '/savon-the-seventies-cutout.webp',
		),
	);

	$slides = array();
	foreach ( apply_filters( 'ptc_soap_showcase_config', $config ) as $slug => $meta ) {
		$post = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $post || 'publish' !== $post->post_status ) {
			continue;
		}
		$product = wc_get_product( $post->ID );
		if ( ! $product || ! $product->is_in_stock() ) {
			continue;
		}
		$slides[] = array(
			'name'  => $product->get_name(),
			'desc'  => wp_strip_all_tags( $product->get_short_description() ),
			'url'   => get_permalink( $product->get_id() ),
			'word'  => $meta['word'],
			'color' => $meta['color'],
			'decor' => $meta['decor'],
			'image' => $meta['image'],
		);
		if ( count( $slides ) >= 6 ) {
			break;
		}
	}
	return $slides;
}

/**
 * Sélection « Nos essentiels » : slugs éditoriaux, données WooCommerce.
 */
function ptc_curated_products() {
	$slugs = apply_filters( 'ptc_curated_product_slugs', array(
		'savon-grenade',
		'savon-pain-depices',
		'savon-framboise-2',
		'savon-a-raser-vetiver',
	) );

	$products = array();
	foreach ( $slugs as $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $post || 'publish' !== $post->post_status ) {
			continue;
		}
		$product = wc_get_product( $post->ID );
		if ( $product ) {
			$products[] = $product;
		}
	}
	return $products;
}

/**
 * Catégories en vedette (images locales optimisées en secours des vignettes).
 */
function ptc_featured_categories() {
	$img  = PTC_PREMIUM_URI . '/assets/img/categories';
	$defs = array(
		array( 'slug' => 'savon', 'wide' => true, 'fallback' => PTC_PREMIUM_URI . '/assets/img/banners/hero-savons-coeur-1280.jpg' ),
		array( 'slug' => 'porte-savon', 'wide' => false, 'fallback' => $img . '/cat-porte-savons-900.webp' ),
		array( 'slug' => 'accessoires', 'wide' => false, 'fallback' => $img . '/cat-accessoires-900.webp' ),
		array( 'slug' => 'naturmel', 'wide' => false, 'fallback' => $img . '/cat-naturmel-900.webp' ),
		array( 'slug' => 'bons-cadeaux', 'wide' => false, 'fallback' => $img . '/cat-coffrets-900.webp' ),
	);

	$cards = array();
	foreach ( $defs as $def ) {
		$term = get_term_by( 'slug', $def['slug'], 'product_cat' );
		if ( ! $term || is_wp_error( $term ) ) {
			continue;
		}
		$thumb_id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
		$image    = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'large' ) : '';
		$cards[]  = array(
			'name'  => $term->name,
			'url'   => get_term_link( $term ),
			'image' => $image ? $image : $def['fallback'],
			'wide'  => $def['wide'],
		);
	}
	return $cards;
}

/**
 * Nombre d'articles du panier (0 si WooCommerce indisponible).
 */
function ptc_cart_count() {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/**
 * Formulaire de recherche produits : FiboSearch si actif, sinon recherche
 * WooCommerce native.
 */
function ptc_search_form() {
	if ( shortcode_exists( 'fibosearch' ) ) {
		echo do_shortcode( '[fibosearch]' );
		return;
	}
	?>
	<form class="ptc-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="ptc-sr-only" for="ptc-search-input"><?php esc_html_e( 'Rechercher des produits', 'ptite-chipie-premium' ); ?></label>
		<input id="ptc-search-input" type="search" name="s" placeholder="<?php esc_attr_e( 'Rechercher un savon…', 'ptite-chipie-premium' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" autocomplete="off" required>
		<input type="hidden" name="post_type" value="product">
		<button type="submit" class="ptc-iconbtn" aria-label="<?php esc_attr_e( 'Lancer la recherche', 'ptite-chipie-premium' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg>
		</button>
	</form>
	<?php
}

/**
 * Bloc newsletter : shortcode réel si configuré (option/filtre), sinon
 * liens réels (réseaux + contact). Aucun faux état de succès.
 */
function ptc_newsletter_block() {
	$shortcode = apply_filters( 'ptc_newsletter_shortcode', get_option( 'ptc_newsletter_shortcode', '' ) );
	if ( $shortcode && shortcode_exists( trim( $shortcode, '[] ' ) ) ) {
		echo do_shortcode( $shortcode );
		return;
	}
	?>
	<div class="ptc-newsletter__social">
		<a class="ptc-link" href="https://www.instagram.com/ptitechipie_savonnerie/" rel="noopener">Instagram</a>
		<a class="ptc-link" href="https://www.facebook.com/Ptite-Chipie-Les-savons-487684641408718/" rel="noopener">Facebook</a>
		<a class="ptc-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Nous écrire', 'ptite-chipie-premium' ); ?></a>
	</div>
	<?php
}

/**
 * Carte produit réutilisable (accueil + produits liés).
 */
function ptc_product_card( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$cats  = wc_get_product_category_list( $product->get_id() );
	$image = $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) );
	?>
	<article class="ptc-product-card ptc-reveal">
		<?php if ( $product->is_on_sale() ) : ?>
			<span class="ptc-product-card__badge"><?php esc_html_e( 'Promo', 'ptite-chipie-premium' ); ?></span>
		<?php endif; ?>
		<div class="ptc-product-card__media"><?php echo wp_kses_post( $image ); ?></div>
		<a class="ptc-product-card__link" href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">
			<?php if ( $cats ) : ?>
				<span class="ptc-product-card__cat"><?php echo wp_kses_post( wp_strip_all_tags( $cats ) ); ?></span>
			<?php endif; ?>
			<h3 class="ptc-product-card__name"><?php echo esc_html( $product->get_name() ); ?></h3>
		</a>
		<span class="ptc-product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
		<?php if ( ! $product->is_in_stock() ) : ?>
			<span class="ptc-product-card__stock"><?php esc_html_e( 'Rupture de stock', 'ptite-chipie-premium' ); ?></span>
		<?php endif; ?>
	</article>
	<?php
}
