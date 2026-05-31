<?php

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;

class JUMAN_Footer_Widget extends Widget_Base {

    public function get_name() {
        return 'juman-footer-widget';
    }

    public function get_title() {
        return __('Juman Footer Section', 'juman');
    }

    public function get_icon() {
        return 'eicon-footer';
    }

    public function get_categories() {
        return ['basic'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Footer Content', 'juman'),
            ]
        );
    
        // Footer Logo
        $this->add_control(
            'footer_logo',
            [
                'label' => __('Footer Logo', 'juman'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => THEME_URL . '/assets/images/logo-ft.svg',
                ],
            ]
        );
    
        // Footer Description
        $this->add_control(
            'footer_description',
            [
                'label' => __('Footer Description', 'juman'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => 'جمعية جمان التعليمية تهدف إلى بناء مستقبل مشرق من خلال التعليم المتقدم.',
            ]
        );
    
        // Menu Links Section 1
        $this->add_control(
            'menu_links_1',
            [
                'label' => __('Menu Links 1', 'juman'),
                'type' => Controls_Manager::REPEATER,
                'prevent_empty' => false,
                'fields' => [
                    [
                        'name' => 'link_text',
                        'label' => __('Link Text', 'juman'),
                        'type' => Controls_Manager::TEXT,
                        'default' => __('من نحن', 'juman'),
                    ],
                    [
                        'name' => 'link_url',
                        'label' => __('Link URL', 'juman'),
                        'type' => Controls_Manager::URL,
                        'placeholder' => __('https://your-link.com', 'juman'),
                        'default' => [
                            'url' => '#',
                        ],
                    ],
                ],
                'title_field' => '{{{ link_text }}}',
            ]
        );
    
        // Menu Links Section 2
        $this->add_control(
            'menu_links_2',
            [
                'label' => __('Menu Links 2', 'juman'),
                'type' => Controls_Manager::REPEATER,
                'prevent_empty' => false,
                'fields' => [
                    [
                        'name' => 'link_text',
                        'label' => __('Link Text', 'juman'),
                        'type' => Controls_Manager::TEXT,
                        'default' => __('آراء المستفيدين', 'juman'),
                    ],
                    [
                        'name' => 'link_url',
                        'label' => __('Link URL', 'juman'),
                        'type' => Controls_Manager::URL,
                        'placeholder' => __('https://your-link.com', 'juman'),
                        'default' => [
                            'url' => '#',
                        ],
                    ],
                ],
                'title_field' => '{{{ link_text }}}',
            ]
        );
    
        // Social Media Links
        $this->add_control(
            'social_links',
            [
                'label' => __('Social Media Links', 'juman'),
                'type' => Controls_Manager::REPEATER,
                'prevent_empty' => false,
                'fields' => [
                    [
                        'name' => 'social_icon',
                        'label' => __('Icon', 'juman'),
                        'type' => Controls_Manager::ICONS,
                        'default' => [
                            'value' => 'fab fa-facebook',
                            'library' => 'fa-brands',
                        ],
                    ],
                    [
                        'name' => 'social_url',
                        'label' => __('URL', 'juman'),
                        'type' => Controls_Manager::URL,
                        'placeholder' => __('https://your-link.com', 'juman'),
                        'default' => [
                            'url' => '#',
                        ],
                    ],
                ],
                'title_field' => '<i class="{{ social_icon.value }}"></i> {{{ social_icon.value }}}',
            ]
        );
    
        // Contact Information
        $this->add_control(
            'contact_address',
            [
                'label' => __('Address', 'juman'),
                'type' => Controls_Manager::TEXT,
                'default' => 'الرياض، السعودية',
            ]
        );
    
        $this->add_control(
            'contact_email',
            [
                'label' => __('Email', 'juman'),
                'type' => Controls_Manager::TEXT,
                'default' => 'info@jaman.edu.sa',
            ]
        );
    
        $this->add_control(
            'contact_phone',
            [
                'label' => __('Phone', 'juman'),
                'type' => Controls_Manager::TEXT,
                'default' => '+966-011-14123123',
            ]
        );
    
        $this->end_controls_section();
    }
    

    protected function render() {
        $settings = $this->get_settings_for_display();
    
        // Footer Logo URL
        $logo_url = !empty($settings['footer_logo']['url']) 
                    ? esc_url($settings['footer_logo']['url']) 
                    : THEME_URL . '/assets/images/logo-ft.svg';
    
        ?>
        <footer id="footer">
            
        <?php 
            if(1 || current_user_can('administrator')):
                
                // Get the donation product ID (first product that has_custom_donate value is 1)
                $donation_product_id = get_posts(array(
                    'post_type' => 'product',
                    'posts_per_page' => 1,
                    'meta_query' => array(
                        array(
                            'key' => 'has_custom_donate',
                            'value' => '1',
                        ),
                    ),
                ))[0]->ID;
                
            ?>
            <div class="modal fade" id=swiftModal>
                <div class="modal-dialog" style="max-width:500px; margin-top: 80px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            <h4 class="modal-title">تبرع سريع</h4>
                        </div>
                        <div class="modal-body">

                            <div class="quick-donation" data-id="<?php echo $donation_product_id;?>">
                                <div class="donation">
                                    <div class="amount">
                                        <span>مبلغ التبرع</span>
                                        <input type="number" name="amount" maxlength="6" step="1" placeholder="مبلغ التبرع" min="1" max="55000" value="20">
                                        <i><?php echo get_woocommerce_currency_symbol(); ?></i>
                                    </div>
                                </div>

                                <div class=buttons>
                                    <button type="button" class="btn-site donate-now"><span>تبرع الآن <i class="fa-solid fa-donate"></i></span></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- <div class="index_anchor left">
                <div href="#" data-toggle="modal" data-target="#swiftModal" class="anchor_swift1 cart_button">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                    <span>تبرع سريع</span>
                </div>
            </div> -->
        <?php endif; ?>

            <div class="container">
                <div class="row">
                    <!-- Footer Logo and Description -->
                    <div class="col-lg-4">
                        <div class="cont-ft wow fadeInUp">
                            <figure class="logo-ft wow fadeInUp">
                                <img src="<?php echo esc_url($logo_url); ?>" alt="الشعار" class="img-fluid">
                            </figure>
                            <p><?php echo esc_html($settings['footer_description']); ?></p>
                        </div>
                    </div>
    
                    <!-- Menu Links Section 1 -->
                    <div class="col-lg-4 col-6">
                        <div class="menu-ft">
                            <ul class="li-ft wow fadeInUp">
                                <?php foreach ($settings['menu_links_1'] as $link): ?>
                                    <li><a href="<?php echo esc_url($link['link_url']['url']); ?>"><?php echo esc_html($link['link_text']); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
    
                    <!-- Menu Links Section 2 -->
                    <!-- <div class="col-lg-3 col-6">
                        <div class="menu-ft">
                            <ul class="li-ft wow fadeInUp">
                                <?php foreach ($settings['menu_links_2'] as $link): ?>
                                    <li><a href="<?php echo esc_url($link['link_url']['url']); ?>"><?php echo esc_html($link['link_text']); ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div> -->
                    
                    <!-- Social Media Links and Contact Info -->
                    <div class="col-lg-4">
                        <!-- <div class="menu-ft">
                            <ul class="payment-methods">
                                <li class="method">
                                    <img src="https://store.tallam.sa/Content/design/images/mada.svg" alt="mada">
                                </li>
                                <li class="method">
                                    <img src="https://store.tallam.sa/Content/design/images/visa.png" alt="visa">
                                </li>
                                    <li class="method">
                                        <img src="https://store.tallam.sa/Content/design/images/apple-pay.svg" alt="apple pay">
                                    </li>
                                <li class="method">
                                    <img src="https://store.tallam.sa/Content/design/images/mastercard.svg" alt="mastercard">
                                </li>
                            </ul>
                        <div> -->
                        <div class="menu-ft">
                            <ul class="social-media">
                                <?php foreach ($settings['social_links'] as $social): ?>
                                    <li><a href="<?php echo esc_url($social['social_url']['url']); ?>">
                                        <?php Icons_Manager::render_icon( $social['social_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                                    </a></li>
                                <?php endforeach; ?>
                            </ul>
                            <ul class="list-contact wow fadeInUp">
                                <li><a href="#"><?php echo esc_html($settings['contact_address']); ?></a></li>
                                <li><a href="mailto:<?php echo esc_html($settings['contact_email']); ?>"><?php echo esc_html($settings['contact_email']); ?></a></li>
                                <li><a href="tel:<?php echo esc_html($settings['contact_phone']); ?>"><?php echo esc_html($settings['contact_phone']); ?></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <?php
    }
    
}
