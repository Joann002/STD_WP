<?php
/**
 * Template Name: Page d'Accueil V2
 * Front Page Template - Nouvelle version avec design turquoise
 */
get_header();
?>

<!-- Hero Section -->
<section class="hero" id="hero">
    <div class="hero-background">
        <div class="hero-gradient"></div>
    </div>
    
    <div class="hero-content">
        <div class="container">
            <div class="hero-text">
                <?php $hero_badge = get_field('hero_badge'); ?>
                <?php if ($hero_badge) : ?>
                    <span class="hero-badge"><?php echo esc_html($hero_badge); ?></span>
                <?php endif; ?>
                
                <?php $hero_title = get_field('hero_title'); ?>
                <?php if ($hero_title) : ?>
                    <h1><?php echo esc_html($hero_title); ?></h1>
                <?php endif; ?>
                
                <?php $hero_subtitle = get_field('hero_subtitle'); ?>
                <?php if ($hero_subtitle) : ?>
                    <p><?php echo esc_html($hero_subtitle); ?></p>
                <?php endif; ?>
                
                <div class="hero-buttons">
                    <?php $hero_button_1 = get_field('hero_button_1'); ?>
                    <?php if ($hero_button_1) : ?>
                        <a href="<?php echo esc_url($hero_button_1['url']); ?>" class="btn btn-white">
                            <?php echo esc_html($hero_button_1['title']); ?>
                        </a>
                    <?php endif; ?>
                    
                    <?php $hero_button_2 = get_field('hero_button_2'); ?>
                    <?php if ($hero_button_2) : ?>
                        <a href="<?php echo esc_url($hero_button_2['url']); ?>" class="btn btn-outline">
                            <?php echo esc_html($hero_button_2['title']); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Défis Section -->
<section class="challenges-section section-spacing fade-in-section">
    <div class="container">
        <div class="section-header text-center">
            <?php $challenges_title = get_field('challenges_title'); ?>
            <?php if ($challenges_title) : ?>
                <h2><?php echo esc_html($challenges_title); ?></h2>
            <?php endif; ?>
            
            <?php $challenges_subtitle = get_field('challenges_subtitle'); ?>
            <?php if ($challenges_subtitle) : ?>
                <p><?php echo esc_html($challenges_subtitle); ?></p>
            <?php endif; ?>
        </div>
        
        <div class="challenges-grid">
            <?php if (have_rows('challenges_items')) : ?>
                <?php while (have_rows('challenges_items')) : the_row(); ?>
                    <div class="challenge-card">
                        <div class="challenge-icon">
                            <i class="<?php echo esc_attr(get_sub_field('icon')); ?>"></i>
                        </div>
                        <h3><?php echo esc_html(get_sub_field('title')); ?></h3>
                        <p><?php echo esc_html(get_sub_field('description')); ?></p>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section section-spacing bg-light fade-in-section">
    <div class="container">
        <div class="section-header text-center">
            <?php $services_title = get_field('services_title'); ?>
            <?php if ($services_title) : ?>
                <h2><?php echo esc_html($services_title); ?></h2>
            <?php endif; ?>
            
            <?php $services_subtitle = get_field('services_subtitle'); ?>
            <?php if ($services_subtitle) : ?>
                <p><?php echo esc_html($services_subtitle); ?></p>
            <?php endif; ?>
        </div>
        
        <div class="services-grid">
            <?php if (have_rows('services_items')) : ?>
                <?php while (have_rows('services_items')) : the_row(); ?>
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="<?php echo esc_attr(get_sub_field('icon')); ?>"></i>
                        </div>
                        <h3><?php echo esc_html(get_sub_field('title')); ?></h3>
                        <p><?php echo esc_html(get_sub_field('description')); ?></p>
                        
                        <?php $service_link = get_sub_field('link'); ?>
                        <?php if ($service_link) : ?>
                            <a href="<?php echo esc_url($service_link['url']); ?>" class="service-link">
                                <?php echo esc_html($service_link['title']); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section fade-in-section">
    <div class="container">
        <div class="cta-content">
            <div class="cta-text">
                <?php $cta_title = get_field('cta_title'); ?>
                <?php if ($cta_title) : ?>
                    <h2><?php echo esc_html($cta_title); ?></h2>
                <?php endif; ?>
                
                <?php $cta_description = get_field('cta_description'); ?>
                <?php if ($cta_description) : ?>
                    <p><?php echo esc_html($cta_description); ?></p>
                <?php endif; ?>
            </div>
            
            <?php if (have_rows('cta_stats')) : ?>
                <div class="cta-stats">
                    <?php while (have_rows('cta_stats')) : the_row(); ?>
                        <div class="stat-item">
                            <span class="stat-number"><?php echo esc_html(get_sub_field('number')); ?></span>
                            <span class="stat-label"><?php echo esc_html(get_sub_field('label')); ?></span>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="cta-buttons">
            <?php $cta_button = get_field('cta_button'); ?>
            <?php if ($cta_button) : ?>
                <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn btn-white">
                    <?php echo esc_html($cta_button['title']); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>