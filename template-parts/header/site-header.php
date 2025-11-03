<?php
/**
 * Displays the site header.
 *
 * @package WordPress
 * @subpackage VelocityLaptops
 * @since 1.0.0
 */

$wrapper_classes  = 'site-header';
$wrapper_classes .= has_custom_logo() ? ' has-logo' : '';
$wrapper_classes .= ( true === get_theme_mod( 'display_title_and_tagline', true ) ) ? ' has-title-and-tagline' : '';
$wrapper_classes .= has_nav_menu( 'primary' ) ? ' has-menu' : '';
?>

<header class="header-section">
	<div class="header-wrap">
		<div class="container">
			<div class="header__inner-wrap">
				<?php get_template_part( 'template-parts/header/site-branding' ); ?>
				<?php get_template_part( 'template-parts/header/site-nav' ); ?>
			</div>
		</div>
	</div>
</header><!-- #masthead -->
