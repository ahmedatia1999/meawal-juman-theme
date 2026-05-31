<?php

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class JUMAN_Home_Slider_Widget extends Widget_Base {

    public function get_name() {
        return 'juman-home-slider-widget';
    }

    public function get_title() {
        return __('Juman Home Slider', 'juman');
    }

    public function get_icon() {
        return 'eicon-slider-full-screen';
    }

    public function get_categories() {
        return ['basic'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Slider Content', 'juman'),
            ]
        );

        // Slider Items
        $this->add_control(
            'slider_items',
            [
                'label' => __('Slider Items', 'juman'),
                'type' => Controls_Manager::REPEATER,
                'prevent_empty' => false,
                'fields' => [
                    [
                        'name' => 'background_image',
                        'label' => __('Background Image', 'juman'),
                        'type' => Controls_Manager::MEDIA,
                        'default' => [
                            'url' => THEME_URL . '/assets/images/hero.jpg',
                        ],
                    ],
                    [
                        'name' => 'title',
                        'label' => __('Title', 'juman'),
                        'type' => Controls_Manager::TEXT,
                        'default' => __('حقق طموحاتك بالتعليم المتميز', 'juman'),
                    ],
                    [
                        'name' => 'button_text',
                        'label' => __('Button Text', 'juman'),
                        'type' => Controls_Manager::TEXT,
                        'default' => __('قدّم الآن', 'juman'),
                    ],
                    [
                        'name' => 'button_url',
                        'label' => __('Button URL', 'juman'),
                        'type' => Controls_Manager::URL,
                        'placeholder' => __('https://your-link.com', 'juman'),
                        'default' => [
                            'url' => '#',
                        ],
                    ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="section_home">
            <div class="owl-carousel" id="slide-home">
                <?php foreach ($settings['slider_items'] as $item): ?>
                    <div class="item">
                        <div class="bg-hero" style="background-image: url(<?php echo esc_url($item['background_image']['url']); ?>)"></div>
                        <div class="container">
                            <div class="home_txt wow fadeInUp">
                                <h1><?php echo esc_html($item['title']); ?></h1>
                                <a href="<?php echo esc_url($item['button_url']['url']); ?>" class="btn-site">
                                    <span><?php echo esc_html($item['button_text']); ?></span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <!--section_home-->
        <?php
    }
}
