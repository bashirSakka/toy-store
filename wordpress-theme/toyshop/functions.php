<?php
/**
 * Toy Shop theme setup.
 *
 * @package toyshop
 */

defined( 'ABSPATH' ) || exit;

define( 'TOYSHOP_VERSION', '0.1.0' );

require get_template_directory() . '/inc/template-helpers.php';
require get_template_directory() . '/inc/woocommerce.php';
require get_template_directory() . '/inc/home.php';
require get_template_directory() . '/inc/forms.php';

/**
 * Theme supports and menus.
 */
function toyshop_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'script', 'style' ) );

	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 400,
			'single_image_width'    => 800,
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'toyshop' ),
			'footer'  => __( 'Footer menu', 'toyshop' ),
		)
	);
}
add_action( 'after_setup_theme', 'toyshop_setup' );

/**
 * Styles and scripts. Everything comes from assets/, which
 * `npm run theme:assets` copies over from the static front-end.
 */
function toyshop_enqueue_assets() {
	$v = TOYSHOP_VERSION;

	wp_enqueue_style( 'toyshop-fonts', 'https://fonts.googleapis.com/css2?family=Baloo+2:wght@400..800&display=swap', array(), null );
	wp_enqueue_style( 'bootstrap', toyshop_asset( 'vendor/bootstrap/bootstrap.min.css' ), array(), '5.3.8' );
	wp_enqueue_style( 'fontawesome', toyshop_asset( 'vendor/fontawesome/css/all.min.css' ), array(), '7.0.0' );
	wp_enqueue_style( 'swiper', toyshop_asset( 'vendor/swiper/swiper-bundle.min.css' ), array(), '11' );
	wp_enqueue_style( 'toyshop-main', toyshop_asset( 'css/main.css' ), array( 'bootstrap' ), $v );
	wp_enqueue_style( 'toyshop-woocommerce', get_template_directory_uri() . '/css/woocommerce.css', array( 'toyshop-main' ), $v );

	wp_enqueue_script( 'bootstrap', toyshop_asset( 'vendor/bootstrap/bootstrap.bundle.min.js' ), array(), '5.3.8', true );
	wp_enqueue_script( 'swiper', toyshop_asset( 'vendor/swiper/swiper-bundle.min.js' ), array(), '11', true );

	// The front-end scripts are ES modules (carousel.js imports modules/effects.js).
	wp_enqueue_script( 'toyshop-main', toyshop_asset( 'js/main.js' ), array( 'bootstrap' ), $v, true );
	wp_enqueue_script( 'toyshop-swiper', toyshop_asset( 'js/swiper.js' ), array( 'swiper' ), $v, true );
	wp_enqueue_script( 'toyshop-carousel', toyshop_asset( 'js/carousel.js' ), array(), $v, true );
	// Home page filter tabs and the hover effects on slider cards.
	wp_enqueue_script( 'toyshop-filtering', toyshop_asset( 'js/filtering.js' ), array(), $v, true );

	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_script( 'toyshop-single-product', get_template_directory_uri() . '/js/single-product.js', array(), $v, true );
	}

	// products.js is the old sessionStorage cart; WooCommerce's cart replaces it.
}
add_action( 'wp_enqueue_scripts', 'toyshop_enqueue_assets' );

/**
 * Load the front-end scripts as ES modules.
 *
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @return string
 */
function toyshop_module_scripts( $tag, $handle ) {
	if ( in_array( $handle, array( 'toyshop-main', 'toyshop-swiper', 'toyshop-carousel', 'toyshop-filtering', 'toyshop-single-product' ), true ) ) {
		$tag = str_replace( '<script ', '<script type="module" ', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'toyshop_module_scripts', 10, 2 );
