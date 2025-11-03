<?php
/**
 * Template Name: WooCommerce AJAX Search
 */

get_header();
?>

<div class="search-section">
    <div class="container">

        <div class="search-wrap">
            <form role="search" method="post" class="search-form">
                <div class="form-search-field">
                    <input type="search" class="search-field" placeholder="Search products…" name="search" />
                    <input type="hidden" name="post_type" value="product" />
                    <button type="submit" class="search-submit">Search</button>
                </div>
            </form> 
        </div>

        <div class="products-wrapper">
            <p class="products-searchvalue"></p>
            <div class="products-grid product-section">
                <p>Type a product name and click search...</p>
            </div>
        </div>

    </div>
</div>

<?php get_footer(); ?>
