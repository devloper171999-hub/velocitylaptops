<?php
/**
 * Dynamic Product List Elementor Widget
 *
 * This widget displays a list of WooCommerce products dynamically.
 * It allows the following features:
 * - Custom title and description for the product section.
 * - Limit the number of products displayed.
 * - Filter products by category (optional).
 * - Sort products via GET parameter ('featured', 'price_low_high', 'price_high_low', 'rating_high_low', 'student_favorites').
 * - Toggle between grid and list views (frontend functionality assumed via JS/CSS).
 * - Displays product image, name, price, stock status, ratings, short description, category, brand, and savings (if on sale).
 * 
 * Dependencies:
 * - WooCommerce must be active.
 *
 * @package VelocityLaptops
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

class Dynamic_Product_List_Widget extends \Elementor\Widget_Base {

	/**
	 * Get widget slug/identifier.
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'dynamic_product_list';
	}

	/**
	 * Get widget title.
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Dynamic Product List', 'velocitylaptops' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string Widget icon class.
	 */
	public function get_icon() {
		return 'eicon-products';
	}

	/**
	 * Get widget categories.
	 *
	 * @return array List of categories this widget belongs to.
	 */
	public function get_categories() {
		return [ 'general' ];
	}

	/**
	 * Register widget controls.
	 *
	 * Allows user to customize:
	 * - Section title
	 * - Description
	 * - Number of products
	 * - WooCommerce category (optional)
	 *
	 * @return void
	 */
	protected function register_controls() {

		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'Product Settings', 'velocitylaptops' ),
			]
		);

		// Section title
		$this->add_control(
            'product_title',
            [
                'label' => esc_html__( 'Title', 'velocitylaptops' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Title', 'velocitylaptops' ),
                'dynamic' => [ 'active' => true ],
                'label_block' => true,
            ]
        );

		// Section description
		$this->add_control(
            'product_info',
            [
                'label' => esc_html__( 'Description', 'velocitylaptops' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'Description', 'velocitylaptops' ),
                'dynamic' => [ 'active' => true ],
                'label_block' => true,
            ]
        );

		// Number of products to display
		$this->add_control(
			'product_count',
			[
				'label' => __( 'Number of Products', 'velocitylaptops' ),
				'type' => Controls_Manager::NUMBER,
				'default' => 5,
				'min' => 1,
				'max' => 50,
			]
		);

		// Optional product category slug
		$this->add_control(
			'product_category',
			[
				'label' => __( 'Category (Optional)', 'velocitylaptops' ),
				'type' => Controls_Manager::TEXT,
				'description' => __( 'Enter WooCommerce category slug if you want to show products from a specific category.', 'velocitylaptops' ),
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output on the frontend.
	 *
	 * Performs a WP_Query on WooCommerce products based on:
	 * - Number of products
	 * - Category
	 * - Sorting parameter from GET request
	 * 
	 * Outputs:
	 * - Product title and description section
	 * - Sorting dropdown
	 * - Grid/list toggle buttons
	 * - Product loop with image, title, price, stock status, short description, rating, category, brand, and savings
	 *
	 * @return void
	 */
	protected function render() {

		// Check if WooCommerce is active
		if ( ! class_exists( 'WooCommerce' ) ) {
			echo '<p>WooCommerce not active.</p>';
			return;
		}

		$settings      = $this->get_settings_for_display();
		$product_title = ! empty( $settings['product_title'] ) ? sanitize_text_field( $settings['product_title'] ) : '';
		$product_info  = ! empty( $settings['product_info'] ) ? sanitize_text_field( $settings['product_info'] ) : '';
		$count         = ! empty( $settings['product_count'] ) ? intval( $settings['product_count'] ) : 5;
		$category      = ! empty( $settings['product_category'] ) ? sanitize_text_field( $settings['product_category'] ) : '';

		$sort = isset( $_GET['sort'] ) ? sanitize_text_field( $_GET['sort'] ) : '';
		
		$args = [
			'post_type'      => 'product',
			'posts_per_page' => $count,
			'post_status'    => 'publish',
		];

		if ( $category ) {
			$args['tax_query'] = [
				[
					'taxonomy' => 'product_cat',
					'field'    => 'slug',
					'terms'    => $category,
				],
			];
		}

		$product_data = new WP_Query( $args );

		?>
		<div class="product-section">

			<div class="product-top">
				<?php if ( ! empty( $product_title ) || ! empty( $product_info ) ) : ?>
					<div class="product-head">
						<?php if ( ! empty( $product_title ) ) : ?>
							<h2 class="product-title"><?php echo wp_kses_post( $product_title ); ?></h2>
						<?php endif; ?>
						<?php if ( ! empty( $product_info ) ) : ?>
							<p class="product-info"><?php echo wp_kses_post( $product_info ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="product-toggle">
					<div class="product-dropdown">
						<form method="get" class="product-filter-form">
							<select name="sort">
								<option value="featured" data-post="<?php echo esc_attr($count); ?>" <?php selected($sort, 'featured'); ?>>Featured</option>
								<option value="price_low_high" data-post="<?php echo esc_attr($count); ?>" <?php selected($sort, 'price_low_high'); ?>>Price: Low to High</option>
								<option value="price_high_low" data-post="<?php echo esc_attr($count); ?>" <?php selected($sort, 'price_high_low'); ?>>Price: High to Low</option>
								<option value="rating_high_low" data-post="<?php echo esc_attr($count); ?>" <?php selected($sort, 'rating_high_low'); ?>>Highest Rated</option>
								<option value="student_favorites" data-post="<?php echo esc_attr($count); ?>" <?php selected($sort, 'student_favorites'); ?>>Student Favorites</option>
							</select>
						</form>
					</div>
					<div class="view-toggle">
						<div class="view-btn grid-view active" >
							<svg width="20" height="20" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
						</div>
						<div class="view-btn list-view" >
							<svg width="20" height="20" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                            </svg>
						</div>
					</div>
				</div>
			</div>

			<?php if ( $product_data->have_posts() ) : ?>
				<div class="product-lists">
					<?php
					while ( $product_data->have_posts() ) : $product_data->the_post();
						global $product;

						$product_id = $product->get_id();

						$product_image    = wp_get_attachment_image_src( get_post_thumbnail_id(), 'medium' )[0];
						$product_image_id = get_post_thumbnail_id();
						$product_name     = get_the_title();
						$price_html       = $product->get_price_html();
						$in_stock         = $product->is_in_stock();
						$regular_price    = $product->get_regular_price();
						$sale_price       = $product->get_sale_price();
						$permalink        = get_permalink();
						$add_to_cart_url  = $product->add_to_cart_url();
						$button_text      = $product->add_to_cart_text();
						$short_desc       = apply_filters( 'woocommerce_short_description', $product->get_short_description() );

						// --- Category ---
						$product_cats   = get_the_terms( get_the_ID(), 'product_cat' );
						$product_brands = get_the_terms( get_the_ID(), 'product_brand' );

						$average_rating = $product->get_average_rating();
						$review_count   = $product->get_review_count();

						// --- Savings ---
						$savings = '';
						if ( $regular_price && $sale_price && $regular_price > $sale_price ) {
							$save_amount = $regular_price - $sale_price;
							$savings = 'SAVE ' . wp_strip_all_tags( wc_price( $save_amount ) );
						}

						$param = array(
                            'product_image_id' => $product_image_id,
                            'product_name'     => $product_name,
                            'price_html'       => $price_html,
                            'in_stock'         => $in_stock,
                            'savings'          => $savings,
                            'permalink'        => $permalink,
                            'add_to_cart_url'  => $add_to_cart_url,
							'button_text'      => $button_text,
							'short_desc'       => $short_desc,
							'product_cats'     => $product_cats,
							'product_brands'   => $product_brands,
							'average_rating'   => $average_rating,
							'review_count'     => $review_count,
							'product_id'       => $product_id,
                        );

                        get_template_part( 'template-parts/content-data/product', 'data', $param );

					endwhile;
					?>
				</div>
			<?php
			wp_reset_postdata();
			else :
				echo '<p>No products found.</p>';
			endif; ?>
		</div>
		<?php
	}
}
