<?php
/**
 * Intégration WooCommerce : fragments panier, accordéons, quantités.
 *
 * @package ptite-chipie-premium
 */

defined( 'ABSPATH' ) || exit;

/**
 * Compteur du panier mis à jour en direct (fragments AJAX WooCommerce).
 */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$count = ptc_cart_count();
	$fragments['.ptc-cart-count'] = '<span class="ptc-cart-count" aria-hidden="true">' . esc_html( $count ) . '</span>';
	return $fragments;
} );

/**
 * Onglets produit rendus en accordéons accessibles.
 * Réutilise les onglets réels (description, informations complémentaires,
 * onglets ajoutés par des extensions) : aucun contenu n'est perdu.
 */
function ptc_product_accordions() {
	$tabs = apply_filters( 'woocommerce_product_tabs', array() );
	if ( empty( $tabs ) ) {
		return;
	}
	echo '<div class="ptc-acc">';
	$first = true;
	foreach ( $tabs as $key => $tab ) {
		$panel_id = 'ptc-acc-' . sanitize_html_class( $key );
		$btn_id   = $panel_id . '-btn';
		$expanded = $first ? 'true' : 'false';
		echo '<div class="ptc-acc__item">';
		echo '<h2 class="ptc-acc__h"><button type="button" class="ptc-acc__btn" aria-expanded="' . esc_attr( $expanded ) . '" aria-controls="' . esc_attr( $panel_id ) . '" id="' . esc_attr( $btn_id ) . '">';
		echo esc_html( wp_strip_all_tags( $tab['title'] ) );
		echo '<span class="ptc-acc__icon" aria-hidden="true"></span></button></h2>';
		echo '<div class="ptc-acc__panel" id="' . esc_attr( $panel_id ) . '" role="region" aria-labelledby="' . esc_attr( $btn_id ) . '"><div class="ptc-acc__content">';
		if ( isset( $tab['callback'] ) ) {
			call_user_func( $tab['callback'], $key, $tab );
		}
		echo '</div></div></div>';
		$first = false;
	}

	// Livraison : informations réelles des CGV, en accordéon supplémentaire.
	echo '<div class="ptc-acc__item">';
	echo '<h2 class="ptc-acc__h"><button type="button" class="ptc-acc__btn" aria-expanded="false" aria-controls="ptc-acc-livraison" id="ptc-acc-livraison-btn">';
	esc_html_e( 'Livraison & retours', 'ptite-chipie-premium' );
	echo '<span class="ptc-acc__icon" aria-hidden="true"></span></button></h2>';
	echo '<div class="ptc-acc__panel" id="ptc-acc-livraison" role="region" aria-labelledby="ptc-acc-livraison-btn"><div class="ptc-acc__content">';
	echo '<p>' . esc_html__( 'Livraison en Suisse et au Liechtenstein uniquement, par Poste Suisse. Frais de port de CHF 9.00, offerts pour toute commande dès CHF 85.–.', 'ptite-chipie-premium' ) . '</p>';
	echo '<p><a href="' . esc_url( home_url( '/cgv/' ) ) . '">' . esc_html__( 'Consulter les conditions générales de vente', 'ptite-chipie-premium' ) . '</a></p>';
	echo '</div></div></div>';

	echo '</div>';
}

/**
 * Puces « points forts » : uniquement des données réelles du produit
 * (sous-catégories de « Caractéristiques » + type de peau).
 */
function ptc_product_highlights( $product ) {
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return;
	}
	$parents = array();
	foreach ( $terms as $t ) {
		$parents[ $t->term_id ] = $t;
	}
	$chips = array();
	foreach ( $terms as $t ) {
		if ( $t->parent && isset( $parents[ $t->parent ] ) && in_array( $parents[ $t->parent ]->slug, array( 'caracteristiques', 'caracteristique' ), true ) ) {
			$chips[] = $t->name;
		}
	}
	if ( empty( $chips ) ) {
		return;
	}
	echo '<ul class="ptc-highlights" aria-label="' . esc_attr__( 'Points forts du produit', 'ptite-chipie-premium' ) . '">';
	foreach ( array_slice( $chips, 0, 4 ) as $chip ) {
		echo '<li>' . esc_html( $chip ) . '</li>';
	}
	echo '</ul>';
}

/**
 * Galerie produit : images réelles du produit dans notre carrousel.
 */
function ptc_product_gallery( $product ) {
	$ids = array_merge(
		array( $product->get_image_id() ),
		$product->get_gallery_image_ids()
	);
	$ids = array_values( array_filter( array_unique( $ids ) ) );
	?>
	<div class="ptc-gallery">
		<div class="ptc-gallery__main">
			<div class="swiper">
				<div class="swiper-wrapper">
					<?php if ( empty( $ids ) ) : ?>
						<div class="swiper-slide"><?php echo wp_kses_post( wc_placeholder_img( 'woocommerce_single' ) ); ?></div>
					<?php else : ?>
						<?php foreach ( $ids as $i => $id ) : ?>
							<div class="swiper-slide">
								<?php
								echo wp_get_attachment_image( $id, 'woocommerce_single', false, array(
									'loading'       => 0 === $i ? 'eager' : 'lazy',
									'fetchpriority' => 0 === $i ? 'high' : 'auto',
								) );
								?>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( count( $ids ) > 1 ) : ?>
				<div class="ptc-gallery__nav">
					<button type="button" class="ptc-arrow ptc-gallery__prev" aria-label="<?php esc_attr_e( 'Image précédente', 'ptite-chipie-premium' ); ?>">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
					</button>
					<button type="button" class="ptc-arrow ptc-gallery__next" aria-label="<?php esc_attr_e( 'Image suivante', 'ptite-chipie-premium' ); ?>">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
					</button>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( count( $ids ) > 1 ) : ?>
			<div class="ptc-gallery__thumbs" role="tablist" aria-label="<?php esc_attr_e( 'Miniatures de la galerie', 'ptite-chipie-premium' ); ?>">
				<?php foreach ( $ids as $i => $id ) : ?>
					<button type="button" class="<?php echo 0 === $i ? 'is-active' : ''; ?>" aria-current="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Afficher l’image %d', 'ptite-chipie-premium' ), $i + 1 ) ); ?>">
						<?php echo wp_get_attachment_image( $id, 'woocommerce_gallery_thumbnail', false, array( 'loading' => 'lazy' ) ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<p class="ptc-gallery__zoom-hint"><?php esc_html_e( 'Cliquez sur l’image pour zoomer', 'ptite-chipie-premium' ); ?></p>
	</div>
	<?php
}
