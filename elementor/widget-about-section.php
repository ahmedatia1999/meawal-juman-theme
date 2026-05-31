<?php

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class JUMAN_About_Section_Widget extends Widget_Base {

    public function get_name() {
        return 'juman-about-section-widget';
    }

    public function get_title() {
        return __('Juman About Section', 'juman');
    }

    public function get_icon() {
        return 'eicon-post-content';
    }

    public function get_categories() {
        return ['basic'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('About Section Content', 'juman'),
            ]
        );

        // Section Title
        $this->add_control(
            'section_title',
            [
                'label' => __('Section Title', 'juman'),
                'type' => Controls_Manager::TEXT,
                'default' => __('من نحن', 'juman'),
            ]
        );

        // Section Description
        $this->add_control(
            'section_description',
            [
                'label' => __('Section Description', 'juman'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('جمعية جمان التعليمية تسعى لتقديم أفضل الخدمات التعليمية وتعزيز فرص التعلم من أجل مجتمع واعٍ ومتطور.', 'juman'),
            ]
        );

        // Vision
        $this->add_control(
            'vision_title',
            [
                'label' => __('Vision Title', 'juman'),
                'type' => Controls_Manager::TEXT,
                'default' => __('رؤيتنا', 'juman'),
            ]
        );

        $this->add_control(
            'vision_description',
            [
                'label' => __('Vision Description', 'juman'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('نسعى لتحقيق مجتمع معرفي وواعٍ من خلال دعم التعليم وتنمية المواهب.', 'juman'),
            ]
        );

        // Mission
        $this->add_control(
            'mission_title',
            [
                'label' => __('Mission Title', 'juman'),
                'type' => Controls_Manager::TEXT,
                'default' => __('مهمتنا', 'juman'),
            ]
        );

        $this->add_control(
            'mission_description',
            [
                'label' => __('Mission Description', 'juman'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('توفير برامج تعليمية ذات جودة عالية للوصول إلى أجيال قادرة على إحداث التغيير الإيجابي في المجتمع.', 'juman'),
            ]
        );

        // About Image
        $this->add_control(
            'about_image',
            [
                'label' => __('About Image', 'juman'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => THEME_URL . '/assets/images/about.png',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        ?>
        <style>
            .about_content {
                display: flex;
                height: 100%;
                align-items: center;
            }
        </style>
        <div class="section_about">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="about_content">
                            <div>
                            <div class="sec_head wow fadeInUp">
                                <h2><?php echo esc_attr($settings['section_title']); ?></h2>
                                <p><?php echo esc_attr($settings['section_description']); ?></p>
                            </div>
                            <div class="dta-about wow fadeInUp">
                                <div>
                                    <span class="with_line"><?php echo esc_attr($settings['vision_title']); ?></span>
                                    <p><?php echo esc_attr($settings['vision_description']); ?></p>
                                </div>
                                <div>
                                    <span class="with_line"><?php echo esc_attr($settings['mission_title']); ?></span>
                                    <p><?php echo esc_attr($settings['mission_description']); ?></p>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="thumb-about wow fadeInUp">
                            <img src="<?php echo esc_url($settings['about_image']['url']); ?>" alt="<?php esc_attr_e('صورة عن الجمعية', 'juman'); ?>" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--section_about-->
        <?php
    }
}
