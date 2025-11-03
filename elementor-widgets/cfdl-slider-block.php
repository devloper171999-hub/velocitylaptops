<?php
/**
 * Elementor CFDL Slider Widget
 *
 * This widget creates a customizable slider/carousel block using Swiper.js.
 * Each slide can include:
 * - Image
 * - Title
 * - Sub Title / Position
 * - Rating (1–5)
 * - WYSIWYG content
 * - Optional button with link
 *
 * Slides are created using a Repeater control, allowing unlimited slides.
 *
 * Dependencies:
 * - Swiper.js (enqueue via get_script_depends)
 * - e-swiper CSS (enqueue via get_style_depends)
 *
 * @package VelocityLaptops
 * @since 1.0.0
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

class Cfdl_Slider_Block extends Widget_Base {

    /**
     * Get widget slug/identifier.
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'cfdl_slider_block';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return __( 'CFDL Slider', 'velocitylaptops' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon class.
     */
    public function get_icon() {
        return 'eicon-slider-push';
    }

    /**
     * Get widget keywords.
     *
     * Helps Elementor search for the widget.
     *
     * @return array List of keywords.
     */
    public function get_keywords() {
        return [ 'image', 'photo', 'visual', 'carousel', 'slider' ];
    }

    /**
     * Get widget categories.
     *
     * @return array List of categories.
     */
    public function get_categories() {
        return [ 'general' ];
    }

    /**
     * Get widget style dependencies.
     *
     * @return array List of style handles.
     */
    public function get_style_depends(): array {
        return [ 'e-swiper', 'velocitylaptops' ];
    }

    /**
     * Get widget script dependencies.
     *
     * @return array List of script handles.
     */
    public function get_script_depends(): array {
        return [ 'swiper' ];
    }

    /**
     * Register widget controls.
     *
     * Uses a Repeater to allow multiple slides with configurable:
     * - Image
     * - Title
     * - Sub title
     * - Rating
     * - Content
     * - Button text and link
     *
     * @return void
     */
    protected function register_controls() {

        $this->start_controls_section(
            'section_title',
            [
                'label' => esc_html__( 'CFDL Slider', 'velocitylaptops' ),
            ]
        );

        $repeater = new Repeater();

        // Slide image
        $repeater->add_control(
            'slider_image',
            [
                'label' => esc_html__( 'Choose Image', 'velocitylaptops' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        // Slide title
        $repeater->add_control(
            'slider_title',
            [
                'label' => esc_html__( 'Title', 'velocitylaptops' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Title', 'velocitylaptops' ),
                'dynamic' => [ 'active' => true ],
                'label_block' => true,
            ]
        );

        // Slide subtitle/position
        $repeater->add_control(
            'slider_position',
            [
                'label' => esc_html__( 'Sub Title', 'velocitylaptops' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Sub Title', 'velocitylaptops' ),
                'dynamic' => [ 'active' => true ],
                'label_block' => true,
            ]
        );

        // Slide rating (1–5)
        $repeater->add_control(
            'slider_rating',
            [
                'label' => esc_html__( 'Rating Scale (1-5)', 'velocitylaptops' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 5,
                    ],
                ],
                'default' => [
                    'size' => 5,
                ],
            ]
        );

        // Slide content (WYSIWYG)
        $repeater->add_control(
            'slider_content',
            [
                'label' => esc_html__( 'Content', 'velocitylaptops' ),
                'type' => Controls_Manager::WYSIWYG,
                'default' => esc_html__( 'Content goes here...', 'velocitylaptops' ),
            ]
        );

        // Optional button text
        $repeater->add_control(
            'slider_btn_text',
            [
                'label' => esc_html__( 'Button Text', 'velocitylaptops' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'learn more', 'velocitylaptops' ),
                'dynamic' => [ 'active' => true ],
                'label_block' => true,
            ]
        );

        // Optional button link
        $repeater->add_control(
            'slider_link',
            [
                'label' => esc_html__( 'Link', 'velocitylaptops' ),
                'type' => Controls_Manager::URL,
                'separator' => 'before',
            ]
        );

        // Repeater control for slides
        $this->add_control(
            'slider_tabs',
            [
                'label' => esc_html__( 'Slides', 'velocitylaptops' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'slider_title' => esc_html__( 'Slide #1', 'velocitylaptops' ),
                        'slider_content' => esc_html__( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'velocitylaptops' ),
                        'slider_btn_text' => esc_html__( 'learn more', 'velocitylaptops' ),
                    ],
                    [
                        'slider_title' => esc_html__( 'Slide #2', 'velocitylaptops' ),
                        'slider_content' => esc_html__( 'Ut elit tellus, luctus nec ullamcorper mattis.', 'velocitylaptops' ),
                        'slider_btn_text' => esc_html__( 'learn more', 'velocitylaptops' ),
                    ],
                ],
                'title_field' => '{{{ slider_title }}}',
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render widget output on the frontend.
     *
     * Loops through each slide and outputs HTML with:
     * - Slide image
     * - Title & subtitle
     * - Rating stars
     * - Content (trimmed)
     * - Optional button with link
     *
     * @return void
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        $slider_tabs = isset( $settings['slider_tabs'] ) ? $settings['slider_tabs'] : [];

        ?>
        <div class="cfdl-section">
            <!-- <div class="cfdl-wrap">
                <div class="cfdl-pagination">
                    <div class="cfdl-btn cfdl-prev">‹</div>
                    <div class="cfdl-btn cfdl-next">›</div>
                </div>
            </div> -->

            <div class="swiper cfdl-swiper">
                <div class="swiper-wrapper">
                    <?php foreach ( $slider_tabs as $slider ) :
                        $slider_title   = $slider['slider_title'] ?? '';
                        $slider_position = $slider['slider_position'] ?? '';
                        $slider_content = $slider['slider_content'] ?? '';
                        $slider_image   = $slider['slider_image']['id'] ?? '';
                        $slider_btn_text = $slider['slider_btn_text'] ?? 'learn more';
                        $slider_link     = $slider['slider_link'] ?? '';
                        $slider_url      = $slider_link['url'] ?? '';
                        $slider_external = $slider_link['is_external'] ?? '';
                        $slider_nofollow = $slider_link['nofollow'] ?? '';
                        $custom_attributes = $slider_link['custom_attributes'] ?? '';
                        $slider_rating   = isset( $slider['slider_rating']['size'] ) ? intval( $slider['slider_rating']['size'] ) : 0;

                        $link_attrs = [];
                        if ( ! empty( $slider_external ) ) {
                            $link_attrs[] = 'target="_blank"';
                        }
                        if ( ! empty( $slider_nofollow ) ) {
                            $link_attrs[] = 'rel="nofollow noopener"';
                        }
                        if ( ! empty( $custom_attributes ) ) {
                            $link_attrs[] = 'aria-label="' . esc_attr( trim( $custom_attributes ) ) . '"';
                        }
                        $attrs_str = implode( ' ', $link_attrs );
                        ?>
                        <div class="swiper-slide">
                            <div class="cfdl-inner-wrap">
                                <?php if ( ! empty( $slider_image ) ) : ?>
                                    <div class="cfdl-reviews-wrap">
                                        <div class="reviews-image">
                                            <?php echo wp_get_attachment_image( $slider_image, 'full' ); ?>
                                        </div>
                                        <?php if ( ! empty( $slider_title ) || ! empty( $slider_position ) ) : ?>
                                            <div class="reviews-info">
                                                <?php if ( ! empty( $slider_title ) ) : ?>
                                                    <?php if ( ! empty( $slider_url ) && ! empty( $slider_btn_text ) ) : ?>
                                                        <h3 class="cfdl-slider-title">
                                                            <a href="<?php echo esc_url( $slider_url ); ?>" <?php echo $attrs_str; ?>>
                                                                <?php echo wp_kses_post( $slider_title ); ?>
                                                            </a>
                                                        </h3>
                                                    <?php else : ?>
                                                        <h3 class="cfdl-slider-title"><?php echo wp_kses_post( $slider_title ); ?></h3>
                                                    <?php endif; ?>
                                                <?php endif; ?>

                                                <?php if ( ! empty( $slider_position ) ) : ?>
                                                    <h4 class="cfdl-slider-sub-title"><?php echo wp_kses_post( $slider_position ); ?></h4>
                                                <?php endif; ?>

                                                <?php if ( $slider_rating > 0 ) : ?>
                                                    <div class="cfdl-rating">
                                                        <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                                            <?php if ( $i <= $slider_rating ) : ?>
                                                                <span class="star filled">
                                                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M13.1532 11.7844C12.6454 11.9058 12.1154 11.97 11.5705 11.97C7.82451 11.97 4.78778 8.93329 4.78778 5.18733C4.78778 4.80154 4.81999 4.42327 4.88187 4.05506C4.85299 4.08283 4.82315 4.10842 4.79172 4.13227C4.56781 4.30225 4.28894 4.36535 3.73119 4.49155L3.22341 4.60644C1.26067 5.05052 0.279305 5.27257 0.0458206 6.02339C-0.187663 6.77424 0.481373 7.55656 1.81944 9.12121L2.16561 9.52601C2.54584 9.97064 2.73596 10.193 2.82149 10.468C2.90702 10.7431 2.87828 11.0397 2.82079 11.633L2.76846 12.173C2.56616 14.2607 2.46501 15.3045 3.07627 15.7685C3.68753 16.2325 4.60638 15.8095 6.44411 14.9633L6.91954 14.7444C7.44173 14.504 7.70282 14.3838 7.97964 14.3838C8.25645 14.3838 8.51754 14.504 9.03973 14.7444L9.51516 14.9633C11.3529 15.8095 12.2717 16.2325 12.883 15.7685C13.4943 15.3045 13.3931 14.2607 13.1908 12.173L13.1532 11.7844Z" fill="url(#paint0_linear_161_115)"/>
                                                                        <path d="M5.70785 2.72025L5.44635 3.18933C5.15913 3.70459 5.01564 3.96229 4.79172 4.13227C4.82315 4.10842 4.85299 4.08283 4.88187 4.05506C4.81999 4.42327 4.78778 4.80154 4.78778 5.18733C4.78778 8.93329 7.82451 11.97 11.5705 11.97C12.1154 11.97 12.6454 11.9058 13.1532 11.7844L13.1384 11.6329C13.0809 11.0396 13.0521 10.743 13.1377 10.4679C13.2232 10.1929 13.4133 9.97056 13.7935 9.52594L14.1398 9.12113C15.4778 7.55648 16.1468 6.77408 15.9133 6.0233C15.6798 5.27249 14.6985 5.05045 12.7357 4.60636L12.228 4.49147C11.6702 4.36527 11.3913 4.30217 11.1674 4.13219C10.9435 3.96221 10.7999 3.70459 10.5127 3.18934L10.2512 2.72024C9.24041 0.907071 8.73506 0.000488281 7.97955 0.000488281C7.22396 0.000488281 6.71861 0.907079 5.70785 2.72025Z" fill="url(#paint1_linear_161_115)"/>
                                                                        <defs>
                                                                        <linearGradient id="paint0_linear_161_115" x1="11.3994" y1="3.70529" x2="3.7048" y2="13.1098" gradientUnits="userSpaceOnUse">
                                                                        <stop stop-color="#FFEB34"/>
                                                                        <stop offset="1" stop-color="#FCB80C"/>
                                                                        </linearGradient>
                                                                        <linearGradient id="paint1_linear_161_115" x1="11.3994" y1="3.70529" x2="3.7048" y2="13.1098" gradientUnits="userSpaceOnUse">
                                                                        <stop stop-color="#FFEB34"/>
                                                                        <stop offset="1" stop-color="#FCB80C"/>
                                                                        </linearGradient>
                                                                        </defs>
                                                                    </svg>
                                                                </span>
                                                            <?php else : ?>
                                                                <span class="star">
                                                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M13.1532 11.7844C12.6454 11.9058 12.1154 11.97 11.5705 11.97C7.82451 11.97 4.78778 8.93329 4.78778 5.18733C4.78778 4.80154 4.81999 4.42327 4.88187 4.05506C4.85299 4.08283 4.82315 4.10842 4.79172 4.13227C4.56781 4.30225 4.28894 4.36535 3.73119 4.49155L3.22341 4.60644C1.26067 5.05052 0.279305 5.27257 0.0458206 6.02339C-0.187663 6.77424 0.481373 7.55656 1.81944 9.12121L2.16561 9.52601C2.54584 9.97064 2.73596 10.193 2.82149 10.468C2.90702 10.7431 2.87828 11.0397 2.82079 11.633L2.76846 12.173C2.56616 14.2607 2.46501 15.3045 3.07627 15.7685C3.68753 16.2325 4.60638 15.8095 6.44411 14.9633L6.91954 14.7444C7.44173 14.504 7.70282 14.3838 7.97964 14.3838C8.25645 14.3838 8.51754 14.504 9.03973 14.7444L9.51516 14.9633C11.3529 15.8095 12.2717 16.2325 12.883 15.7685C13.4943 15.3045 13.3931 14.2607 13.1908 12.173L13.1532 11.7844Z" fill="url(#paint0_linear_161_115)"/>
                                                                        <path d="M5.70785 2.72025L5.44635 3.18933C5.15913 3.70459 5.01564 3.96229 4.79172 4.13227C4.82315 4.10842 4.85299 4.08283 4.88187 4.05506C4.81999 4.42327 4.78778 4.80154 4.78778 5.18733C4.78778 8.93329 7.82451 11.97 11.5705 11.97C12.1154 11.97 12.6454 11.9058 13.1532 11.7844L13.1384 11.6329C13.0809 11.0396 13.0521 10.743 13.1377 10.4679C13.2232 10.1929 13.4133 9.97056 13.7935 9.52594L14.1398 9.12113C15.4778 7.55648 16.1468 6.77408 15.9133 6.0233C15.6798 5.27249 14.6985 5.05045 12.7357 4.60636L12.228 4.49147C11.6702 4.36527 11.3913 4.30217 11.1674 4.13219C10.9435 3.96221 10.7999 3.70459 10.5127 3.18934L10.2512 2.72024C9.24041 0.907071 8.73506 0.000488281 7.97955 0.000488281C7.22396 0.000488281 6.71861 0.907079 5.70785 2.72025Z" fill="url(#paint1_linear_161_115)"/>
                                                                        <defs>
                                                                        <linearGradient id="paint0_linear_161_115" x1="11.3994" y1="3.70529" x2="3.7048" y2="13.1098" gradientUnits="userSpaceOnUse">
                                                                        <stop stop-color="#808080"/>
                                                                        <stop offset="1" stop-color="#808080"/>
                                                                        </linearGradient>
                                                                        <linearGradient id="paint1_linear_161_115" x1="11.3994" y1="3.70529" x2="3.7048" y2="13.1098" gradientUnits="userSpaceOnUse">
                                                                        <stop stop-color="#808080"/>
                                                                        <stop offset="1" stop-color="#808080"/>
                                                                        </linearGradient>
                                                                        </defs>
                                                                    </svg>
                                                                </span>
                                                            <?php endif; ?>
                                                        <?php endfor; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ( ! empty( $slider_content ) ) : ?>
                                    <div class="cfdl-content">
                                        <div class="cfdl-desc"><?php echo wp_trim_words( $slider_content, 26, '...' ); ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-pagination-custom"></div>
            </div>
        </div>
        <?php
    }
}
