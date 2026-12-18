<?php
/**
 * Product card in the shop grid. Markup from front-end/html/Shop.html.
 *
 * Overrides woocommerce/templates/content-product.php
 *
 * @package toyshop
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$toyshop_link     = get_permalink( $product->get_id() );
$toyshop_cats     = get_the_terms( $product->get_id(), 'product_cat' );
$toyshop_cat_name = ( $toyshop_cats && ! is_wp_error( $toyshop_cats ) ) ? $toyshop_cats[0]->name : '';
$toyshop_rating   = (float) $product->get_average_rating();
$toyshop_reviews  = (int) $product->get_rating_count();

// Simple in-stock products go straight into the cart over AJAX; others open the product page to pick options.
$toyshop_ajax = $product->is_purchasable() && $product->is_in_stock() && $product->supports( 'ajax_add_to_cart' );
?>
<div <?php wc_product_class( 'col-xl-3 col-lg-4 col-md-6 col-12', $product ); ?>>
	<div class="card toyshop-product-card">
		<div class="bg bg-1">
			<div class="card-pop-1">
				<div class="icon eye">
					<div class="icon-tooltip"><?php esc_html_e( 'View', 'toyshop' ); ?></div>
					<a href="<?php echo esc_url( $toyshop_link ); ?>" class="round-pop hover-icon-primary" aria-label="<?php esc_attr_e( 'View product', 'toyshop' ); ?>"><i class="fa-regular fa-eye fa-sm"></i></a>
				</div>
				<div class="icon heart">
					<div class="icon-tooltip"><?php esc_html_e( 'Like', 'toyshop' ); ?></div>
					<?php // Placeholder until a wishlist plugin is chosen. ?>
					<div class="round-pop hover-icon-primary"><i class="far fa-heart fa-sm"></i></div>
				</div>
				<div class="icon shop">
					<div class="icon-tooltip"><?php echo $toyshop_ajax ? esc_html__( 'Buy', 'toyshop' ) : esc_html__( 'Options', 'toyshop' ); ?></div>
					<a href="<?php echo esc_url( $toyshop_ajax ? $product->add_to_cart_url() : $toyshop_link ); ?>"
						data-quantity="1"
						data-product_id="<?php echo esc_attr( $product->get_id() ); ?>"
						data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
						class="round-pop hover-icon-primary<?php echo $toyshop_ajax ? ' add_to_cart_button ajax_add_to_cart' : ''; ?>"
						aria-label="<?php echo esc_attr( $product->add_to_cart_description() ); ?>"
						rel="nofollow"><i class="fas fa-shopping-basket fa-sm"></i></a>
				</div>
			</div>
			<a href="<?php echo esc_url( $toyshop_link ); ?>" class="card-img-bg d-block">
				<?php
				echo $product->get_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					'woocommerce_thumbnail',
					array(
						'class'   => 'card-img-top card-img',
						'loading' => 'lazy',
					)
				);
				?>
			</a>
		</div>
		<div class="card-body">
			<div class="card-title h5">
				<div>
					<div class="rating-card">
						<span>&starf; </span>(<?php echo esc_html( number_format( $toyshop_rating, 2 ) ); ?>)
					</div>
					<span class="rates">
						<?php echo esc_html( sprintf( _n( '%d Rating', '%d Ratings', $toyshop_reviews, 'toyshop' ), $toyshop_reviews ) ); ?>
					</span>
				</div>
			</div>
			<?php if ( $toyshop_cat_name ) : ?>
				<p class="rates"><?php echo esc_html( $toyshop_cat_name ); ?></p>
			<?php endif; ?>
			<h2 class="h6 mb-3 card-text">
				<a href="<?php echo esc_url( $toyshop_link ); ?>" class="text-reset text-decoration-none"><?php echo esc_html( $product->get_name() ); ?></a>
			</h2>
			<div class="h3 color"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
		</div>
	</div>
</div>
