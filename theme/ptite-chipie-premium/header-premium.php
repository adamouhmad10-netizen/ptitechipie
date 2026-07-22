<?php
/**
 * En-tête premium (utilisé par front-page.php et la fiche produit).
 * wp_head() est conservé : SEO (Yoast), consentement cookies, analytics
 * et extensions continuent de fonctionner.
 *
 * @package ptite-chipie-premium
 */

defined( 'ABSPATH' ) || exit;

$ptc_logo   = PTC_PREMIUM_URI . '/assets/img/logo';
$ptc_count  = ptc_cart_count();
$ptc_cats   = ptc_catmenu_items();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ptc-body' ); ?>>
<?php wp_body_open(); ?>

<a class="ptc-skip-link" href="#contenu"><?php esc_html_e( 'Aller au contenu', 'ptite-chipie-premium' ); ?></a>

<div class="ptc-announce" role="region" aria-label="<?php esc_attr_e( 'Annonce', 'ptite-chipie-premium' ); ?>"><?php echo esc_html( ptc_announcement_text() ); ?></div>

<header class="ptc-header">
	<div class="ptc-header__inner">
		<div class="ptc-header__left">
			<button type="button" class="ptc-iconbtn ptc-burger" data-ptc-open-drawer aria-expanded="false" aria-label="<?php esc_attr_e( 'Ouvrir le menu', 'ptite-chipie-premium' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
			</button>
			<button type="button" class="ptc-iconbtn ptc-header__search-desktop" data-ptc-open-search aria-expanded="false">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg>
				<span class="ptc-iconbtn__label"><?php esc_html_e( 'Rechercher', 'ptite-chipie-premium' ); ?></span>
			</button>
		</div>

		<a class="ptc-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( $ptc_logo . '/logo-ptite-chipie-black.png' ); ?>"
				srcset="<?php echo esc_url( $ptc_logo . '/logo-ptite-chipie-black.png' ); ?> 1x, <?php echo esc_url( $ptc_logo . '/logo-ptite-chipie-black@2x.png' ); ?> 2x"
				alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — savon artisanal" width="436" height="207">
		</a>

		<div class="ptc-header__right">
			<span class="ptc-lang">
				<?php
				/* Sélecteur de langue : branché sur WPML/Polylang si présents,
				   sinon indicateur FR discret et accessible (le site est en français). */
				if ( function_exists( 'pll_the_languages' ) ) {
					pll_the_languages( array( 'dropdown' => 1 ) );
				} elseif ( function_exists( 'icl_get_languages' ) ) {
					do_action( 'wpml_add_language_selector' );
				} else {
					echo '<button type="button" class="ptc-lang__current" aria-label="' . esc_attr__( 'Langue du site : français', 'ptite-chipie-premium' ) . '">FR</button>';
				}
				?>
			</span>
			<a class="ptc-iconbtn" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/mon-compte/' ) ); ?>" aria-label="<?php esc_attr_e( 'Mon compte', 'ptite-chipie-premium' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>
				<span class="ptc-iconbtn__label"><?php esc_html_e( 'Compte', 'ptite-chipie-premium' ); ?></span>
			</a>
			<button type="button" class="ptc-iconbtn ptc-burger" data-ptc-open-search aria-expanded="false" aria-label="<?php esc_attr_e( 'Rechercher', 'ptite-chipie-premium' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/></svg>
			</button>
			<a class="ptc-iconbtn" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/panier/' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( _n( 'Panier, %d article', 'Panier, %d articles', $ptc_count, 'ptite-chipie-premium' ), $ptc_count ) ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M6 7h12l1.5 13.5h-15L6 7Z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/></svg>
				<span class="ptc-cart-count" aria-hidden="true"><?php echo esc_html( $ptc_count ); ?></span>
			</a>
		</div>
	</div>
</header>

<div class="ptc-search-overlay" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Recherche de produits', 'ptite-chipie-premium' ); ?>">
	<button type="button" class="ptc-iconbtn ptc-search-overlay__close" data-ptc-close-search aria-label="<?php esc_attr_e( 'Fermer la recherche', 'ptite-chipie-premium' ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
	</button>
	<div class="ptc-search-overlay__inner">
		<?php ptc_search_form(); ?>
		<p class="ptc-search-overlay__hint"><?php esc_html_e( 'Savon, porte-savon, coffret… La recherche s’effectue dans toute la boutique.', 'ptite-chipie-premium' ); ?></p>
	</div>
</div>

<div class="ptc-drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu principal', 'ptite-chipie-premium' ); ?>">
	<button type="button" class="ptc-drawer__scrim" data-ptc-close-drawer tabindex="-1" aria-hidden="true"></button>
	<div class="ptc-drawer__panel">
		<button type="button" class="ptc-iconbtn ptc-drawer__close" data-ptc-close-drawer aria-label="<?php esc_attr_e( 'Fermer le menu', 'ptite-chipie-premium' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
		</button>
		<nav class="ptc-drawer__nav" aria-label="<?php esc_attr_e( 'Navigation principale', 'ptite-chipie-premium' ); ?>">
			<?php
			if ( has_nav_menu( 'ptc-primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'ptc-primary',
					'container'      => false,
					'items_wrap'     => '%3$s',
					'walker'         => new Walker_Nav_Menu(),
					'fallback_cb'    => false,
				) );
			} else {
				echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Accueil', 'ptite-chipie-premium' ) . '</a>';
				foreach ( $ptc_cats as $item ) {
					echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';
				}
				if ( function_exists( 'wc_get_page_permalink' ) ) {
					echo '<a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">' . esc_html__( 'Mon compte', 'ptite-chipie-premium' ) . '</a>';
				}
				echo '<a class="ptc-drawer__sub" href="' . esc_url( home_url( '/notre-philosophie/' ) ) . '">' . esc_html__( 'Notre philosophie', 'ptite-chipie-premium' ) . '</a>';
				echo '<a class="ptc-drawer__sub" href="' . esc_url( home_url( '/points-de-vente/' ) ) . '">' . esc_html__( 'Points de vente', 'ptite-chipie-premium' ) . '</a>';
				echo '<a class="ptc-drawer__sub" href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'ptite-chipie-premium' ) . '</a>';
			}
			?>
		</nav>
		<p class="ptc-drawer__meta"><?php echo esc_html( ptc_announcement_text() ); ?></p>
	</div>
</div>
