<?php
/**
 * Generic page. WooCommerce's Cart, Checkout and My Account pages render through this.
 *
 * @package toyshop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
	<div class="h6 pb-2 mb-4 mt-5 pagi">
		<div class="d-flex justify-content-between max">
			<div class="ps-2"><a href="<?php echo toyshop_url( 'home' ); ?>" id="pages"><?php esc_html_e( 'Home', 'toyshop' ); ?></a>
				<span>&gt;</span>
				<span class="text-custom-primary"><?php the_title(); ?></span>
			</div>
		</div>
	</div>
	<div class="border mb-5"></div>

	<div class="max mb-5 toyshop-page">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<h1 class="important-text mb-4"><?php the_title(); ?></h1>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</div>
<?php
get_footer();
