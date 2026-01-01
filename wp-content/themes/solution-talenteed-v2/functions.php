<?php
/**
 * Solution Talenteed Theme Functions
 */

if (!defined('ABSPATH')) exit;

define('STD_VERSION', '2.0.0');
define('STD_DIR', get_template_directory());
define('STD_URI', get_template_directory_uri());

// Inclure la configuration du thème
require_once STD_DIR . '/theme-config.php';

/**
 * Theme Setup
 */
function std_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
    add_theme_support('custom-logo');
    
    register_nav_menus([
        'primary' => __('Menu Principal', 'solution-talenteed'),
        'footer'  => __('Menu Footer', 'solution-talenteed'),
    ]);
}
add_action('after_setup_theme', 'std_theme_setup');

/**
 * Enqueue Scripts & Styles
 */
function std_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap', [], null);
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', [], '6.5.1');
    
    // Theme Styles
    wp_enqueue_style('std-modern-style', STD_URI . '/assets/css/modern-style.css', [], STD_VERSION);
    wp_enqueue_style('std-modern-responsive', STD_URI . '/assets/css/modern-responsive.css', ['std-modern-style'], STD_VERSION);
    wp_enqueue_style('std-modern-pages', STD_URI . '/assets/css/modern-pages.css', ['std-modern-style'], STD_VERSION);
    
    // Theme Script
    wp_enqueue_script('std-modern-script', STD_URI . '/assets/js/modern-script.js', [], STD_VERSION, true);
}
add_action('wp_enqueue_scripts', 'std_enqueue_assets');

/**
 * ACF Options Page
 */
if (function_exists('acf_add_options_page')) {
    acf_add_options_page([
        'page_title' => 'Options du Thème',
        'menu_title' => 'Options Thème',
        'menu_slug'  => 'theme-options',
        'capability' => 'edit_posts',
        'redirect'   => false,
        'icon_url'   => 'dashicons-admin-customizer',
        'position'   => 2,
    ]);
    
    acf_add_options_sub_page([
        'page_title'  => 'Informations de Contact',
        'menu_title'  => 'Contact',
        'parent_slug' => 'theme-options',
    ]);
    
    acf_add_options_sub_page([
        'page_title'  => 'Réseaux Sociaux',
        'menu_title'  => 'Réseaux Sociaux',
        'parent_slug' => 'theme-options',
    ]);
}

/**
 * Custom Walker for Navigation Menu
 */
class STD_Nav_Walker extends Walker_Nav_Menu {
    function start_lvl(&$output, $depth = 0, $args = null) {
        $output .= '<ul class="dropdown">';
    }
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = empty($item->classes) ? [] : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes);
        
        $li_class = $has_children ? 'nav-item' : '';
        $output .= '<li class="' . esc_attr($li_class) . '">';
        
        $a_class = '';
        if (in_array('current-menu-item', $classes) || in_array('current-menu-ancestor', $classes)) {
            $a_class = 'active';
        }
        
        $output .= '<a href="' . esc_url($item->url) . '" class="' . esc_attr($a_class) . '">';
        $output .= esc_html($item->title);
        
        if ($has_children && $depth === 0) {
            $output .= ' <i class="fa-solid fa-chevron-down" style="font-size: 10px; margin-left: 5px;"></i>';
        }
        
        $output .= '</a>';
    }
}

/**
 * Helper: Get Theme Option
 */
function std_get_option($field, $default = '') {
    if (function_exists('get_field')) {
        $value = get_field($field, 'option');
        return $value ? $value : $default;
    }
    return $default;
}

/**
 * Helper: Get Field with Default
 */
function std_get_field($field, $post_id = false, $default = '') {
    if (function_exists('get_field')) {
        $value = get_field($field, $post_id);
        return $value ? $value : $default;
    }
    return $default;
}
