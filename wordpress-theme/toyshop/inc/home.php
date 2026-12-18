<?php
/**
 * Home page product sections, filled from WooCommerce.
 * The markup is the static home.html markup; front-page.php calls these.
 *
 * @package toyshop
 */

defined( 'ABSPATH' ) || exit;

/**
 * Products for a home section. When the query returns fewer than $limit
 * products (no sale items yet, no sales history...), the newest other
 * products fill the gap so a section never shows up half empty.
 *
 * @param array $args  wc_get_products() arguments, without limit.
 * @param int   $limit How many products the section shows.
 * @param bool  $fill  Fill up with newest products.
 * @return WC_Product[]
 */
function toyshop_home_products( $args, $limit, $fill = true ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$base = array(
		'status'     => 'publish',
		'visibility' => 'catalog',
		'limit'      => $limit,
	);

	$products = wc_get_products( array_merge( $base, $args ) );

	if ( $fill && count( $products ) < $limit ) {
		$products = array_merge(
			$products,
			wc_get_products(
				array_merge(
					$base,
					array(
						'limit'   => $limit - count( $products ),
						'exclude' => array_map( fn( $p ) => $p->get_id(), $products ),
						'orderby' => 'date',
						'order'   => 'DESC',
					)
				)
			)
		);
	}

	return $products;
}

/**
 * Whether a product can go straight into the cart over AJAX.
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function toyshop_can_ajax_add( $product ) {
	return $product->is_purchasable() && $product->is_in_stock() && $product->supports( 'ajax_add_to_cart' );
}

/**
 * First category of a product, or null.
 *
 * @param WC_Product $product Product.
 * @return WP_Term|null
 */
function toyshop_primary_cat( $product ) {
	$cats = get_the_terms( $product->get_id(), 'product_cat' );
	return ( $cats && ! is_wp_error( $cats ) ) ? $cats[0] : null;
}

/**
 * Categories for the "Trending Toy" tabs: the biggest top-level ones.
 *
 * @param int $max Number of tabs next to "All Items".
 * @return WP_Term[]
 */
function toyshop_home_tab_cats( $max = 3 ) {
	$cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => $max,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	return is_wp_error( $cats ) ? array() : $cats;
}

/**
 * The filter class a product's slide gets for a category tab.
 *
 * @param WP_Term $cat Category.
 * @return string
 */
function toyshop_tab_class( $cat ) {
	return 'cat-' . sanitize_html_class( $cat->slug );
}

/**
 * "Trending Toy" tabs. filtering.js shows the slides whose class equals the tab's data-pType.
 */
function toyshop_home_filter_tabs() {
	echo '<li data-filter="centering" data-pType="allItems">' . esc_html__( 'All Items', 'toyshop' ) . '</li>';
	foreach ( toyshop_home_tab_cats() as $cat ) {
		printf(
			'<li data-filter="centering" data-pType="%s">%s</li>',
			esc_attr( toyshop_tab_class( $cat ) ),
			esc_html( $cat->name )
		);
	}
}

/**
 * "Trending Toy" slider: the newest products, plus the newest few of each tab's
 * category so every tab has something to show. Each slide carries its category classes.
 */
function toyshop_home_trending_slides() {
	$newest   = array(
		'orderby' => 'date',
		'order'   => 'DESC',
	);
	$products = array();
	foreach ( toyshop_home_products( $newest, 8, false ) as $product ) {
		$products[ $product->get_id() ] = $product;
	}
	foreach ( toyshop_home_tab_cats() as $cat ) {
		foreach ( toyshop_home_products( $newest + array( 'category' => array( $cat->slug ) ), 4, false ) as $product ) {
			$products[ $product->get_id() ] = $product;
		}
	}

	foreach ( $products as $product ) {
		$classes = array( 'swiper-slide' );
		$terms   = get_the_terms( $product->get_id(), 'product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$classes[] = toyshop_tab_class( $term );
				// A subcategory product also shows under its top-level tab.
				foreach ( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) as $ancestor_id ) {
					$ancestor = get_term( $ancestor_id, 'product_cat' );
					if ( $ancestor && ! is_wp_error( $ancestor ) ) {
						$classes[] = toyshop_tab_class( $ancestor );
					}
				}
			}
		}
		toyshop_slider_card( $product, implode( ' ', array_unique( $classes ) ) );
	}
}

/**
 * "Shop By category" slider: every non-empty category, with its thumbnail.
 */
function toyshop_home_category_slides() {
	$cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( is_wp_error( $cats ) ) {
		return;
	}

	foreach ( $cats as $cat ) {
		$thumb_id = (int) get_term_meta( $cat->term_id, 'thumbnail_id', true );
		?>
		<div class="swiper-slide">
			<a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="card bg-light mb-3 card-category-design text-decoration-none text-reset">
				<div class="card-category-content stacked-centering">
					<div class="card-category-img">
						<?php
						if ( $thumb_id ) {
							echo wp_get_attachment_image( $thumb_id, 'woocommerce_thumbnail', false, array( 'class' => 'card-category-subImg', 'loading' => 'lazy', 'alt' => '' ) );
						} else {
							echo wc_placeholder_img( 'woocommerce_thumbnail', array( 'class' => 'card-category-subImg' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						?>
					</div>
					<div class="card-category-txt"><?php echo esc_html( $cat->name ); ?></div>
				</div>
			</a>
		</div>
		<?php
	}
}

/**
 * "Deal of the day": two products on sale.
 */
function toyshop_home_deals() {
	$products = toyshop_home_products( array( 'include' => wc_get_product_ids_on_sale() ?: array( 0 ) ), 2 );

	foreach ( $products as $product ) {
		$link = get_permalink( $product->get_id() );
		$cat  = toyshop_primary_cat( $product );
		$ajax = toyshop_can_ajax_add( $product );
		?>
		<div class="col-lg-6 col-12">
			<div class="card mb-3" data-filter="products">
				<div class="row g-0">
					<a href="<?php echo esc_url( $link ); ?>" class="col-md-4 beige-theme flex-center">
						<span class="w-100 flex-center container-fluid">
							<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'img-fluid rounded-start w-75', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</a>
					<div class="col-md-8">
						<div class="card-body pb-0">
							<?php if ( $cat ) : ?>
								<p class="rates m-0 mb-3"><?php echo esc_html( $cat->name ); ?></p>
							<?php endif; ?>
							<a href="<?php echo esc_url( $link ); ?>" class="mb-3 mt-2 card-text d-block text-decoration-none"><?php echo esc_html( $product->get_name() ); ?></a>
							<p class="d-flex mb-3 align-items-center">
								<?php toyshop_star_icons( (float) $product->get_average_rating() ); ?>
								<span class="ms-1">(<?php echo esc_html( $product->get_review_count() ); ?>)</span>
							</p>
							<div class="h3 color"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>

							<div class="footer-card mt-2 mb-0">
								<ul class="p-0 flex-width" data-off="card">
									<li class="card-btn flex-center container-fluid m-0 w-50 full-width p-0">
										<a href="<?php echo esc_url( $ajax ? $product->add_to_cart_url() : $link ); ?>"
											data-quantity="1"
											data-product_id="<?php echo esc_attr( $product->get_id() ); ?>"
											data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
											class="flex-center w-100 h-100 text-reset text-decoration-none<?php echo $ajax ? ' add_to_cart_button ajax_add_to_cart' : ''; ?>"
											aria-label="<?php echo esc_attr( $product->add_to_cart_description() ); ?>"
											rel="nofollow">
											<i class="fas fa-shopping-basket fa-sm"></i>
											<span class="ms-2"><?php echo esc_html( $product->add_to_cart_text() ); ?></span>
										</a>
									</li>
									<div class="card-pop-card full-width">
										<li class="round filter-round icon eye">
											<div class="icon-tooltip"><?php esc_html_e( 'View', 'toyshop' ); ?></div>
											<a href="<?php echo esc_url( $link ); ?>" class="round-pop hover-icon-primary" aria-label="<?php esc_attr_e( 'View product', 'toyshop' ); ?>"><i class="fa-regular fa-eye fa-sm"></i></a>
										</li>
									</div>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

/**
 * "Special Items": featured products (star them under Products), then the newest.
 */
function toyshop_home_special_items() {
	$products = toyshop_home_products( array( 'featured' => true ), 6 );

	foreach ( $products as $product ) {
		$link = get_permalink( $product->get_id() );
		$cat  = toyshop_primary_cat( $product );
		?>
		<div class="col mb-3" data-filter="products">
			<div class="row g-0">
				<div class="col-md-4 flex-center">
					<a href="<?php echo esc_url( $link ); ?>" class="bg-grey rounded-3 h-100 w-100 flex-center">
						<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'rounded-start img-special-items card-img-scaling-hover img-fluid', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</div>
				<div class="col-md-8">
					<div class="card-body pb-0 pt-0">
						<?php if ( $cat ) : ?>
							<div class="rates">
								<a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="m-0"><?php echo esc_html( $cat->name ); ?></a>
							</div>
						<?php endif; ?>
						<a href="<?php echo esc_url( $link ); ?>" class="card-text d-block text-decoration-none"><?php echo esc_html( $product->get_name() ); ?></a>
						<div>
							<span class="color"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

/**
 * "Hot Deal" grid: products on sale, then the newest.
 */
function toyshop_home_hot_deals() {
	$products = toyshop_home_products( array( 'include' => wc_get_product_ids_on_sale() ?: array( 0 ) ), 8 );

	foreach ( $products as $product ) {
		toyshop_slider_card( $product, 'col-md-4 col-xl-3 col-12 flex-center' );
	}
}

/**
 * "Explore Popular Set" slider: best sellers, then the newest.
 */
function toyshop_home_popular_slides() {
	$products = toyshop_home_products(
		array(
			'orderby'  => 'meta_value_num',
			'meta_key' => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'order'    => 'DESC',
		),
		12
	);

	foreach ( $products as $product ) {
		toyshop_slider_card( $product );
	}
}

/**
 * "Last News": the four latest blog posts. Posts without a featured image
 * get one of the theme's photos so the cards keep their look.
 */
function toyshop_home_news() {
	$posts     = get_posts(
		array(
			'numberposts'         => 4,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
		)
	);
	$fallbacks = array( 'toddlers_playing.jpg', 'kid_father_playing.webp', 'toys_high_resoultion_3.jpg', 'kid_play.jpg' );

	foreach ( $posts as $i => $post ) {
		$link = get_permalink( $post );
		$cats = get_the_category( $post->ID );
		?>
		<div class="col-xl-3 col-lg-4 col-md-6 col-12">
			<article class="card h-100">
				<div class="img_tag_container position-relative">
					<a href="<?php echo esc_url( $link ); ?>">
						<?php
						if ( has_post_thumbnail( $post ) ) {
							echo get_the_post_thumbnail( $post, 'medium_large', array( 'class' => 'rounded-4 card-img-top card-img-scaling-hover', 'loading' => 'lazy' ) );
						} else {
							printf( '<img loading="lazy" src="%s" class="rounded-4 card-img-top card-img-scaling-hover" alt="">', toyshop_img( $fallbacks[ $i % count( $fallbacks ) ] ) ); // toyshop_img() escapes.
						}
						?>
					</a>
					<?php if ( $cats ) : ?>
						<div class="entry_categories">
							<a href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>" class="bg-custom-primary text-white"><?php echo esc_html( $cats[0]->name ); ?></a>
						</div>
					<?php endif; ?>
				</div>
				<div class="entry-content">
					<ul class="entry-meta">
						<li class="post-date shop_product_text"><i class="fa-solid fa-calendar" aria-hidden="true"></i><?php echo esc_html( get_the_date( 'j M, Y', $post ) ); ?></li>
					</ul>
					<h3 class="entry-title hover-text-primary"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
					<div class="post-excerpt mt-2">
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt( $post ), 14 ) ); ?></p>
					</div>
					<div class="post-author shop_product_text mt-2 d-flex align-items-center">
						<div class="round me-2"><i class="fa-solid fa-user" aria-hidden="true"></i></div>
						<?php esc_html_e( 'Posted By:', 'toyshop' ); ?>&nbsp;<span class="vcard author author_name"><span class="fn"><?php echo esc_html( get_the_author_meta( 'display_name', $post->post_author ) ); ?></span></span>
					</div>
				</div>
			</article>
		</div>
		<?php
	}
}
