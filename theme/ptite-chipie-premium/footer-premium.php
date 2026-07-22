<?php
/**
 * Pied de page premium — quatre colonnes, liens réels du site.
 *
 * @package ptite-chipie-premium
 */

defined( 'ABSPATH' ) || exit;

$ptc_logo = PTC_PREMIUM_URI . '/assets/img/logo';
$ptc_pay  = PTC_PREMIUM_URI . '/assets/img/pay';
$ptc_cats = ptc_catmenu_items();
?>

<footer class="ptc-footer">
	<div class="ptc-container">
		<div class="ptc-footer__grid">
			<div class="ptc-footer__brand">
				<img src="<?php echo esc_url( $ptc_logo . '/logo-ptite-chipie-white.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — savon artisanal" width="360" height="171" loading="lazy">
				<p><?php esc_html_e( 'Savons surgras artisanaux suisses, saponifiés à froid, sans huile de palme.', 'ptite-chipie-premium' ); ?></p>
				<div class="ptc-footer__social">
					<a href="https://www.instagram.com/ptitechipie_savonnerie/" aria-label="Instagram P’tite Chipie" rel="noopener">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg>
					</a>
					<a href="https://www.facebook.com/Ptite-Chipie-Les-savons-487684641408718/" aria-label="Facebook P’tite Chipie" rel="noopener">
						<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5h1.3V4.9c-.2 0-1-.1-1.9-.1-1.9 0-3.2 1.1-3.2 3.3V11H9v3h2.3v7h2.2Z"/></svg>
					</a>
				</div>
			</div>

			<nav aria-label="<?php esc_attr_e( 'La boutique', 'ptite-chipie-premium' ); ?>">
				<h2 class="ptc-footer__title"><?php esc_html_e( 'La boutique', 'ptite-chipie-premium' ); ?></h2>
				<ul>
					<?php foreach ( $ptc_cats as $item ) : ?>
						<li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<nav aria-label="<?php esc_attr_e( 'Informations', 'ptite-chipie-premium' ); ?>">
				<h2 class="ptc-footer__title"><?php esc_html_e( 'Informations', 'ptite-chipie-premium' ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/notre-philosophie/' ) ); ?>"><?php esc_html_e( 'Notre philosophie', 'ptite-chipie-premium' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/points-de-vente/' ) ); ?>"><?php esc_html_e( 'Points de vente', 'ptite-chipie-premium' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/retrouvez-toutes-les-infos-pratiques-sur-les-savons-surgras-ptite-chipie/' ) ); ?>"><?php esc_html_e( 'Info & Actualités', 'ptite-chipie-premium' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'ptite-chipie-premium' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/cgv/' ) ); ?>"><?php esc_html_e( 'Conditions générales', 'ptite-chipie-premium' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/impressum/' ) ); ?>"><?php esc_html_e( 'Impressum', 'ptite-chipie-premium' ); ?></a></li>
				</ul>
			</nav>

			<div>
				<h2 class="ptc-footer__title"><?php esc_html_e( 'L’atelier', 'ptite-chipie-premium' ); ?></h2>
				<address>
					<span><?php esc_html_e( 'Horaires : lu – je : sur demande', 'ptite-chipie-premium' ); ?><br><?php esc_html_e( 've – sa – di : fermé', 'ptite-chipie-premium' ); ?></span>
					<span><?php esc_html_e( 'Livraison en Suisse et au Liechtenstein par Poste Suisse — offerte dès CHF 85.–', 'ptite-chipie-premium' ); ?></span>
					<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
						<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Mon compte', 'ptite-chipie-premium' ); ?></a>
						<a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Mon panier', 'ptite-chipie-premium' ); ?></a>
					<?php endif; ?>
				</address>
			</div>
		</div>

		<div class="ptc-footer__bottom">
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?> — <?php esc_html_e( 'Tous droits réservés', 'ptite-chipie-premium' ); ?></span>
			<div class="ptc-footer__legal">
				<a href="<?php echo esc_url( home_url( '/cgv/' ) ); ?>">CGV</a>
				<a href="<?php echo esc_url( home_url( '/impressum/' ) ); ?>">Impressum</a>
			</div>
			<div class="ptc-footer__pay" aria-label="<?php esc_attr_e( 'Moyens de paiement acceptés', 'ptite-chipie-premium' ); ?>">
				<img src="<?php echo esc_url( $ptc_pay . '/visa.svg' ); ?>" alt="Visa" height="22" width="34" loading="lazy">
				<img src="<?php echo esc_url( $ptc_pay . '/mastercard.svg' ); ?>" alt="Mastercard" height="22" width="34" loading="lazy">
				<span class="ptc-footer__pay-label">TWINT</span>
				<span class="ptc-footer__pay-label"><?php esc_html_e( 'Virement', 'ptite-chipie-premium' ); ?></span>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
