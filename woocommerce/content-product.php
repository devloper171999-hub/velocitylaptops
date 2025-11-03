<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Get product data
$product_id       = $product->get_id();
$product_cats     = wc_get_product_category_list( $product_id, ' ' );
$product_brands   = wp_get_post_terms( $product_id, 'product_brand', array( 'fields' => 'names' ) ); // adjust taxonomy slug if different
$short_desc       = apply_filters( 'woocommerce_short_description', $product->get_short_description() );
$stock_status     = $product->is_in_stock() ? '<span class="in-stock">In Stock</span>' : '<span class="out-of-stock">Out of Stock</span>';

$product_terms = get_the_terms( $product_id, 'product_cat' );

// Check if the product is a valid WooCommerce product and ensure its visibility before proceeding.
if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( '', $product ); ?>>
    <div class="product-image-block">
        <?php
        /**
         * Hook: woocommerce_before_shop_loop_item.
         *
         * @hooked woocommerce_template_loop_product_link_open - 10
         */
        do_action( 'woocommerce_before_shop_loop_item' );

        /**
         * Hook: woocommerce_before_shop_loop_item_title.
         *
         * @hooked woocommerce_show_product_loop_sale_flash - 10
         * @hooked woocommerce_template_loop_product_thumbnail - 10
         */
        do_action( 'woocommerce_before_shop_loop_item_title' );
        ?>
        <?php if ( ! empty( $product_terms ) ) : ?>
            <div class="prod_cat">
                <?php
                foreach ( $product_terms as $key => $product_term ) {
                    $product_name = isset( $product_term->name ) ? $product_term->name : '';
                    $product_slug = isset( $product_term->slug ) ? $product_term->slug : '';
                    ?>
                    <p class="product-category <?php echo esc_attr( $product_slug ); ?>"><?php echo esc_html( $product_name ); ?></p>
                <?php } ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="product-content-block">

        <?php if ( ! empty( $product_brands ) ) { ?>
            <div class="product-brand-lists">
                <?php foreach ( $product_brands as $key => $product_brand) { ?>
                    <p class="product-brand"><?php echo esc_html( $product_brand ); ?></p>
                <?php } ?>
            </div>
        <?php } ?>

        <?php
        /**
         * Hook: woocommerce_shop_loop_item_title.
         *
         * @hooked woocommerce_template_loop_product_title - 10
         */
        do_action( 'woocommerce_shop_loop_item_title' );

        ?>
        <div class="short_desc">
            <?php echo wp_kses_post( wp_trim_words( $short_desc, 10, '...' ) ); ?>
        </div>
        <?php

        /**
         * Hook: woocommerce_after_shop_loop_item_title.
         *
         * @hooked woocommerce_template_loop_rating - 5
         * @hooked woocommerce_template_loop_price - 10
         */
        do_action( 'woocommerce_after_shop_loop_item_title' );

        /**
         * Hook: woocommerce_after_shop_loop_item.
         *
         * @hooked woocommerce_template_loop_product_link_close - 5
         * @hooked woocommerce_template_loop_add_to_cart - 10
         */
        ?>
        <div class="vl-woocommerce-btn-wrap">
            <?php do_action( 'woocommerce_after_shop_loop_item' ); ?>
        </div>
    </div>
</li>
