<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage VelocityLaptops
 * @since 1.0.0
 */

?>
			</main><!-- #main -->
		</div><!-- #primary -->
	</div><!-- #content -->

	<footer class="site-footer">
		<div class="footer-wrap">
			<div class="container">
				<div class="footer__inner-wrap">
                    <?php if ( is_active_sidebar( 'footer-velocitylaptops-1' ) ) : ?>
                        <div class="footer-sidebar footer-info">
                            <?php dynamic_sidebar( 'footer-velocitylaptops-1' ); ?>
                        </div>
                    <?php endif; ?>
                     <?php if ( is_active_sidebar( 'footer-velocitylaptops-2' ) ) : ?>
                        <div class="footer-sidebar footer-menu">
                            <?php dynamic_sidebar( 'footer-velocitylaptops-2' ); ?>
                        </div>
                    <?php endif; ?>
                     <?php if ( is_active_sidebar( 'footer-velocitylaptops-3' ) ) : ?>
                        <div class="footer-sidebar footer-contact">
                            <?php dynamic_sidebar( 'footer-velocitylaptops-3' ); ?>
                        </div>
                    <?php endif; ?>
				</div>
			</div>
            <?php if ( is_active_sidebar( 'footer-velocitylaptops-4' ) ) : ?>
                <div class="footer-sidebar footer-copyright">
                    <?php dynamic_sidebar( 'footer-velocitylaptops-4' ); ?>
                </div>
            <?php endif; ?>
		</div>
	</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
