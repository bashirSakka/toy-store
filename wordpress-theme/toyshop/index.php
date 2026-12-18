<?php
/**
 * Fallback template (blog, search results for posts, archives).
 *
 * @package toyshop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
	<div class="max mt-5 mb-5 toyshop-page">
		<?php if ( have_posts() ) : ?>
			<div class="row g-4">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'col-md-6 col-lg-4' ); ?>>
						<div class="card h-100 rounded-3">
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large', array( 'class' => 'card-img-top' ) ); ?></a>
							<?php endif; ?>
							<div class="card-body">
								<h2 class="h5"><a href="<?php the_permalink(); ?>" class="important-text text-decoration-none"><?php the_title(); ?></a></h2>
								<div class="secondary-text"><?php the_excerpt(); ?></div>
							</div>
						</div>
					</article>
					<?php
				endwhile;
				?>
			</div>
			<div class="mt-4"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p class="important-text"><?php esc_html_e( 'Nothing found.', 'toyshop' ); ?></p>
		<?php endif; ?>
	</div>
<?php
get_footer();
