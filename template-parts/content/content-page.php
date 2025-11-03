<?php
/**
 * Template part for displaying posts
 *
 * This template is used to display the content of a single post within
 * the Twenty Twenty-One theme. It handles:
 * - Post thumbnail display
 * - Conditional header based on front page or regular post page
 * - Post content output
 * - Pagination for multi-page posts
 * - Edit post link for users with editing capabilities
 *
 * Usage:
 * Include this template within the Loop using `get_template_part()`.
 *
 * @package WordPress
 * @subpackage VelocityLaptops
 * @since 1.0.0
 */

// $extra_class = '';

// if ( function_exists( 'WC' ) && WC()->cart && WC()->cart->is_empty() ) {
//     $extra_class = 'cart-empty';
// }

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<div class="container">
		
		<?php /* if ( ! is_front_page() ) : ?>
			<div class="entry-header alignwide">
				<?php get_template_part( 'template-parts/header/entry-header' ); ?>
				<?php twenty_twenty_one_post_thumbnail(); ?>
			</div>
		<?php elseif ( has_post_thumbnail() ) : ?>
			<div class="entry-header alignwide">
				<?php twenty_twenty_one_post_thumbnail(); ?>
			</div>
		<?php endif; */ ?>
		<?php if ( is_page('woocommerce-cart') ) : ?>
			<h1 class="page-title">
				<?php echo get_the_title(); ?>
			</h1>
		<?php endif; ?>

		<div class="entry-content">
			<?php
			the_content();

			wp_link_pages(
				array(
					'before'   => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'twentytwentyone' ) . '">',
					'after'    => '</nav>',
					'pagelink' => esc_html__( 'Page %', 'twentytwentyone' ),
				)
			);
			?>
		</div>
	</div>

</article><!-- #post-<?php the_ID(); ?> -->
