<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1967d2">
    <meta name="msapplication-navbutton-color" content="#1967d2">
    <meta name="apple-mobile-web-app-status-bar-style" content="#1967d2">
    
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Loading -->
<div class="loader-wrapper" id="loader">
    <div class="loader"></div>
</div>

<!-- Header -->
<header class="header" id="header">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div></div>
            <div class="social-icons">
                <?php 
                $facebook = std_get_option('facebook_url');
                $linkedin = std_get_option('linkedin_url');
                ?>
                <?php if ($facebook) : ?>
                    <a href="<?php echo esc_url($facebook); ?>" target="_blank" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                <?php endif; ?>
                <?php if ($linkedin) : ?>
                    <a href="<?php echo esc_url($linkedin); ?>" target="_blank" aria-label="LinkedIn">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Main Navigation -->
    <nav class="main-nav">
        <div class="container">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <?php 
                $logo = std_get_option('site_logo');
                if ($logo) : ?>
                    <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php bloginfo('name'); ?>" width="180">
                <?php endif; ?>
            </a>
            
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-menu',
                'menu_id'        => 'navMenu',
                'walker'         => new STD_Nav_Walker(),
                'fallback_cb'    => false,
            ]);
            ?>
            
            <div class="menu-toggle" id="menuToggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
</header>

<!-- Menu Overlay (Mobile) -->
<div class="menu-overlay" id="menuOverlay"></div>
