<?php
/**
 * Single product page. Layout from front-end/html/product.html:
 * image card | info column, then Description / Reviews tabs, then a related-products slider.
 *
 * Overrides woocommerce/templates/content-single-product.php
 *
 * @package toyshop
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Notices ("… has been added to your cart. View cart") and anything plugins hook in here.
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

$toyshop_rating  = (float) $product->get_average_rating();
$toyshop_reviews = (int) $product->get_review_count();
$toyshop_link    = get_permalink( $product->get_id() );
$toyshop_title   = $product->get_name();
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'container-fluid pb-lg-5', $product ); ?>>

	<div class="row g-3 mb-5">
		<div class="col-12 col-lg-6">
			<div class="card w-100 h-100 p-3 toyshop-product-gallery" id="single_product_img">
				<?php
				// Sale badge + WooCommerce gallery (zoom, lightbox, thumbnails).
				woocommerce_show_product_sale_flash();
				woocommerce_show_product_images();
				?>
			</div>
		</div>

		<div class="col-12 col-lg-6 summary entry-summary" id="single-product-info">
			<div class="container-fluid">
				<p class="d-flex align-items-center mb-1">
					<?php toyshop_star_icons( $toyshop_rating ); ?>
					<a href="#reviews" class="ms-2 secondary-text text-decoration-none toyshop-reviews-link">
						(<?php echo esc_html( sprintf( _n( '%d customer review', '%d customer reviews', $toyshop_reviews, 'toyshop' ), $toyshop_reviews ) ); ?>)
					</a>
				</p>
			</div>

			<div class="container-fluid">
				<h1 class="h2 mb-3 mt-3 product_title entry-title"><?php echo esc_html( $toyshop_title ); ?></h1>
			</div>

			<div class="container-fluid">
				<div class="h2 mb-3 mt-3 card-text align-items-center d-flex">
					<span><?php esc_html_e( 'share:', 'toyshop' ); ?></span>
					<div class="icon-text icon-content-start ms-2">
						<a class="product-page-icon reappear hover-bg-primary"
							href="<?php echo esc_url( 'mailto:?subject=' . rawurlencode( $toyshop_title ) . '&body=' . rawurlencode( $toyshop_link ) ); ?>"
							aria-label="<?php esc_attr_e( 'Share by email', 'toyshop' ); ?>">
							<i class="fa-regular reappear-target fa-envelope"></i>
						</a>
						<a class="product-page-icon reappear hover-bg-primary" target="_blank" rel="noopener noreferrer"
							href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $toyshop_link ) ); ?>"
							aria-label="<?php esc_attr_e( 'Share on Facebook', 'toyshop' ); ?>">
							<i class="fa-brands reappear-target fa-facebook-f"></i>
						</a>
						<a class="product-page-icon reappear hover-bg-primary" target="_blank" rel="noopener noreferrer"
							href="<?php echo esc_url( 'https://x.com/intent/post?url=' . rawurlencode( $toyshop_link ) . '&text=' . rawurlencode( $toyshop_title ) ); ?>"
							aria-label="<?php esc_attr_e( 'Share on X', 'toyshop' ); ?>">
							<i class="fa-brands reappear-target fa-x-twitter"></i>
						</a>
						<a class="product-page-icon reappear hover-bg-primary" target="_blank" rel="noopener noreferrer"
							href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( $toyshop_title . ' ' . $toyshop_link ) ); ?>"
							aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'toyshop' ); ?>">
							<i class="fa-brands reappear-target fa-whatsapp"></i>
						</a>
					</div>
				</div>
			</div>

			<?php if ( $product->get_short_description() ) : ?>
				<div class="container-fluid woocommerce-product-details__short-description">
					<?php echo wp_kses_post( apply_filters( 'woocommerce_short_description', $product->get_short_description() ) ); ?>
				</div>
			<?php endif; ?>

			<div class="container-fluid mt-4">
				<div class="h2 price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
			</div>

			<div class="container-fluid mt-4 d-flex align-items-center">
				<?php if ( $product->is_in_stock() ) : ?>
					<span><i class="fa-regular fa-circle-check"></i></span>
					<h2 class="h5 ms-2 mb-0"><?php echo wp_kses_post( wc_get_stock_html( $product ) ?: esc_html__( 'in stock', 'toyshop' ) ); ?></h2>
				<?php else : ?>
					<span><i class="fa-regular fa-circle-xmark text-danger"></i></span>
					<h2 class="h5 ms-2 mb-0 text-danger"><?php esc_html_e( 'Out of stock', 'toyshop' ); ?></h2>
				<?php endif; ?>
			</div>

			<div class="container-fluid mt-4">
				<?php if ( $product->is_type( 'simple' ) ) : ?>
					<?php if ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
						<?php do_action( 'woocommerce_before_add_to_cart_form' ); ?>
						<form class="cart row h-100 g-2" method="post" enctype="multipart/form-data"
							action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $toyshop_link ) ); ?>">
							<?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>
							<div class="col-sm-6 col-12 col-lg-3">
								<div class="add-btns w-100 h-100 bg-white btns-to-cart">
									<div class="product-count-set h-100 d-flex align-items-center justify-content-between" data-toyshop-qty>
										<div class="plus-minus-btns w-50">
											<button type="button" class="plus p-2 text-center h-50 w-100 border-0 bg-transparent" data-qty-step="1"
												aria-label="<?php esc_attr_e( 'Increase quantity', 'toyshop' ); ?>"><i class="fa-solid fa-xl fa-plus"></i></button>
											<button type="button" class="minus p-2 text-center h-50 w-100 border-0 bg-transparent" data-qty-step="-1"
												aria-label="<?php esc_attr_e( 'Decrease quantity', 'toyshop' ); ?>"><i class="fa-solid fa-xl fa-minus"></i></button>
										</div>
										<div class="count-products w-50 h-100 flex-center">
											<input type="number" name="quantity" required
												class="qty mb-0 w-100 h-100 border-0 h1 counter text-center"
												value="<?php echo esc_attr( isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : $product->get_min_purchase_quantity() ); // phpcs:ignore WordPress.Security.NonceVerification ?>"
												min="<?php echo esc_attr( $product->get_min_purchase_quantity() ); ?>"
												<?php if ( $product->get_max_purchase_quantity() > 0 ) : ?>
													max="<?php echo esc_attr( $product->get_max_purchase_quantity() ); ?>"
												<?php endif; ?>
												step="1" inputmode="numeric" aria-label="<?php esc_attr_e( 'Quantity', 'toyshop' ); ?>">
										</div>
									</div>
								</div>
							</div>

							<div class="col-sm-6 col-12 col-lg-4">
								<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>"
									class="single_add_to_cart_button card-btn flex-center w-100 border-0 rounded-2 toyshop-add-to-cart">
									<i class="fas fa-shopping-basket fa-sm"></i>
									<span class="ms-2"><?php echo esc_html( $product->single_add_to_cart_text() ); ?></span>
								</button>
							</div>
							<?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>
						</form>
						<?php do_action( 'woocommerce_after_add_to_cart_form' ); ?>
					<?php endif; ?>
				<?php else : ?>
					<?php // Variable, grouped and external products keep WooCommerce's own form (option pickers etc.). ?>
					<?php woocommerce_template_single_add_to_cart(); ?>
				<?php endif; ?>
			</div>

			<div class="container-fluid rounded-3 mt-4 p-3 bg-white product_meta">
				<?php do_action( 'woocommerce_product_meta_start' ); ?>
				<div class="d-flex flex-wrap align-items-center gap-3 justify-content-between">
					<?php if ( wc_product_sku_enabled() && $product->get_sku() ) : ?>
						<div class="SKU d-flex">
							<span class="important-text me-2"><?php esc_html_e( 'SKU:', 'toyshop' ); ?></span>
							<span class="sku"><?php echo esc_html( $product->get_sku() ); ?></span>
						</div>
					<?php endif; ?>
					<?php
					echo wc_get_product_category_list( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						$product->get_id(),
						', ',
						'<div class="SKU d-flex"><span class="important-text me-2">' . esc_html( _n( 'Category:', 'Categories:', count( $product->get_category_ids() ), 'toyshop' ) ) . '</span><span>',
						'</span></div>'
					);
					echo wc_get_product_tag_list( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						$product->get_id(),
						', ',
						'<div class="SKU d-flex"><span class="important-text me-2">' . esc_html( _n( 'Tag:', 'Tags:', count( $product->get_tag_ids() ), 'toyshop' ) ) . '</span><span>',
						'</span></div>'
					);
					?>
				</div>
				<?php do_action( 'woocommerce_product_meta_end' ); ?>
			</div>
		</div>
	</div>

	<?php $toyshop_reviews_open = comments_open(); // Same check WooCommerce uses for its Reviews tab. ?>
	<div class="container-fluid bg-white mt-5 rounded-3 toyshop-product-tabs" data-toyshop-tabs>
		<div class="container-fluid flex-center product_info_btns">
			<div class="container-fluid w-75 flex-wrap d-flex align-items-center justify-content-around" role="tablist">
				<button type="button" id="description_btn" role="tab" aria-controls="description_panel" aria-selected="true"
					class="description-btn text-center mb-3 bg-grey h1 p-4 selected-btn border-radius-50 border-0">
					<?php esc_html_e( 'description', 'toyshop' ); ?>
				</button>
				<?php if ( $toyshop_reviews_open ) : ?>
					<button type="button" id="reviews_btn" role="tab" aria-controls="review_panel" aria-selected="false"
						class="description-btn mb-3 text-center bg-grey h1 p-4 border-radius-50 border-0">
						<?php echo esc_html( sprintf( __( 'Reviews (%d)', 'toyshop' ), $toyshop_reviews ) ); ?>
					</button>
				<?php endif; ?>
			</div>
		</div>

		<div class="container-fluid mt-5 p-5 entry-text" id="description_panel" role="tabpanel" aria-labelledby="description_btn">
			<?php
			if ( get_the_content() ) {
				the_content();
			} else {
				echo '<p class="text-muted">' . esc_html__( 'No description yet.', 'toyshop' ) . '</p>';
			}
			?>
		</div>

		<?php if ( $toyshop_reviews_open ) : ?>
			<div class="container-fluid mt-5 p-5" id="review_panel" role="tabpanel" aria-labelledby="reviews_btn">
				<?php comments_template(); // Loads WooCommerce's single-product-reviews.php (list + review form). ?>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php
toyshop_related_products( $product );

do_action( 'woocommerce_after_single_product' );
