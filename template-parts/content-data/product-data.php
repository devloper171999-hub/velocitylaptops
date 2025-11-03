<?php
/**
 * Extract product data from the provided arguments array.
 *
 * @var array $args {
 *     @type int    $product_image_id  ID of the product's featured image.
 *     @type string $product_name      Name of the product.
 *     @type string $price_html        HTML for the product price.
 *     @type bool   $in_stock          Whether the product is in stock.
 *     @type string $savings           Savings amount or text.
 *     @type string $permalink         Product permalink URL.
 *     @type string $add_to_cart_url   URL for adding the product to cart.
 *     @type string $button_text       Text for the add-to-cart button.
 *     @type string $short_desc        Short description of the product.
 *     @type array  $product_cats      Array of product categories.
 *     @type array  $product_brands    Array of product brands.
 *     @type float  $average_rating    Average product rating.
 *     @type int    $review_count      Number of product reviews.
 * }
 */

$product_image_id = isset( $args['product_image_id'] ) ? $args['product_image_id'] : '';
$product_name     = isset( $args['product_name'] ) ? $args['product_name'] : '';
$price_html       = isset( $args['price_html'] ) ? $args['price_html'] : '';
$in_stock         = isset( $args['in_stock'] ) ? $args['in_stock'] : '';
$savings          = isset( $args['savings'] ) ? $args['savings'] : '';
$permalink        = isset( $args['permalink'] ) ? $args['permalink'] : '';
$add_to_cart_url  = isset( $args['add_to_cart_url'] ) ? $args['add_to_cart_url'] : '';
$button_text      = isset( $args['button_text'] ) ? $args['button_text'] : '';
$short_desc       = isset( $args['short_desc'] ) ? $args['short_desc'] : '';
$product_cats     = isset( $args['product_cats'] ) ? $args['product_cats'] : [];
$product_brands   = isset( $args['product_brands'] ) ? $args['product_brands'] : [];
$average_rating   = isset( $args['average_rating'] ) ? $args['average_rating'] : '';
$review_count     = isset( $args['review_count'] ) ? $args['review_count'] : '';
$product_id       = isset( $args['product_id'] ) ? $args['product_id'] : '';
?>

<div class="custom-product-card">
    <div class="product-image">
        <a href="<?php echo esc_url( $permalink ); ?>">
            <?php echo wp_get_attachment_image( $product_image_id, 'full' ); ?>
        </a>

        <?php if ( ! empty( $product_cats ) ) { ?>
            <div class="product-cat-lists">
                <?php
                foreach ( $product_cats as $key => $product_cat) {
                    $product_cat_name = isset( $product_cat->name ) ? $product_cat->name : '';
                    $product_cat_slug = isset( $product_cat->slug ) ? $product_cat->slug : '';

                    if ( ! empty( $product_cat_name ) ) {
                        ?>
                        <p class="product-category <?php echo esc_attr( $product_cat_slug ); ?>"><?php echo esc_html( $product_cat_name ); ?></p>
                        <?php
                    }
                }
                ?>
            </div>
        <?php } ?>
    </div>

    <div class="product-content">

        <?php if ( ! empty( $product_brands ) ) { ?>
            <div class="product-brand-lists">
                <?php
                foreach ( $product_brands as $key => $product_brand) {
                    $product_brand_name = isset( $product_brand->name ) ? $product_brand->name : '';
                    if ( ! empty( $product_brand_name ) ) {
                        ?>
                        <p class="product-brand"><?php echo esc_html( $product_brand_name ); ?></p>
                        <?php
                    }
                }
                ?>
            </div>
        <?php } ?>

        <a href="<?php echo esc_url( $permalink ); ?>">
            <h3 class="product-title"><?php echo wp_kses_post( wp_trim_words( $product_name, 18, '...' ) ); ?></h3>
        </a>

        <?php if ( $review_count > 0 ) : ?>
            <div class="product-reviews">
                <span class="star-rating-wrap">
                    <?php
                    $full_stars = floor( $average_rating );
                    $half_star  = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
                    $empty_stars = 5 - $full_stars - $half_star;

                    // Full stars
                    for ( $i = 0; $i < $full_stars; $i++ ) {
                        echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="#F59E0B" width="16" height="16"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>';
                    }

                    // Half star
                    if ( $half_star ) {
                        echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" width="16" height="16">
                                <defs>
                                    <linearGradient id="halfGradient">
                                        <stop offset="50%" stop-color="#F59E0B"/>
                                        <stop offset="50%" stop-color="#E5E7EB"/>
                                    </linearGradient>
                                </defs>
                                <path fill="url(#halfGradient)" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>';
                    }
                    ?>
                </span>

                <span class="review-count">
                    (<?php echo esc_html( $review_count ); ?> reviews)
                </span>
            </div>
        <?php endif; ?>


        <?php if ( $short_desc ) : ?>
            <div class="product-desc"><?php echo wp_kses_post( wp_trim_words( $short_desc, 18, '...' ) ); ?></div>
        <?php endif; ?>

        <div class="price-section">
            <span class="price"><?php echo wp_kses_post( $price_html ); ?></span>
            <?php if ( $savings ) : ?>
                <span class="save-tag"><?php echo esc_html( $savings ); ?></span>
            <?php endif; ?>
        </div>
        
        <div class="product-btn-wrap">

            <div class="stock-status" style="color:<?php echo $in_stock ? '#10b981' : 'red'; ?>;">
                <?php echo $in_stock ? 'In Stock' : 'Out of Stock'; ?>
            </div>


            <a href="<?php echo esc_url( $add_to_cart_url ); ?>"
                class="button add-to-cart-btn ajax_add_to_cart" data-product_id="<?php echo esc_attr( $product_id ); ?>">
                <span class="cart-icon">
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2 2L2.35537 2.11845C4.12616 2.70872 5.01155 3.00385 5.51797 3.70648C6.0244 4.4091 6.0244 5.34238 6.0244 7.20897V10.7195C6.0244 14.5137 6.0244 16.4108 7.20312 17.5896C8.38184 18.7683 10.279 18.7683 14.0732 18.7683H24.8049" stroke="white" stroke-width="2.20986" stroke-linecap="round"/>
                        <path d="M9.378 22.1221C10.4893 22.1221 11.3902 23.023 11.3902 24.1343C11.3902 25.2455 10.4893 26.1465 9.378 26.1465C8.26669 26.1465 7.3658 25.2455 7.3658 24.1343C7.3658 23.023 8.26669 22.1221 9.378 22.1221Z" stroke="white" stroke-width="2.20986"/>
                        <path d="M21.4512 22.1221C22.5624 22.1221 23.4634 23.0229 23.4634 24.1343C23.4634 25.2455 22.5624 26.1465 21.4512 26.1465C20.3399 26.1465 19.439 25.2455 19.439 24.1343C19.439 23.0229 20.3399 22.1221 21.4512 22.1221Z" stroke="white" stroke-width="2.20986"/>
                        <path d="M6.02434 6.02441H21.3847C24.1414 6.02441 25.5196 6.02441 26.1162 6.92891C26.7126 7.83342 26.1695 9.10032 25.0836 11.6342L24.5087 12.9756C24.0017 14.1585 23.7482 14.75 23.2442 15.0824C22.7402 15.4147 22.0967 15.4147 20.8097 15.4147H6.02434" stroke="white" stroke-width="2.20986"/>
                    </svg>
                </span>
                <?php echo esc_html( $button_text ); ?>
            </a>
        </div>
    </div>
</div>