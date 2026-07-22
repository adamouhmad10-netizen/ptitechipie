<?php
/**
 * Fiche produit premium — remplace le gabarit WooCommerce.
 * Toutes les données (prix, prix/kg, stock, quantités, panier) proviennent
 * des API WooCommerce : rien n'est codé en dur.
 *
 * @package ptite-chipie-premium
 */

defined( 'ABSPATH' ) || exit;

get_header( 'premium' );

while ( have_posts() ) :
	the_post();
	global $product;
	if ( ! $product instanceof WC_Product ) {
		$product = wc_get_product( get_the_ID() );
	}
	$short = $product->get_short_description();
	$cats  = wc_get_product_category_list( $product->get_id(), ' — ' );
	?>

<main id="contenu">
	<div class="ptc-container">

		<?php
		// Fil d'Ariane WooCommerce (structure et liens réels préservés).
		woocommerce_breadcrumb( array(
			'delimiter'   => '',
			'wrap_before' => '<nav class="ptc-breadcrumb woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Fil d’Ariane', 'ptite-chipie-premium' ) . '">',
			'wrap_after'  => '</nav>',
			'before'      => '<span class="ptc-breadcrumb__item">',
			'after'       => '</span>',
		) );
		?>

		<article <?php wc_product_class( 'ptc-product', $product ); ?>>

			<?php ptc_product_gallery( $product ); ?>

			<div class="ptc-summary">
				<?php if ( $cats ) : ?>
					<span class="ptc-summary__cat"><?php echo wp_kses_post( wp_strip_all_tags( $cats ) ); ?></span>
				<?php endif; ?>

				<h1 class="ptc-h1"><?php the_title(); ?></h1>

				<?php if ( $short ) : ?>
					<div class="ptc-summary__short"><?php echo wp_kses_post( wpautop( $short ) ); ?></div>
				<?php endif; ?>

				<?php
				// Prix dynamique — inclut le prix au kilo si l'extension
				// d'unité de mesure est active (suffixe /kg existant).
				?>
				<p class="ptc-summary__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>

				<?php
				// Statut de stock dynamique.
				$availability = $product->get_availability();
				if ( ! empty( $availability['availability'] ) ) :
					?>
					<p class="ptc-summary__stock <?php echo 'out-of-stock' === $availability['class'] ? 'is-out' : ''; ?>">
						<?php echo esc_html( $availability['availability'] ); ?>
					</p>
				<?php elseif ( $product->is_in_stock() ) : ?>
					<p class="ptc-summary__stock"><?php esc_html_e( 'En stock', 'ptite-chipie-premium' ); ?></p>
				<?php endif; ?>

				<?php
				// Formulaire d'ajout au panier natif WooCommerce :
				// quantités, limites de stock, variations, nonce et
				// comportement AJAX existants sont préservés.
				woocommerce_template_single_add_to_cart();

				// Notices boutique existantes (ajout au panier, erreurs…).
				if ( function_exists( 'wc_print_notices' ) && ! is_ajax() ) {
					wc_print_notices();
				}
				?>

				<div class="ptc-summary__notice">
					<span><?php echo esc_html( ptc_announcement_text() ); ?></span>
				</div>

				<?php ptc_product_highlights( $product ); ?>

				<?php ptc_product_accordions(); ?>
			</div>
		</article>
	</div>

	<?php
	// Produits liés réels (moteur de suggestion WooCommerce).
	$related_ids = wc_get_related_products( $product->get_id(), 4 );
	if ( $related_ids ) :
		?>
		<section class="ptc-related ptc-section" aria-label="<?php esc_attr_e( 'Vous aimerez aussi', 'ptite-chipie-premium' ); ?>">
			<div class="ptc-container">
				<div class="ptc-products__head">
					<h2 class="ptc-h2"><?php esc_html_e( 'Vous aimerez aussi', 'ptite-chipie-premium' ); ?></h2>
					<a class="ptc-link" href="<?php echo esc_url( ptc_category_url( 'savon' ) ); ?>"><?php esc_html_e( 'Tous les savons', 'ptite-chipie-premium' ); ?></a>
				</div>
				<div class="ptc-products__grid">
					<?php
					foreach ( $related_ids as $rid ) {
						$rp = wc_get_product( $rid );
						if ( $rp ) {
							ptc_product_card( $rp );
						}
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
	// Barre d'achat mobile : réutilise le vrai bouton du formulaire.
	if ( $product->is_in_stock() ) :
		?>
		<div class="ptc-stickybuy" aria-hidden="true">
			<span class="ptc-stickybuy__price"><?php echo wp_kses_post( wc_price( wc_get_price_to_display( $product ) ) ); ?></span>
			<button type="button" class="ptc-btn" data-ptc-proxy-add><?php echo esc_html( $product->single_add_to_cart_text() ); ?></button>
		</div>
	<?php endif; ?>

<?php endwhile; ?>

<?php get_footer( 'premium' ); ?>
