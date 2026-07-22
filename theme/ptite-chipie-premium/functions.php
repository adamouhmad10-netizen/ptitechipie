<?php
/**
 * P'tite Chipie Premium — thème enfant Divi.
 * Redesign premium de l'accueil et de la fiche produit.
 *
 * @package ptite-chipie-premium
 */

defined( 'ABSPATH' ) || exit;

define( 'PTC_PREMIUM_VERSION', '1.0.0' );
define( 'PTC_PREMIUM_DIR', get_stylesheet_directory() );
define( 'PTC_PREMIUM_URI', get_stylesheet_directory_uri() );

require_once PTC_PREMIUM_DIR . '/inc/helpers.php';
require_once PTC_PREMIUM_DIR . '/inc/woocommerce.php';

/**
 * Les pages redessinées : accueil + fiche produit.
 * Le reste du site conserve les gabarits Divi existants.
 */
function ptc_is_premium_template() {
	return is_front_page() || is_product();
}

/* ------------------------------------------------------------ assets */
add_action( 'wp_enqueue_scripts', function () {
	// Feuille de style parent Divi (nécessaire au reste du site).
	wp_enqueue_style( 'divi-parent', get_template_directory_uri() . '/style.css', array(), PTC_PREMIUM_VERSION );

	if ( ! ptc_is_premium_template() ) {
		return;
	}

	$assets = PTC_PREMIUM_URI . '/assets';

	wp_enqueue_style( 'ptc-fonts', $assets . '/css/fonts.css', array(), PTC_PREMIUM_VERSION );
	wp_enqueue_style( 'ptc-swiper', $assets . '/css/swiper-bundle.min.css', array(), '11.2.6' );
	wp_enqueue_style( 'ptc-premium', $assets . '/css/premium.css', array( 'ptc-fonts', 'ptc-swiper' ), PTC_PREMIUM_VERSION );
	wp_enqueue_style( 'ptc-wp-woo', $assets . '/css/wp-woo.css', array( 'ptc-premium' ), PTC_PREMIUM_VERSION );

	wp_enqueue_script( 'ptc-swiper', $assets . '/js/vendor/swiper-bundle.min.js', array(), '11.2.6', true );
	wp_enqueue_script( 'ptc-gsap', $assets . '/js/vendor/gsap.min.js', array(), '3.12.7', true );
	wp_enqueue_script( 'ptc-premium', $assets . '/js/premium.js', array( 'ptc-swiper', 'ptc-gsap' ), PTC_PREMIUM_VERSION, true );
	wp_enqueue_script( 'ptc-wp-woo', $assets . '/js/wp-woo.js', array( 'ptc-premium' ), PTC_PREMIUM_VERSION, true );

	// Préchargement de la première image du héro uniquement.
	if ( is_front_page() ) {
		add_action( 'wp_head', 'ptc_preload_hero_image', 2 );
	}
}, 20 );

function ptc_preload_hero_image() {
	$banners = ptc_hero_banners();
	if ( ! empty( $banners[0]['webp_1280'] ) ) {
		printf(
			'<link rel="preload" as="image" href="%s" type="image/webp">' . "\n",
			esc_url( $banners[0]['webp_1280'] )
		);
	}
}

/* Sur nos gabarits, neutraliser l'en-tête/pied Divi (nous fournissons les nôtres). */
add_action( 'template_redirect', function () {
	if ( ! ptc_is_premium_template() ) {
		return;
	}
	// Masque le header/footer construits par le Theme Builder Divi sur ces pages.
	add_filter( 'et_builder_get_template_settings', '__return_empty_array', 99 );
} );

/* ------------------------------------------------- support & réglages */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'woocommerce' );
	load_child_theme_textdomain( 'ptite-chipie-premium', PTC_PREMIUM_DIR . '/languages' );

	register_nav_menus( array(
		'ptc-primary'  => __( 'Navigation premium (tiroir mobile)', 'ptite-chipie-premium' ),
		'ptc-catmenu'  => __( 'Menu catégories sous le héro', 'ptite-chipie-premium' ),
	) );
} );
