<?php
/**
 * Elementor Card List Widget
 *
 * This widget allows the creation of a customizable list of cards with:
 * - Rating (1-5 stars)
 * - Description (WYSIWYG content)
 * - Full name
 * - Role
 * - Initials
 *
 * Each card can be repeated using the Elementor Repeater control.
 *
 * @package VelocityLaptops
 * @since 1.0.0
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

class Card_List extends Widget_Base {

    /**
     * Get widget name.
     *
     * @return string Widget slug.
     */
    public function get_name() {
        return 'card_list_block';
    }

    /**
     * Get widget title.
     *
     * @return string Widget title.
     */
    public function get_title() {
        return __( 'Card List', 'velocitylaptops' );
    }

    /**
     * Get widget icon.
     *
     * @return string Widget icon class.
     */
    public function get_icon() {
        return 'eicon-post-list';
    }

    /**
     * Get widget keywords.
     *
     * @return array List of keywords.
     */
    public function get_keywords() {
        return [ 'image', 'photo', 'visual'];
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
     * Register widget controls.
     *
     * Uses a Repeater control to allow multiple card entries.
     *
     * @return void
     */
    protected function register_controls() {

        $this->start_controls_section(
            'section_title',
            [
                'label' => esc_html__( 'Card List', 'velocitylaptops' ),
            ]
        );

        $repeater = new Repeater();

        // Rating control (slider 1-5)
        $repeater->add_control(
            'card_rating',
            [
                'label' => esc_html__( 'Rating (1-5)', 'velocitylaptops' ),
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

        // Description control (WYSIWYG)
        $repeater->add_control(
            'card_description',
            [
                'label' => esc_html__( 'Description', 'velocitylaptops' ),
                'type' => Controls_Manager::WYSIWYG,
                'default' => esc_html__( 'Content goes here...', 'velocitylaptops' ),
            ]
        );

        // Full name control
        $repeater->add_control(
            'card_fullname',
            [
                'label' => esc_html__( 'Full Name', 'velocitylaptops' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Full Name', 'velocitylaptops' ),
                'dynamic' => [ 'active' => true ],
                'label_block' => true,
            ]
        );

        // Role control
        $repeater->add_control(
            'card_role',
            [
                'label' => esc_html__( 'Role', 'velocitylaptops' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Role', 'velocitylaptops' ),
                'dynamic' => [ 'active' => true ],
                'label_block' => true,
            ]
        );

        // Initials control
        $repeater->add_control(
            'card_initials',
            [
                'label' => esc_html__( 'Initials', 'velocitylaptops' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'DC', 'velocitylaptops' ),
                'dynamic' => [ 'active' => true ],
                'label_block' => true,
            ]
        );

        // Repeater control to hold all cards
        $this->add_control(
            'card_data',
            [
                'label' => esc_html__( 'Card', 'velocitylaptops' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'card_fullname' => esc_html__( 'Full Name', 'velocitylaptops' ),
                        'card_description' => esc_html__( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'velocitylaptops' ),
                    ],
                    [
                        'card_fullname' => esc_html__( 'Full Name', 'velocitylaptops' ),
                        'card_description' => esc_html__( 'Ut elit tellus, luctus nec ullamcorper mattis.', 'velocitylaptops' ),
                    ],
                ],
                'title_field' => '{{{ card_fullname }}}',
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render widget output on the frontend.
     *
     * Loops through all repeater items and outputs card HTML including:
     * - Rating stars
     * - Description
     * - Initials
     * - Full name and role
     *
     * @return void
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        $card_datas = isset( $settings['card_data'] ) ? $settings['card_data'] : [];

        ?>
        <div class="card-section">
             <?php foreach ( $card_datas as $card_data ) :
                $card_fullname    = $card_data['card_fullname'] ?? '';
                $card_role        = $card_data['card_role'] ?? '';
                $card_description = $card_data['card_description'] ?? '';
                $card_initials    = $card_data['card_initials'] ?? '';
                $card_rating      = isset( $card_data['card_rating']['size'] ) ? intval( $card_data['card_rating']['size'] ) : 0;

                ?>
                <div class="card-inner-wrap">
                    <div class="card-reviews-wrap">
                        <?php if ( $card_rating > 0 ) : ?>
                            <div class="card-rating">
                                <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                    <?php if ( $i <= $card_rating ) : ?>
                                        <span class="star filled">
                                           <svg width="16" height="16" class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                        </span>
                                    <?php else : ?>
                                        <span class="star">
                                            <svg width="16" height="16" class="star" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                        </span>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( ! empty( $card_description ) ) : ?>
                            <div class="card_description"><?php echo wp_kses_post( $card_description ); ?></div>
                        <?php endif; ?>
                        
                        <div class="card-data">
                            <?php if ( ! empty( $card_initials ) ) : ?>
                                <div class="card_initials"><?php echo esc_html( $card_initials ); ?></div>
                            <?php endif; ?>
                            <?php if ( ! empty( $card_fullname ) || ! empty( $card_role ) ) : ?>
                                <div class="card-info">
                                    <?php if ( ! empty( $card_fullname ) ) : ?>
                                        <div class="card_fullname"><?php echo wp_kses_post( $card_fullname ); ?></div>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $card_role ) ) : ?>
                                        <div class="card_role"><?php echo wp_kses_post( $card_role ); ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}
