<?php
/**
 * Page d'accueil premium « L'Atelier du Savon Suisse ».
 * Toutes les données produits/catégories sont dynamiques (WooCommerce).
 *
 * @package ptite-chipie-premium
 */

defined( 'ABSPATH' ) || exit;

get_header( 'premium' );

$ptc_banners = ptc_hero_banners();
$ptc_cats    = ptc_catmenu_items();
$ptc_slides  = function_exists( 'wc_get_product' ) ? ptc_soap_showcase() : array();
$ptc_cards   = function_exists( 'wc_get_product' ) ? ptc_featured_categories() : array();
$ptc_picks   = function_exists( 'wc_get_product' ) ? ptc_curated_products() : array();
$ptc_img     = PTC_PREMIUM_URI . '/assets/img';
?>

<main id="contenu">

	<section class="ptc-hero" aria-label="<?php esc_attr_e( 'À la une', 'ptite-chipie-premium' ); ?>">
		<div class="swiper">
			<div class="swiper-wrapper">
				<?php foreach ( $ptc_banners as $i => $b ) : ?>
					<div class="swiper-slide ptc-hero__slide">
						<div class="ptc-hero__media">
							<picture>
								<source type="image/webp" srcset="<?php
									$set = array( $b['webp_768'] . ' 768w', $b['webp_1280'] . ' 1280w' );
									if ( ! empty( $b['webp_2000'] ) ) { $set[] = $b['webp_2000'] . ' 2000w'; }
									echo esc_attr( implode( ', ', $set ) );
								?>" sizes="100vw">
								<img src="<?php echo esc_url( $b['jpg'] ); ?>" alt="<?php echo esc_attr( $b['alt'] ); ?>" width="<?php echo esc_attr( $b['w'] ); ?>" height="<?php echo esc_attr( $b['h'] ); ?>" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
							</picture>
						</div>
						<div class="ptc-hero__scrim" aria-hidden="true"></div>
						<div class="ptc-hero__content">
							<span class="ptc-eyebrow ptc-hero__text-anim"><?php echo esc_html( $b['eyebrow'] ); ?></span>
							<?php if ( 0 === $i ) : ?>
								<h1 class="ptc-hero__title ptc-hero__text-anim"><?php echo esc_html( $b['title'] ); ?></h1>
							<?php else : ?>
								<p class="ptc-hero__title ptc-hero__text-anim"><?php echo esc_html( $b['title'] ); ?></p>
							<?php endif; ?>
							<a class="ptc-btn ptc-btn--light ptc-hero__text-anim" href="<?php echo esc_url( $b['url'] ); ?>"><?php echo esc_html( $b['cta'] ); ?></a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="ptc-hero__controls">
			<span class="ptc-hero__counter" aria-hidden="true"><span data-current>01</span>&nbsp;/&nbsp;<?php echo esc_html( str_pad( count( $ptc_banners ), 2, '0', STR_PAD_LEFT ) ); ?></span>
			<button type="button" class="ptc-arrow ptc-hero__prev" aria-label="<?php esc_attr_e( 'Diapositive précédente', 'ptite-chipie-premium' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
			</button>
			<button type="button" class="ptc-arrow ptc-hero__next" aria-label="<?php esc_attr_e( 'Diapositive suivante', 'ptite-chipie-premium' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
			</button>
		</div>
	</section>

	<nav class="ptc-catmenu" aria-label="<?php esc_attr_e( 'Catégories de la boutique', 'ptite-chipie-premium' ); ?>">
		<ul class="ptc-catmenu__list">
			<?php foreach ( $ptc_cats as $item ) : ?>
				<li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</nav>

	<?php if ( $ptc_slides ) : ?>
	<section class="ptc-soaps" aria-label="<?php esc_attr_e( 'Découvrez nos savons', 'ptite-chipie-premium' ); ?>">
		<div class="ptc-container ptc-soaps__head">
			<h2 class="ptc-h2"><?php esc_html_e( 'Découvrez nos savons', 'ptite-chipie-premium' ); ?></h2>
			<p class="ptc-soaps__hint" aria-hidden="true"><?php esc_html_e( 'Faites glisser pour explorer →', 'ptite-chipie-premium' ); ?></p>
		</div>
		<div class="swiper">
			<div class="swiper-wrapper">
				<?php foreach ( $ptc_slides as $slide ) : ?>
					<div class="swiper-slide ptc-soaps__slide" data-color="<?php echo esc_attr( $slide['color'] ); ?>">
						<div class="ptc-soaps__word" aria-hidden="true"><span><?php echo esc_html( $slide['word'] ); ?></span></div>
						<img class="ptc-soaps__decor ptc-soaps__decor--tl" src="<?php echo esc_url( $slide['decor'] ); ?>" alt="" aria-hidden="true">
						<img class="ptc-soaps__decor ptc-soaps__decor--br" src="<?php echo esc_url( $slide['decor'] ); ?>" alt="" aria-hidden="true">
						<div>
							<img class="ptc-soaps__product" src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo esc_attr( $slide['name'] ); ?>" loading="lazy">
							<div class="ptc-soaps__panel">
								<h3 class="ptc-soaps__name"><?php echo esc_html( $slide['name'] ); ?></h3>
								<?php if ( $slide['desc'] ) : ?>
									<p class="ptc-soaps__desc"><?php echo esc_html( $slide['desc'] ); ?></p>
								<?php endif; ?>
								<a class="ptc-btn ptc-btn--ghost" href="<?php echo esc_url( $slide['url'] ); ?>"><?php esc_html_e( 'Découvrir le savon', 'ptite-chipie-premium' ); ?></a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="ptc-container ptc-soaps__footer">
			<span class="ptc-soaps__counter" aria-hidden="true"><span data-current>01</span>&nbsp;/&nbsp;<?php echo esc_html( str_pad( count( $ptc_slides ), 2, '0', STR_PAD_LEFT ) ); ?></span>
			<div class="ptc-soaps__nav">
				<button type="button" class="ptc-arrow ptc-soaps__prev" aria-label="<?php esc_attr_e( 'Savon précédent', 'ptite-chipie-premium' ); ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
				</button>
				<button type="button" class="ptc-arrow ptc-soaps__next" aria-label="<?php esc_attr_e( 'Savon suivant', 'ptite-chipie-premium' ); ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
				</button>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $ptc_cards ) : ?>
	<section class="ptc-section" aria-label="<?php esc_attr_e( 'Catégories en vedette', 'ptite-chipie-premium' ); ?>">
		<div class="ptc-container">
			<span class="ptc-eyebrow ptc-reveal"><?php esc_html_e( 'La boutique', 'ptite-chipie-premium' ); ?></span>
			<h2 class="ptc-h2 ptc-reveal"><?php esc_html_e( 'Explorer l’univers P’tite Chipie', 'ptite-chipie-premium' ); ?></h2>
			<div class="ptc-cats__grid">
				<?php foreach ( $ptc_cards as $card ) : ?>
					<a class="ptc-cat-card <?php echo $card['wide'] ? 'ptc-cat-card--wide' : ''; ?> ptc-reveal" href="<?php echo esc_url( $card['url'] ); ?>">
						<span class="ptc-cat-card__media"><img src="<?php echo esc_url( $card['image'] ); ?>" alt="" loading="lazy"></span>
						<span class="ptc-cat-card__body"><span class="ptc-cat-card__name"><?php echo esc_html( $card['name'] ); ?></span><span class="ptc-cat-card__cta"><?php esc_html_e( 'Découvrir', 'ptite-chipie-premium' ); ?></span></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="ptc-story ptc-section" aria-label="<?php esc_attr_e( 'Notre histoire', 'ptite-chipie-premium' ); ?>">
		<div class="ptc-container">
			<div class="ptc-story__grid">
				<div>
					<span class="ptc-eyebrow ptc-reveal"><?php esc_html_e( 'Notre philosophie', 'ptite-chipie-premium' ); ?></span>
					<h2 class="ptc-h2 ptc-reveal"><?php esc_html_e( 'Une savonnerie née d’une passion', 'ptite-chipie-premium' ); ?></h2>
					<div class="ptc-story__text ptc-story__text--cols ptc-reveal">
						<?php
						/* Texte long existant : contenu réel de la page
						   « Notre philosophie », préservé intégralement.
						   Modifiable via le filtre ptc_story_content. */
						$story = apply_filters( 'ptc_story_content', '' );
						if ( $story ) {
							echo wp_kses_post( $story );
						} else {
							?>
							<p><?php esc_html_e( 'Depuis toujours, j’accorde une grande importance à mon cadre de vie, que ce soit à travers ma relation avec la nature, mon interaction avec l’environnement, ou les produits que j’utilise et consomme quotidiennement. Si la mondialisation a permis à de nombreux pays de se développer et de nous offrir une multitude de produits et services, cela n’a pas été sans conséquences. Pour y remédier, je crois qu’il est essentiel de revenir à des principes fondamentaux : adopter des gestes responsables et privilégier les produits naturels, de saison et locaux.', 'ptite-chipie-premium' ); ?></p>
							<p><?php esc_html_e( 'Il y a un peu plus d’une décennie, j’ai pris conscience que les cosmétiques que j’utilisais au quotidien contenaient des ingrédients nocifs : des graisses de mauvaise qualité, des perturbateurs endocriniens, des conservateurs et des dérivés de la pétrochimie. Dans cette optique, j’ai commencé à chercher des alternatives.', 'ptite-chipie-premium' ); ?></p>
							<p><?php esc_html_e( 'Après de nombreuses recherches, lectures et essais – plus ou moins fructueux –, j’ai finalement élaboré mes premiers savons en 2014. Ce qui n’était au départ qu’un test pour mon usage personnel est rapidement devenu un cadeau pour mes proches, puis un produit répondant pleinement à mes exigences. En 2015, j’ai décidé de participer aux marchés locaux afin d’échanger avec vous, de recueillir vos idées et de mieux comprendre vos besoins.', 'ptite-chipie-premium' ); ?></p>
							<p><?php esc_html_e( 'Les lois sur les cosmétiques ont évolué au fil des ans, renforçant les exigences de sécurité et de transparence pour les consommateurs. Tous les Dossiers d’Information Produit (DIP) sont disponibles pour chaque recette, garantissant un accès total aux informations sur la composition, la sécurité et l’éthique de chaque formule.', 'ptite-chipie-premium' ); ?></p>
							<?php
						}
						?>
					</div>
					<blockquote class="ptc-story__quote ptc-reveal">
						<?php esc_html_e( '« Chaque ingrédient est sélectionné avec soin, chaque formule est testée pour sa qualité, chaque produit est préparé avec la plus grande attention. »', 'ptite-chipie-premium' ); ?>
						<cite><?php esc_html_e( 'Notre philosophie — P’tite Chipie', 'ptite-chipie-premium' ); ?></cite>
					</blockquote>
					<p class="ptc-story__more ptc-reveal"><a class="ptc-link" href="<?php echo esc_url( home_url( '/notre-philosophie/' ) ); ?>"><?php esc_html_e( 'Lire notre philosophie', 'ptite-chipie-premium' ); ?></a></p>
				</div>
				<figure class="ptc-story__media ptc-reveal">
					<picture>
						<source type="image/webp" srcset="<?php echo esc_attr( $ptc_img . '/banners/story-lavande-600.webp 600w, ' . $ptc_img . '/banners/story-lavande-900.webp 900w' ); ?>" sizes="(max-width: 900px) 90vw, 40vw">
						<img src="<?php echo esc_url( $ptc_img . '/banners/story-lavande-900.jpg' ); ?>" alt="<?php esc_attr_e( 'Savon Lavande P’tite Chipie surmonté de fleurs de lavande séchées', 'ptite-chipie-premium' ); ?>" width="800" height="800" loading="lazy">
					</picture>
					<figcaption><?php esc_html_e( 'Savon artisanal — fleurs de lavande', 'ptite-chipie-premium' ); ?></figcaption>
				</figure>
			</div>
		</div>
	</section>

	<?php if ( $ptc_picks ) : ?>
	<section class="ptc-section" aria-label="<?php esc_attr_e( 'Nos essentiels', 'ptite-chipie-premium' ); ?>">
		<div class="ptc-container">
			<div class="ptc-products__head ptc-reveal">
				<div>
					<span class="ptc-eyebrow"><?php esc_html_e( 'Sélection de l’atelier', 'ptite-chipie-premium' ); ?></span>
					<h2 class="ptc-h2"><?php esc_html_e( 'Nos essentiels', 'ptite-chipie-premium' ); ?></h2>
				</div>
				<a class="ptc-link" href="<?php echo esc_url( ptc_category_url( 'savon' ) ); ?>"><?php esc_html_e( 'Tous les savons', 'ptite-chipie-premium' ); ?></a>
			</div>
			<div class="ptc-products__grid">
				<?php foreach ( $ptc_picks as $product ) { ptc_product_card( $product ); } ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="ptc-craft" aria-label="<?php esc_attr_e( 'Notre savoir-faire', 'ptite-chipie-premium' ); ?>">
		<div class="ptc-craft__media">
			<picture>
				<source type="image/webp" srcset="<?php echo esc_attr( $ptc_img . '/banners/hero-atelier-flatlay-1280.webp 1280w, ' . $ptc_img . '/banners/hero-atelier-flatlay-2000.webp 2000w' ); ?>" sizes="100vw">
				<img src="<?php echo esc_url( $ptc_img . '/banners/hero-atelier-flatlay-1280.jpg' ); ?>" alt="" loading="lazy" width="1280" height="850">
			</picture>
		</div>
		<div class="ptc-container ptc-craft__inner">
			<span class="ptc-eyebrow ptc-reveal"><?php esc_html_e( 'L’atelier', 'ptite-chipie-premium' ); ?></span>
			<h2 class="ptc-h2 ptc-reveal"><?php esc_html_e( 'Saponifiés à froid, en petites séries', 'ptite-chipie-premium' ); ?></h2>
			<p class="ptc-lead ptc-reveal ptc-lead--oncraft"><?php esc_html_e( 'Des savons surgras imaginés, fabriqués et emballés dans notre atelier, à partir d’ingrédients choisis avec exigence.', 'ptite-chipie-premium' ); ?></p>
			<ul class="ptc-craft__values">
				<li class="ptc-reveal"><strong><?php esc_html_e( 'Fabrication artisanale', 'ptite-chipie-premium' ); ?></strong><span><?php esc_html_e( 'Chaque savon est préparé à la main, en petites séries.', 'ptite-chipie-premium' ); ?></span></li>
				<li class="ptc-reveal"><strong><?php esc_html_e( 'Saponification à froid', 'ptite-chipie-premium' ); ?></strong><span><?php esc_html_e( 'Un procédé doux qui conserve la glycérine naturelle.', 'ptite-chipie-premium' ); ?></span></li>
				<li class="ptc-reveal"><strong><?php esc_html_e( 'Ingrédients bio*', 'ptite-chipie-premium' ); ?></strong><span><?php esc_html_e( '*Huiles issues de l’agriculture biologique.', 'ptite-chipie-premium' ); ?></span></li>
				<li class="ptc-reveal"><strong><?php esc_html_e( 'Sans huile de palme', 'ptite-chipie-premium' ); ?></strong><span><?php esc_html_e( 'Des savons surgras suisses, sans huile de palme.', 'ptite-chipie-premium' ); ?></span></li>
			</ul>
		</div>
	</section>

	<section class="ptc-newsletter ptc-section" aria-label="<?php esc_attr_e( 'Les nouvelles de l’atelier', 'ptite-chipie-premium' ); ?>">
		<div class="ptc-container ptc-newsletter__inner">
			<span class="ptc-eyebrow ptc-reveal"><?php esc_html_e( 'Restons en contact', 'ptite-chipie-premium' ); ?></span>
			<h2 class="ptc-h2 ptc-reveal"><?php esc_html_e( 'Les nouvelles de l’atelier', 'ptite-chipie-premium' ); ?></h2>
			<p class="ptc-lead ptc-reveal ptc-lead--center"><?php esc_html_e( 'Nouveautés, conseils et prochaines dates de marché : suivez la savonnerie sur les réseaux, ou écrivez-nous directement.', 'ptite-chipie-premium' ); ?></p>
			<div class="ptc-reveal"><?php ptc_newsletter_block(); ?></div>
		</div>
	</section>

</main>

<?php get_footer( 'premium' ); ?>
