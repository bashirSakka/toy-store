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
