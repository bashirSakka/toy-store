<?php
/**
 * Small helpers used by the templates.
 *
 * @package toyshop
 */

defined( 'ABSPATH' ) || exit;

/**
 * URL of a file in the theme's assets/ folder.
 *
 * @param string $path Path relative to assets/.
 * @return string
 */
function toyshop_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

/**
 * Escaped URL of an image in assets/images/ (the old ../../images/ folder).
 *
 * @param string $file File name.
 * @return string
 */
function toyshop_img( $file ) {
	return esc_url( toyshop_asset( 'images/' . $file ) );
}

/**
 * Link targets that replace the static page names.
 *
 * @param string $page One of home, shop, cart, checkout, account, contact.
 * @return string Escaped URL.
 */
function toyshop_url( $page ) {
	$wc = function_exists( 'wc_get_page_permalink' );

	switch ( $page ) {
		case 'shop':
			$url = $wc ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
			break;
		case 'cart':
			$url = $wc ? wc_get_cart_url() : home_url( '/cart/' );
			break;
		case 'checkout':
			$url = $wc ? wc_get_checkout_url() : home_url( '/checkout/' );
			break;
		case 'account':
			$url = $wc ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
			break;
		case 'contact':
			$url = home_url( '/contact/' );
			break;
		default:
			$url = home_url( '/' );
	}

	return esc_url( $url );
}

/**
 * Cart item count, 0 when WooCommerce isn't active.
 *
 * @return int
 */
function toyshop_cart_count() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Cart subtotal as formatted HTML.
 *
 * @return string
 */
function toyshop_cart_subtotal() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_subtotal() : '';
}

/**
 * Cart count badge (refreshed by the woocommerce_add_to_cart_fragments filter).
 */
function toyshop_cart_count_html() {
	echo '<span class="toyshop-cart-count">' . esc_html( toyshop_cart_count() ) . '</span>';
}

/**
 * Cart subtotal (refreshed by the woocommerce_add_to_cart_fragments filter).
 */
function toyshop_cart_total_html() {
	echo '<span class="toyshop-cart-total">' . wp_kses_post( toyshop_cart_subtotal() ) . '</span>';
}
