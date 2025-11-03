<?php
add_action('wp_ajax_product_filter_ajax_handler', 'product_filter_ajax_handler');
add_action('wp_ajax_nopriv_product_filter_ajax_handler', 'product_filter_ajax_handler');

function product_filter_ajax_handler() {

    // Security check
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'velocitylaptops_ajax_nonce')) {
        wp_send_json_error([
            'status' => false,
            'message' => 'Security check failed.'
        ]);
    }

    $sort  = isset($_POST['sort']) ? sanitize_text_field($_POST['sort']) : '';
    $count = isset($_POST['post_count']) ? intval($_POST['post_count']) : 5;

    $args = [
        'post_type' => 'product',
        'posts_per_page' => $count,
        'post_status' => 'publish'
    ];

    switch ($sort) {
        case 'price_low_high':
            $args['meta_key'] = '_price';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'ASC';
            break;
        case 'price_high_low':
            $args['meta_key'] = '_price';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
            break;
        case 'rating_high_low':
            $args['meta_key'] = '_wc_average_rating';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
            break;
        case 'featured':
            $args['tax_query'][] = [
                'taxonomy' => 'product_cat',
                'field' => 'name',
                'terms' => ['Featured'],
                'operator' => 'IN'
            ];
            break;
        case 'student_favorites':
            $args['tax_query'][] = [
                'taxonomy' => 'product_cat',
                'field' => 'name',
                'terms' => ['Student Favorite'],
                'operator' => 'IN'
            ];
            break;
        default:
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
    }

    $product_data = new WP_Query($args);

    ob_start();
    if ($product_data->have_posts()) :
        while ($product_data->have_posts()) : $product_data->the_post();
            global $product;

            $param = [
                'product_image_id' => get_post_thumbnail_id(),
                'product_name' => get_the_title(),
                'price_html' => $product->get_price_html(),
                'in_stock' => $product->is_in_stock(),
                'savings' => '',
                'permalink' => get_permalink(),
                'add_to_cart_url' => $product->add_to_cart_url(),
                'button_text' => $product->add_to_cart_text(),
                'short_desc' => apply_filters('woocommerce_short_description', $product->get_short_description()),
                'product_cats' => get_the_terms(get_the_ID(), 'product_cat'),
                'product_brands' => get_the_terms(get_the_ID(), 'product_brand'),
                'average_rating' => $product->get_average_rating(),
                'review_count' => $product->get_review_count(),
                'product_id' => $product->get_id(),
            ];

            get_template_part('template-parts/content-data/product', 'data', $param);

        endwhile;
        wp_reset_postdata();
    else :
        echo '<p>No products found.</p>';
    endif;

    $html_data = ob_get_clean();

    wp_send_json_success([
        'status' => true,
        'html_data' => $html_data
    ]);
}

/**
 * Handle AJAX request to add a product to the WooCommerce cart.
 */
add_action('wp_ajax_product_add_product_cart', 'product_add_product_cart_ajax_handler');
add_action('wp_ajax_nopriv_product_add_product_cart', 'product_add_product_cart_ajax_handler');

function product_add_product_cart_ajax_handler(){

    // Security check
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'velocitylaptops_ajax_nonce' ) ) {
        wp_send_json_error([
            'status'  => false,
            'message' => __('Security verification failed. Please refresh the page and try again.', 'velocitylaptops')
        ]);
    }

    $product_id = intval( $_POST['product_id'] ?? 0 );

    if ( ! $product_id ) {
        wp_send_json_error([
            'status'  => false,
            'message' => __('Invalid product. Please try again.', 'velocitylaptops')
        ]);
    }

    // Try adding product to cart
    $added = WC()->cart->add_to_cart( $product_id );

    if ( $added ) {
        wp_send_json_success([
            'status'     => true,
            'message'    => __('Product successfully added to your cart.', 'velocitylaptops'),
            'cart_count' => WC()->cart->get_cart_contents_count(),
        ]);
    } else {
        wp_send_json_error([
            'status'  => false,
            'message' => __('Unable to add this product to your cart. Please try again.', 'velocitylaptops')
        ]);
    }
}

add_action('wp_ajax_search_product_ajax_handler', 'search_product_ajax_handler');
add_action('wp_ajax_nopriv_search_product_ajax_handler', 'search_product_ajax_handler');

function search_product_ajax_handler() {

    // Security check
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'velocitylaptops_ajax_nonce' ) ) {
        wp_send_json_error([
            'status'  => false,
            'message' => __('Security verification failed. Please refresh the page and try again.', 'velocitylaptops')
        ]);
    }

    $search_value = isset( $_POST['searchText'] ) ? $_POST['searchText'] : '';

    $args = array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
    );

    if ( empty( $search_value ) ) {
        wp_send_json_error([
            'status'  => false,
            'message' => __('No products found. Try another search term.', 'velocitylaptops')
        ]);
    } else {
        $args['s'] = $search_value; // ✅ Correct assignment
    }


    $product_data = new WP_Query( $args );

    ob_start();

    if ( $product_data->have_posts() ) : ?>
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
        echo '<p class="search-error-message">No products found. Try another search term.</p>';
    endif;

    $html_data = ob_get_clean();

    wp_send_json_success([
        'status'     => true,
        'message'    => __('Product successfully find.', 'velocitylaptops'),
        'html_data'  => $html_data
    ]);
}

