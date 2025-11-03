/**
 * Product Section and Swiper Initialization Script
 * 
 * Handles Swiper slider initialization and toggling product views
 * (grid view / list view) in the product section.
 * 
 * Requires:
 * - jQuery
 * - Swiper.js
 */

jQuery(document).ready(function ($) {

    /**
     * Initialize Swiper slider if the container exists.
     * 
     * @example
     * <div class="cfdl-swiper"> ... </div>
     */
    if (jQuery('.cfdl-swiper').length) {
        var swiper = new Swiper('.cfdl-swiper', {
            slidesPerView: 1,
            spaceBetween: 12,
            grabCursor: true,
            pagination: {
                el: ".swiper-pagination-custom",
                clickable: true,
            },
        });
    } else {
        console.warn('Swiper container (.mySwiper) not found');
    }

    /**
     * Toggle product list view
     * 
     * Adds the "is-list" class to switch products to list view
     * and updates the active button state.
     */
    $(document).on('click', '.product-section .view-toggle .view-btn.list-view', function (e) {
        e.preventDefault();

        jQuery('.product-section .view-toggle .grid-view').removeClass('active');
        jQuery(this).addClass('active');

        jQuery('.product-section .product-lists').addClass('is-list');
    });

    /**
     * Toggle product grid view
     * 
     * Removes the "is-list" class to switch products to grid view
     * and updates the active button state.
     */
    $(document).on('click', '.product-section .view-toggle .view-btn.grid-view', function (e) {
        e.preventDefault();

        jQuery('.product-section .view-toggle .list-view').removeClass('active');
        jQuery(this).addClass('active');

        jQuery('.product-section .product-lists').removeClass('is-list');

    });

    /**
     * Handles AJAX product sorting when the "sort" dropdown changes.
     *
     * Sends selected sort value and post count to the server,
     * updates the product list on success, and shows a loader during the process.
     */
    $(document).on('change', '.product-filter-form select[name="sort"]', function (e) {
        var sort = $(this).val();
        var post_count = $(this).find(':selected').data('post');
        var container = $(this).closest('.product-section').find('.product-lists');

        var formData = {
            action: 'product_filter_ajax_handler',
            sort: sort,
            post_count: post_count,
            nonce: velocitylaptops_ajax.nonce
        };

        $.ajax({
            url: velocitylaptops_ajax.ajaxurl,
            type: 'POST',
            data: formData,
            beforeSend: function () {
                $('.page-loader').show();
            },
            success: function (response) {
                if (response.data.status === true) {
                    container.html(response.data.html_data);
                } else {
                    container.html('<p>' + response.data.message + '</p>');
                }
            },
            complete: function () {
                $('.page-loader').hide();
            },
            error: function () {
                container.html('<p>AJAX error. Please try again.</p>');
            }
        });
    });

    /**
     * On click: .add-to-cart-btn inside .product-section
     */
    $(document).on('click', '.product-section .add-to-cart-btn', function (e) {
        e.preventDefault();

        // Get product ID from the button
        const product_id = $(this).attr('data-product_id');

        // Prepare AJAX data
        const formData = {
            action: 'product_add_product_cart',   // Hook name in PHP
            product_id: product_id,
            nonce: velocitylaptops_ajax.nonce     // Nonce for security
        };

        $.ajax({
            url: velocitylaptops_ajax.ajaxurl,    // WordPress AJAX URL
            type: 'POST',
            data: formData,
            dataType: 'json',

            /**
             * Before sending request: show page loader
             */
            beforeSend: function () {
                $('.page-loader').show();
            },

            /**
             * On success: show appropriate message
             */
            success: function (response) {
                if (response.data && response.data.status === true) {
                    // Success case

                    $('.cart-success-message').text(response.data.message).fadeIn();
                    $('.cart-wrong-message').hide();

                    const cartCount = parseInt(response.data.cart_count, 10) || 0;

                    if (cartCount > 0) {
                        $('.product-count')
                            .text(cartCount)
                            .css('display', 'flex');
                    } else {
                        $('.product-count').hide();
                    }

                    if (response.data.cart_count > 0) {
                        $('.product-count').text(response.data.cart_count).css('display, flex');
                    } else {
                        $('.product-count').hide();
                    }


                    setTimeout(() => {
                        $('.cart-success-message').fadeOut();
                    }, 3000);
                } else {

                    $('.cart-wrong-message').text(response.data.message || 'Something went wrong.').fadeIn();
                    $('.cart-success-message').hide();

                    // Failure case
                    setTimeout(() => {
                        $('.cart-wrong-message').fadeOut();
                    }, 3000);
                }
            },

            /**
             * After request completes: hide loader
             */
            complete: function () {
                $('.page-loader').hide();
            },

            /**
             * If AJAX itself fails (e.g. server error)
             */
            error: function (xhr, status, error) {
                console.error('AJAX Error:', error);

                $('.cart-wrong-message').text('An unexpected error occurred. Please try again.').fadeIn();
                $('.cart-success-message').hide();

                // Failure case
                setTimeout(() => {
                    $('.cart-wrong-message').fadeOut();
                }, 3000);
            }
        });
    });

    /**
     * Handles WooCommerce block cart item removal.
     *
     * Adds a temporary class for visual feedback, observes DOM changes
     * to detect when the cart re-renders after item removal, and then
     * triggers a WooCommerce cart refresh event if needed.
     */
    $(document).on('click', '.wc-block-cart-item__remove-link', function(e) {
        const $btn = $(this);

        console.log('asdasd');
        

        // Add instant feedback class
        $('.post-9 .page-title').addClass('is-removing');

        // Optionally disable to prevent double-clicks
        // $btn.prop('disabled', true);

        // Wait for WooCommerce cart to re-render after removal
        const observer = new MutationObserver(function() {
            // Check if cart has updated
            if (!$btn.closest('.wc-block-cart-items').find($btn).length) {
                observer.disconnect();

                // Trigger WooCommerce block cart refresh (if needed)
                $(document.body).trigger('wc-blocks_refresh');
            }
        });

        // Watch for DOM changes in cart block area
        const cartArea = document.querySelector('.wc-block-cart');
        if (cartArea) {
            observer.observe(cartArea, { childList: true, subtree: true });
        }
    });

    /**
     * Performs an AJAX product search.
     *
     * Sends the entered search value to the server, updates the product grid
     * with the results on success, and shows a loader during the request.
     * Displays an error message if the search fails.
     *
     * @param {string} searchValue - The text input used for searching products.
     */
    function searchProductAjax(searchValue) {

        var formData = {
            action: 'search_product_ajax_handler',
            searchText: searchValue,
            nonce: velocitylaptops_ajax.nonce
        };

        $.ajax({
            url: velocitylaptops_ajax.ajaxurl,
            type: 'POST',
            data: formData,
            beforeSend: function () {
                $('.page-loader').show();
            },
            success: function (response) {
                if (response.data.status === true) {
                    $('.products-grid').html(response.data.html_data);
                } else {
                    $('.products-grid').html('<p class="search-error-message">' + response.data.message + '</p>');
                }
            },
            complete: function () {
                $('.page-loader').hide();
            },
            error: function () {
                $('.products-grid').html('<p class="search-error-message">AJAX error. Please try again.</p>');
            }
        });
    }

    /**
     * Handles product search form submission.
     *
     * Prevents default form behavior, retrieves the search input value,
     * updates the search label with the entered term, and triggers
     * the AJAX search request.
     */
    $(document).on('submit', '.search-form', function(e) {
        e.preventDefault();
        var searchValue = $('.search-field').val();

        if ( searchValue ) {
            var searchLabel = $('.products-searchvalue').html('Results for "' + searchValue + '"');
        }

        searchProductAjax(searchValue);
    });

    // Handle click on any anchor with #
    $(document).on('click', '.has-shop-menu a , .has-student-deals-menu a', function(e) {
        let target = $(this).attr('href');

        // If href is just '#' or empty, ignore
        if (target === '#' || target === '') return;

        e.preventDefault();

        let homePageUrl = $(this).find('.menu-item-description').text();
        let currentUrl = window.location.href.split('#')[0];
        
        if ( homePageUrl ) {
            if (homePageUrl === currentUrl ) {
                let section = $(target);
                if (section.length) {
                    $('html, body').animate({
                        scrollTop: section.offset().top - 72 // adjust offset for header height
                    }, 700);
                }
            } else {
                window.location.href = homePageUrl + '/' + target;
            }
        }
    });

    // If page loads with a hash (after redirect)
    if (window.location.hash) {
        let hash = window.location.hash;
        let section = $(hash);
        if (section.length) {
            $('html, body').animate({
                scrollTop: section.offset().top - 72
            }, 700);
        }
    }

    /**
     * Handles hover behavior for WooCommerce single product gallery.
     * Shows navigation arrows on hover if they exist.
     */
    var gallery = $('.vl-single-product .woocommerce-product-gallery');

    if (gallery.length > 0) {
        gallery.on('mouseenter', function () {
            $(this).find('.flex-direction-nav').css({
                opacity: '1',
                zIndex: '2'
            });
        });

        gallery.on('mouseleave', function () {
            $(this).find('.flex-direction-nav').css({
                opacity: '0',
                zIndex: '-1'
            });
        });
    }

});