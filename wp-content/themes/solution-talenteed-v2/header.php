<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#4ecdc4">
    <meta name="msapplication-navbutton-color" content="#4ecdc4">
    <meta name="apple-mobile-web-app-status-bar-style" content="#4ecdc4">
    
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
                <a href="#" target="_blank" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="#" target="_blank" aria-label="LinkedIn">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Main Navigation -->
    <nav class="main-nav">
        <div class="container">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <img src="<?php echo STD_URI; ?>/assets/images/logo.png" alt="<?php bloginfo('name'); ?>" width="180">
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