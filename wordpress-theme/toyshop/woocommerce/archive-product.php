<?php
/**
 * Shop page and product category pages. Layout from front-end/html/Shop.html:
 * filter column on the left, toolbar and product grid on the right.
 *
 * Overrides woocommerce/templates/archive-product.php
 *
 * @package toyshop
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

toyshop_breadcrumb();

$toyshop_current_cat = is_product_category() ? get_queried_object_id() : 0;
$toyshop_cats        = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);
?>
<div class="container-fluid content p-0">
	<div class="row max">

		<aside class="col-lg-3 col-md-4 o-1 m-0">
			<div class="sticky-col">

				<?php if ( ! is_wp_error( $toyshop_cats ) && $toyshop_cats ) : ?>
					<div class="card mb-2 rounded-3 side-cards-width">
						<div class="card-body">
							<h2 class="h6 card-title font-weight-bold mb-2 title"><?php esc_html_e( 'Shop by Categories', 'toyshop' ); ?></h2>
							<div class="border-custom mb-3"></div>
							<ul class="list-unstyled m-0 toyshop-cat-list">
								<?php foreach ( $toyshop_cats as $toyshop_cat ) : ?>
									<li class="mb-1">
										<a href="<?php echo esc_url( get_term_link( $toyshop_cat ) ); ?>"
											class="fw-bold hover-text-primary secondary-text text-decoration-none<?php echo $toyshop_current_cat === $toyshop_cat->term_id ? ' text-custom-primary' : ''; ?>">
											<?php echo esc_html( $toyshop_cat->name ); ?> (<?php echo esc_html( $toyshop_cat->count ); ?>)
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php endif; ?>

				<div class="card mb-2 rounded-3 side-cards-width">
					<div class="card-body">
						<h2 class="h6 card-title font-weight-bold mb-2 title"><?php esc_html_e( 'Filter by Price', 'toyshop' ); ?></h2>
						<div class="border-custom mb-3"></div>
						<?php // WooCommerce filters the product query by min_price / max_price on its own. ?>
						<form method="get" class="d-flex flex-column gap-2">
							<div class="d-flex gap-2">
								<input type="number" min="0" step="1" name="min_price" class="form-control" placeholder="<?php esc_attr_e( 'Min', 'toyshop' ); ?>"
									value="<?php echo isset( $_GET['min_price'] ) ? esc_attr( absint( wp_unslash( $_GET['min_price'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification ?>">
								<input type="number" min="0" step="1" name="max_price" class="form-control" placeholder="<?php esc_attr_e( 'Max', 'toyshop' ); ?>"
									value="<?php echo isset( $_GET['max_price'] ) ? esc_attr( absint( wp_unslash( $_GET['max_price'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification ?>">
							</div>
							<?php wc_query_string_form_fields( null, array( 'min_price', 'max_price', 'paged' ) ); ?>
							<button type="submit" class="go-coupon hover-bg-orange border-0 flex-center"><?php esc_html_e( 'Filter', 'toyshop' ); ?></button>
						</form>
					</div>
				</div>

				<?php if ( is_active_sidebar( 'shop-sidebar' ) ) : ?>
					<?php dynamic_sidebar( 'shop-sidebar' ); ?>
				<?php endif; ?>

			</div>
		</aside>

		<div class="col-lg-9 col-md-8 o-2">
			<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
				<h1 class="important-text mx-2"><?php woocommerce_page_title(); ?></h1>
			<?php endif; ?>
			<?php do_action( 'woocommerce_archive_description' ); ?>

			<?php if ( woocommerce_product_loop() ) : ?>

				<div class="container-fluid p-0">
					<div class="row flex-fill m-2 p-2 bg-body align-items-center rounded-2">
						<div class="col-12 col-lg-6 d-flex d-sm-block justify-content-center">
							<?php woocommerce_result_count(); ?>
						</div>
						<div class="col-12 col-lg-6 d-flex justify-content-sm-center justify-content-lg-end">
							<?php woocommerce_catalog_ordering(); ?>
						</div>
					</div>
				</div>

				<?php
				// Notices only; result count and ordering are placed in the toolbar above.
				do_action( 'woocommerce_before_shop_loop' );
				?>

				<div class="container-fluid p-0">
					<?php
					woocommerce_product_loop_start();

					if ( wc_get_loop_prop( 'total' ) ) {
						while ( have_posts() ) {
							the_post();
							do_action( 'woocommerce_shop_loop' );
							wc_get_template_part( 'content', 'product' );
						}
					}

					woocommerce_product_loop_end();
					?>
				</div>

				<div class="mt-4 mb-5">
					<?php do_action( 'woocommerce_after_shop_loop' ); ?>
				</div>

			<?php else : ?>
				<div class="m-2 mb-5">
					<?php do_action( 'woocommerce_no_products_found' ); ?>
				</div>
			<?php endif; ?>
		</div>

	</div>
</div>
<?php
get_footer( 'shop' );
