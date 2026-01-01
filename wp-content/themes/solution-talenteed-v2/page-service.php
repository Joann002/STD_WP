<?php
/**
 * Template Name: Page Services
 */
get_header();
?>

<!-- Hero Section - Dark Background -->
<section class="hero hero-dark" id="hero">
    <div class="hero-background">
        <div class="hero-gradient-dark"></div>
    </div>
    
    <div class="hero-content">
        <div class="container">
            <div class="hero-text">
                <?php $services_hero_badge = get_field('services_hero_badge'); ?>
                <?php if ($services_hero_badge) : ?>
                    <span class="hero-badge hero-badge-orange"><?php echo esc_html($services_hero_badge); ?></span>
                <?php endif; ?>
                
                <?php $services_hero_title = get_field('services_hero_title'); ?>
                <?php if ($services_hero_title) : ?>
                    <h1><?php echo esc_html($services_hero_title); ?></h1>
                <?php endif; ?>
                
                <?php $services_hero_description = get_field('services_hero_description'); ?>
                <?php if ($services_hero_description) : ?>
                    <p><?php echo esc_html($services_hero_description); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Main Services Section -->
<section class="main-services-section section-spacing">
    <div class="container">
        <div class="main-services-grid">
            <?php if (have_rows('services_main_services')) : ?>
                <?php while (have_rows('services_main_services')) : the_row(); ?>
                    <div class="main-service-card" style="--service-color: <?php echo esc_attr(get_sub_field('color')); ?>">
                        <div class="service-header">
                            <div class="service-icon">
                                <i class="<?php echo esc_attr(get_sub_field('icon')); ?>"></i>
                            </div>
                            <h3><?php echo esc_html(get_sub_field('title')); ?></h3>
                        </div>
                        
                        <p><?php echo esc_html(get_sub_field('description')); ?></p>
                        
                        <?php if (have_rows('features')) : ?>
                            <ul class="service-features">
                                <?php while (have_rows('features')) : the_row(); ?>
                                    <li><?php echo esc_html(get_sub_field('text')); ?></li>
                                <?php endwhile; ?>
                            </ul>
                        <?php endif; ?>
                        
                        <?php $service_link = get_sub_field('link'); ?>
                        <?php if ($service_link) : ?>
                            <a href="<?php echo esc_url($service_link['url']); ?>" class="service-link">
                                <?php echo esc_html($service_link['title']); ?>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Vision Section -->
<section class="vision-section section-spacing bg-light">
    <div class="container">
        <div class="section-header text-center">
            <?php $services_vision_title = get_field('services_vision_title'); ?>
            <?php if ($services_vision_title) : ?>
                <h2><?php echo esc_html($services_vision_title); ?></h2>
            <?php endif; ?>
            
            <?php $services_vision_description = get_field('services_vision_description'); ?>
            <?php if ($services_vision_description) : ?>
                <p><?php echo esc_html($services_vision_description); ?></p>
            <?php endif; ?>
        </div>
        
        <div class="vision-grid">
            <?php if (have_rows('services_vision_items')) : ?>
                <?php while (have_rows('services_vision_items')) : the_row(); ?>
                    <div class="vision-item">
                        <div class="vision-icon">
                            <i class="<?php echo esc_attr(get_sub_field('icon')); ?>"></i>
                        </div>
                        <h4><?php echo esc_html(get_sub_field('title')); ?></h4>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
        
        <div class="vision-cta">
            <a href="/contact" class="btn btn-primary">Digital & Compliance</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <div class="cta-text">
                <?php $services_cta_title = get_field('services_cta_title'); ?>
                <?php if ($services_cta_title) : ?>
                    <h2><?php echo esc_html($services_cta_title); ?></h2>
                <?php endif; ?>
                
                <?php $services_cta_description = get_field('services_cta_description'); ?>
                <?php if ($services_cta_description) : ?>
                    <p><?php echo esc_html($services_cta_description); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="cta-buttons">
            <?php $services_cta_button = get_field('services_cta_button'); ?>
            <?php if ($services_cta_button) : ?>
                <a href="<?php echo esc_url($services_cta_button['url']); ?>" class="btn btn-white">
                    <?php echo esc_html($services_cta_button['title']); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
