<?php
/**
 * WooCommerce integration: layout wrappers and live cart updates.
 *
 * @package toyshop
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

// Use the theme's own wrappers, breadcrumb and sidebar instead of WooCommerce's defaults.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

// archive-product.php puts these in its own toolbar.
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

/**
 * Widget area under the shop filters (e.g. WooCommerce attribute filters).
 */
function toyshop_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Shop sidebar', 'toyshop' ),
			'id'            => 'shop-sidebar',
			'before_widget' => '<div class="card mb-2 rounded-3 side-cards-width"><div class="card-body %2$s">',
			'after_widget'  => '</div></div>',
			'before_title'  => '<h2 class="h6 card-title font-weight-bold mb-2 title">',
			'after_title'   => '</h2><div class="border-custom mb-3"></div>',
		)
	);
}
add_action( 'widgets_init', 'toyshop_widgets_init' );

/**
 * Opening wrapper for single product pages (shop archive has its own layout).
 */
function toyshop_wc_wrapper_start() {
	toyshop_breadcrumb();
	echo '<div class="max toyshop-wc">';
}
add_action( 'woocommerce_before_main_content', 'toyshop_wc_wrapper_start', 10 );

/**
 * Closing wrapper.
 */
function toyshop_wc_wrapper_end() {
	echo '</div>';
}
add_action( 'woocommerce_after_main_content', 'toyshop_wc_wrapper_end', 10 );

/**
 * The "Home > Shop" bar from the static pages, fed by WooCommerce's breadcrumb.
 */
function toyshop_breadcrumb() {
	echo '<div class="h6 pb-2 mb-4 mt-5 pagi"><div class="d-flex justify-content-between max"><div class="ps-2">';
	woocommerce_breadcrumb(
		array(
			'delimiter'   => ' <span>&gt;</span> ',
			'wrap_before' => '<nav class="woocommerce-breadcrumb" id="pages">',
			'wrap_after'  => '</nav>',
			'home'        => __( 'Home', 'toyshop' ),
		)
	);
	echo '</div></div></div><div class="border mb-5"></div>';
}

/**
 * Keep the header/side-cart counters in sync after AJAX add-to-cart.
 * WooCommerce swaps each selector below for the returned markup.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function toyshop_cart_fragments( $fragments ) {
	$count = toyshop_cart_count();

	ob_start();
	toyshop_cart_count_html();
	$fragments['.toyshop-cart-count'] = ob_get_clean();

	ob_start();
	toyshop_cart_total_html();
	$fragments['.toyshop-cart-total'] = ob_get_clean();

	ob_start();
	echo '<span class="toyshop-cart-items-label">' . esc_html( sprintf( _n( '%d item', '%d items', $count, 'toyshop' ), $count ) ) . '</span>';
	$fragments['.toyshop-cart-items-label'] = ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'toyshop_cart_fragments' );

/**
 * 12 products per page, 4 per row — matches the static shop grid.
 */
add_filter( 'loop_shop_per_page', fn() => 12 );
add_filter( 'loop_shop_columns', fn() => 4 );

/**
 * Five star icons for a rating, as in product.html (full, half and empty stars).
 *
 * @param float $rating Average rating 0–5.
 */
function toyshop_star_icons( $rating ) {
	echo '<span class="toyshop-stars" role="img" aria-label="' . esc_attr( sprintf( __( 'Rated %s out of 5', 'toyshop' ), number_format_i18n( $rating, 2 ) ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		if ( $rating >= $i ) {
			$icon = 'fa-solid fa-star';
		} elseif ( $rating >= $i - 0.5 ) {
			$icon = 'fa-solid fa-star-half-stroke';
		} else {
			$icon = 'fa-regular fa-star';
		}
		echo '<i class="text-star ' . esc_attr( $icon ) . '" aria-hidden="true"></i>';
	}
	echo '</span>';
}

// The single product template shows related products in its own slider.
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );

/**
 * "Explore Related Set" slider from product.html, filled with WooCommerce related products.
 * Swiper is set up by assets/js/swiper.js (.swiper_popular), hover effects by filtering.js.
 *
 * @param WC_Product $product Current product.
 */
function toyshop_related_products( $product ) {
	$ids = wc_get_related_products( $product->get_id(), 8 );
	if ( ! $ids ) {
		return;
	}
	$related = array_filter( array_map( 'wc_get_product', $ids ), fn( $p ) => $p && $p->is_visible() );
	if ( ! $related ) {
		return;
	}
	?>
	<div class="container-fluid" id="related-toys">
		<div class="max position-relative stacked-centering h-100 container-category">
			<div class="swiper-button-prev popular-prev-arrow cat-prev swipe-arrow" data-display="btn-none" tabindex="0"
				role="button" aria-label="<?php esc_attr_e( 'Previous', 'toyshop' ); ?>" style="transform: translateX(-30px); opacity: 0;">
				<i class="fa-solid fa-arrow-left-long"></i>
			</div>
			<div class="swiper-button-next cat-after popular-after-arrow swipe-arrow" data-display="btn-none" tabindex="0"
				role="button" aria-label="<?php esc_attr_e( 'Next', 'toyshop' ); ?>" style="transform: translateX(30px); opacity: 0;">
				<i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
			</div>
			<div class="container-fluid p-0">
				<div class="description-category stacked-centering mt-5 mb-5">
					<h2 class="desc-title text-dark"><?php esc_html_e( 'Explore Related Set', 'toyshop' ); ?></h2>
					<span class="text-dark"><?php esc_html_e( 'More toys kids love from the same collection.', 'toyshop' ); ?></span>
				</div>
				<div class="container-fluid w-100 position-relative p-0 mb-5">
					<div class="swiper_popular swiper">
						<div class="swiper-wrapper category-slide">
							<?php foreach ( $related as $item ) : ?>
								<?php toyshop_slider_card( $item ); ?>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
}

/**
 * One slider card (the "swiper-slide inToys" card from product.html / home.html).
 *
 * @param WC_Product $item       Product.
 * @param string     $wrap_class Classes of the outer element: a swiper slide by default,
 *                               grid column classes for the home page's Hot Deal grid.
 */
function toyshop_slider_card( $item, $wrap_class = 'swiper-slide' ) {
	$link    = get_permalink( $item->get_id() );
	$cats    = get_the_terms( $item->get_id(), 'product_cat' );
	$cat     = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->name : '';
	$ajax    = $item->is_purchasable() && $item->is_in_stock() && $item->supports( 'ajax_add_to_cart' );
	?>
	<div class="<?php echo esc_attr( $wrap_class ); ?>" data-filter="products">
		<div class="card h-100 p-0 toyshop-slider-card" id="shop-hover">
			<ul class="p-0 position-absolute" data-filter="pop-up">
				<div class="card-pop-column">
					<li class="round filter-round icon eye" data-filter="compare" style="transform: translateY(10px); opacity: 0;">
						<div class="icon-tooltip-col"><?php esc_html_e( 'View', 'toyshop' ); ?></div>
						<a href="<?php echo esc_url( $link ); ?>" class="round-pop hover-icon-primary" aria-label="<?php esc_attr_e( 'View product', 'toyshop' ); ?>"><i class="fa-regular fa-eye fa-sm"></i></a>
					</li>
					<li class="round filter-round icon eye" data-filter="eye" style="transform: translateY(10px); opacity: 0;">
						<div class="icon-tooltip-col"><?php esc_html_e( 'Like', 'toyshop' ); ?></div>
						<?php // Placeholder until a wishlist plugin is chosen. ?>
						<div class="round-pop hover-icon-primary"><i class="far fa-heart fa-lg"></i></div>
					</li>
				</div>
			</ul>

			<a href="<?php echo esc_url( $link ); ?>" class="container-fluid p-0 flex-center h-100">
				<span class="w-100 h-100 flex-center">
					<?php echo $item->get_image( 'woocommerce_thumbnail', array( 'class' => 'card-img-top card-img-scaling-hover', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</span>
			</a>

			<div class="card-body bg-white position-relative" style="transform: translateY(0px);">
				<?php if ( $cat ) : ?>
					<p class="rates m-0 mb-2"><?php echo esc_html( $cat ); ?></p>
				<?php endif; ?>
				<a href="<?php echo esc_url( $link ); ?>" class="card-text mb-1 d-block text-decoration-none"><?php echo esc_html( $item->get_name() ); ?></a>
				<p class="d-flex align-items-center mb-1">
					<?php toyshop_star_icons( (float) $item->get_average_rating() ); ?>
					<span class="ms-1">(<?php echo esc_html( $item->get_review_count() ); ?>)</span>
				</p>
				<div class="h3 color mb-0"><?php echo wp_kses_post( $item->get_price_html() ); ?></div>
			</div>

			<a href="<?php echo esc_url( $ajax ? $item->add_to_cart_url() : $link ); ?>"
				data-quantity="1"
				data-product_id="<?php echo esc_attr( $item->get_id() ); ?>"
				data-product_sku="<?php echo esc_attr( $item->get_sku() ); ?>"
				class="filter-button card-btn mt-0 w-100 text-center text-decoration-none<?php echo $ajax ? ' add_to_cart_button ajax_add_to_cart' : ''; ?>"
				id="filter-transition" rel="nofollow" style="bottom: -44px; opacity: 0;"
				aria-label="<?php echo esc_attr( $item->add_to_cart_description() ); ?>">
				<i class="fas fa-shopping-basket fa-sm"></i>
				<?php echo esc_html( $item->add_to_cart_text() ); ?>
			</a>
		</div>
	</div>
	<?php
}
