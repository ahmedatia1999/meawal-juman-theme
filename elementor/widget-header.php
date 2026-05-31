<?php

if (!defined('ABSPATH')) exit; // Exit if accessed directly

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class JUMAN_Header_Widget extends Widget_Base {

    public function get_name() {
        return 'juman-header-widget';
    }

    public function get_title() {
        return __('Juman Header Section', 'juman');
    }

    public function get_icon() {
        return 'eicon-editor-code';
    }

    public function get_categories() {
        return ['basic'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Content', 'juman'),
            ]
        );

        // Logo Image Control
        $this->add_control(
            'logo_image',
            [
                'label' => __('Logo', 'juman'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => THEME_URL . '/assets/images/logo.svg',
                ],
            ]
        );

        // Menu Repeater
        $repeater = new Repeater();

        // Main Menu Item Title
        $repeater->add_control(
            'menu_title',
            [
                'label' => __('Menu Title', 'juman'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Menu Item', 'juman'),
            ]
        );

        // Main Menu Item URL
        $repeater->add_control(
            'menu_url',
            [
                'label' => __('Menu URL', 'juman'),
                'type' => Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'juman'),
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        // Submenu Items
        $repeater->add_control(
            'submenu_items',
            [
                'label' => __('Submenu Items', 'juman'),
                'type' => Controls_Manager::REPEATER,
                'prevent_empty' => false,
                'fields' => [
                    [
                        'name' => 'submenu_title',
                        'label' => __('Submenu Title', 'juman'),
                        'type' => Controls_Manager::TEXT,
                        'default' => __('Submenu Item', 'juman'),
                    ],
                    [
                        'name' => 'submenu_url',
                        'label' => __('Submenu URL', 'juman'),
                        'type' => Controls_Manager::URL,
                        'placeholder' => __('https://your-link.com', 'juman'),
                        'default' => [
                            'url' => '#',
                        ],
                    ],
                ],
                'title_field' => '{{{ submenu_title }}}',
            ]
        );

        $this->add_control(
            'menu_items',
            [
                'label' => __('Menu Items', 'juman'),
                'type' => Controls_Manager::REPEATER,
                'prevent_empty' => false,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'menu_title' => __('Home', 'juman'),
                        'menu_url' => ['url' => '/'],
                        'submenu_items' => [],
                    ],
                ],
                'title_field' => '{{{ menu_title }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // Logo Image URL
        $logo_url = !empty($settings['logo_image']['url']) 
                    ? esc_url($settings['logo_image']['url']) 
                    : THEME_URL . '/assets/images/logo.svg';

        $menu_items = $settings['menu_items'];
        ?>
        <!-- Mobile Menu -->
        <div class="mobile-menu">
            <div class="logo-mobile">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php echo esc_url($logo_url); ?>" alt="Logo">
                </a>
                <div class="close-menu">
                    <button type="button" class="is-closed">
                        <span class="hamb-top"></span>
                        <span class="hamb-middle"></span>
                        <span class="hamb-bottom"></span>
                    </button>
                </div>
            </div>
            <div class="mmenu">
                <ul class="main_menu clearfix">
                    <?php foreach ($menu_items as $item): ?>
                        <li class="<?php echo !empty($item['submenu_items']) ? 'dropdown' : ''; ?>">
                            <a href="<?php echo esc_url($item['menu_url']['url']); ?>" class="<?php echo !empty($item['submenu_items']) ? 'dropdown-toggle' : 'page-scroll'; ?>">
                                <?php echo esc_html($item['menu_title']); ?>
                            </a>
                            <?php if (!empty($item['submenu_items'])): ?>
                                <ul class="dropdown-menu">
                                    <?php foreach ($item['submenu_items'] as $submenu): ?>
                                        <li>
                                            <?php
                                            if($submenu['submenu_url']['url'] == '#') {
                                                ?>
                                                    <div class="submenu-title">
                                                        <?php echo esc_html($submenu['submenu_title']); ?>
                                                    </div>
                                                <?php
                                            } else {
                                                ?>
                                                    <a href="<?php echo esc_url($submenu['submenu_url']['url']); ?>" class="dropdown-item">
                                                        <?php echo esc_html($submenu['submenu_title']); ?>
                                                    </a>
                                                <?php
                                            }
                                            ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <button class="btn-site" style="width: 100%" data-toggle="modal" data-target="#swiftModal" >
                    <span><i class="fa-solid fa-hand-holding-heart"></i> تبرع سريع</span>
                </button>
            </div>
        </div>

        <!-- Desktop Menu -->
        <div class="container desktop-menu">
            <div class="logo-site">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php echo esc_url($logo_url); ?>" alt="Logo">
                </a>
            </div>
            <ul class="main_menu">
                <?php foreach ($menu_items as $item): ?>
                    <li class="<?php echo !empty($item['submenu_items']) ? 'dropdown' : ''; ?>">
                        <a href="<?php echo esc_url($item['menu_url']['url']); ?>" class="<?php echo !empty($item['submenu_items']) ? 'dropdown-toggle' : 'page-scroll'; ?>">
                            <?php echo esc_html($item['menu_title']); ?>
                        </a>
                        <?php if (!empty($item['submenu_items'])): ?>
                            <ul class="dropdown-menu">
                                <?php foreach ($item['submenu_items'] as $submenu): ?>
                                    <li>
                                        <?php
                                        if($submenu['submenu_url']['url'] == '#') {
                                            ?>
                                                <div class="submenu-title">
                                                    <?php echo esc_html($submenu['submenu_title']); ?>
                                                </div>
                                            <?php
                                        } else {
                                            ?>
                                                <a href="<?php echo esc_url($submenu['submenu_url']['url']); ?>" class="dropdown-item">
                                                    <?php echo esc_html($submenu['submenu_title']); ?>
                                                </a>
                                            <?php
                                        }
                                        ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div style="display: flex;align-items: center;gap: 20px;">
                <button class="btn-site d-none d-md-block" style="padding: 0 22px;" data-toggle="modal" data-target="#swiftModal" >
                    <span><i class="fa-solid fa-hand-holding-heart"></i> تبرع سريع</span>
                </button>
                <button class="btn-site d-block d-md-none" style="padding: 0 15px; height: 35px;" data-toggle="modal" data-target="#swiftModal" >
                    <span><i class="fa-solid fa-hand-holding-heart"></i></span>
                </button>
                <button type="button" class="hamburger">
                    <span class="hamb-top"></span>
                    <span class="hamb-middle"></span>
                    <span class="hamb-bottom"></span>
                </button>
            </div>

        </div>


         
        <?php 
            if(1 || current_user_can('administrator')):
        ?>
            <style>
                .index_anchor {
                    position: fixed;
                    z-index: 900;
                    display: flex;
                }

                .index_anchor.right {
                    bottom: 30px;
                    transform: translateY(-50%);
                    right: 0;
                    flex-direction: column;
                    justify-content: center;
                    align-items: flex-start;
                }

                .index_anchor.left {
                    bottom: 30px;
                    transform: translateY(-50%);
                    left: 0;
                    flex-direction: column;
                    justify-content: center;
                    align-items: flex-end;
                }

                .index_anchor.bottom-right {
                    left: 50%;
                    right: 0;
                    bottom: 0;
                }

                .index_anchor.bottom-left {
                    left: 0;
                    right: 50%;
                    justify-content: flex-end;
                    bottom: 0;
                }

                .anchor_swift1 {
                    padding: 5px 5px 5px 10px;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    background: white;
                    position: relative;
                    box-shadow: 2px 2px 8px rgba(0,0,0,.1);
                    border-radius: 100px;
                    cursor: pointer;
                    margin: 10px;
                    transition: all .3s;
                    border: 0;
                    font-weight: bold;
                }

                .anchor_swift1 svg,
                .anchor_swift1 i {
                    background: #d8a25e;
                    color: #fff;
                    margin-left: 10px;
                    width: 35px;
                    height: 35px;
                    border-radius: 50%;
                    font-size: 20px;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                }
                .anchor_swift1 svg {
                    fill: #fff;
                    padding: 6px;
                    box-sizing: border-box !important;
                }

                .modal-content {
                    position: relative;
                    border: 0;
                    border-radius: 6px;
                    box-shadow: 0 3px 9px rgba(0, 0, 0, 0.5);
                    background-clip: padding-box;
                    outline: 0;
                    overflow: hidden;
                }

                .modal-header {
                    background: #d8a25e;
                    background: linear-gradient(45deg, #ebad5e 0, #d8a25e 100%);
                    border: 0;
                    color: white;
                }

                .modal-body {
                    background-color: #fff;
                    position: relative;
                    padding: 15px;
                }

                .modal-title {
                    font-size: 1.6rem;
                    font-weight: bold;
                }

                .modal .close {
                    position: absolute;
                    top: 18px;
                    right: 18px;
                    font-size: 2rem;
                    font-weight: bold;
                    line-height: 1;
                    color: #fff;
                    margin: 0;
                    padding: 0;
                    border: 0;
                    cursor: pointer;
                    background: transparent;
                    opacity: 0.5;
                    transition: opacity 0.3s;
                    -webkit-appearance: none;
                }

                .modal:lang(ar) .close {
                    left: 18px;
                    right: initial;
                }
                
                
                #swiftModal .donation {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    flex-direction: column;
                }

                #swiftModal .donation .amount {
                    display: flex;
                    position: relative;
                    width: 100%;
                    justify-content: center;
                    align-items: center;
                    margin: 10px 0;
                    padding: 5px 20px;
                    color: #b1b1b1;
                    border: 1px solid #e5e5e5;
                    border-radius: 6px;
                }

                #swiftModal .donation .amount input {
                    flex: 1;
                    padding: 5px 10px;
                    direction: ltr;
                }

                #swiftModal .buttons {
                    text-align: center;
                }

                #swiftModal .buttons button {
                    display: inline-block;
                    width: 100%;
                }
            </style>
        <?php endif; ?>
        <!-- End of Header -->
        <?php
    }
}
