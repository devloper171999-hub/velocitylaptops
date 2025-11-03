<?php
/**
 * Displays the site navigation.
 *
 * @package WordPress
 * @subpackage VelocityLaptops
 * @since 1.0.0
 */


?>

<?php if ( has_nav_menu( 'primary' ) ) : ?>

	<div class="mobile-menu">
		<div class="hamburger">
			<span class="line"></span>
			<span class="line"></span>
			<span class="line"></span>
		</div>
	</div>

	<nav class="nav-wrap">
		<?php
		wp_nav_menu(
			array(
				'theme_location'  => 'primary',
				'menu_class'      => 'menu-wrapper',
				'container_class' => 'primary-menu-container',
				'items_wrap'      => '<ul id="primary-menu-list" class="%2$s">%3$s</ul>',
				'fallback_cb'     => false,
			)
		);
		?>
	</nav><!-- #site-navigation -->

	<div class="header-icons">
        <a class="header-cart" href="<?php echo wc_get_cart_url(); ?>">
            <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M9.01489 9L9.33651 9.1072C10.9391 9.64142 11.7405 9.90852 12.1988 10.5444C12.6571 11.1803 12.6571 12.025 12.6571 13.7143V16.8915C12.6571 20.3254 12.6571 22.0423 13.7239 23.1091C14.7907 24.1759 16.5076 24.1759 19.9416 24.1759H29.6542" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
				<path d="M15.6922 27.2111C16.698 27.2111 17.5133 28.0265 17.5133 29.0322C17.5133 30.038 16.698 30.8534 15.6922 30.8534C14.6864 30.8534 13.8711 30.038 13.8711 29.0322C13.8711 28.0265 14.6864 27.2111 15.6922 27.2111Z" stroke="white" stroke-width="1.5"/>
				<path d="M26.6188 27.2112C27.6246 27.2112 28.44 28.0265 28.44 29.0324C28.44 30.0381 27.6246 30.8535 26.6188 30.8535C25.6131 30.8535 24.7977 30.0381 24.7977 29.0324C24.7977 28.0265 25.6131 27.2112 26.6188 27.2112Z" stroke="white" stroke-width="1.5"/>
				<path d="M12.6571 12.6422H26.5587C29.0537 12.6422 30.301 12.6422 30.8409 13.4608C31.3807 14.2794 30.8892 15.426 29.9064 17.7192L29.3861 18.9333C28.9273 20.0039 28.6978 20.5392 28.2417 20.84C27.7856 21.1407 27.2032 21.1407 26.0384 21.1407H12.6571" stroke="white" stroke-width="1.5"/>
			</svg>
			<?php
			$cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
			?>
			<span class="product-count"<?php echo $cart_count ? '' : ' style="display:none;"'; ?>>
				<?php echo esc_html($cart_count); ?>
			</span>
        </a>
		<a class="header-search" href="<?php echo esc_url( home_url( '/search-page' ) ); ?>">
			<svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M23.4124 23.3691L29.7311 29.6878M25.5228 18.254C25.5228 22.2602 22.2751 25.5079 18.2688 25.5079C14.2626 25.5079 11.0149 22.2602 11.0149 18.254C11.0149 14.2477 14.2626 11 18.2688 11C22.2751 11 25.5228 14.2477 25.5228 18.254Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</a>

		<?php if ( is_user_logged_in() ) { ?>
			<a class="header-account" href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>">
				<svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M13.0149 29.2474C13.0149 25.1135 16.3661 21.7623 20.5 21.7623C24.6339 21.7623 27.9851 25.1135 27.9851 29.2474M24.7772 14.2772C24.7772 16.6394 22.8622 18.5544 20.5 18.5544C18.1378 18.5544 16.2228 16.6394 16.2228 14.2772C16.2228 11.915 18.1378 10 20.5 10C22.8622 10 24.7772 11.915 24.7772 14.2772Z" 
						stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</a>
		<?php } else { ?>
			<div class="header-account-links">
				<div class="svg-icon">
					<svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M13.0149 29.2474C13.0149 25.1135 16.3661 21.7623 20.5 21.7623C24.6339 21.7623 27.9851 25.1135 27.9851 29.2474M24.7772 14.2772C24.7772 16.6394 22.8622 18.5544 20.5 18.5544C18.1378 18.5544 16.2228 16.6394 16.2228 14.2772C16.2228 11.915 18.1378 10 20.5 10C22.8622 10 24.7772 11.915 24.7772 14.2772Z" 
							stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<a class="vi-login-register" href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>">Login <span class="block">Register</span></a>
			</div>
		<?php } ?>

        
    </div>

	<?php
endif;
