<?php
/**
 * Template Name: Page SkillsPlanq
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
                <?php $sp_hero_badge = get_field('sp_hero_badge'); ?>
                <?php if ($sp_hero_badge) : ?>
                    <span class="hero-badge hero-badge-orange"><?php echo esc_html($sp_hero_badge); ?></span>
                <?php endif; ?>
                
                <?php $sp_hero_title = get_field('sp_hero_title'); ?>
                <?php if ($sp_hero_title) : ?>
                    <h1><?php echo esc_html($sp_hero_title); ?></h1>
                <?php endif; ?>
                
                <?php $sp_hero_description = get_field('sp_hero_description'); ?>
                <?php if ($sp_hero_description) : ?>
                    <p><?php echo esc_html($sp_hero_description); ?></p>
                <?php endif; ?>
                
                <div class="hero-buttons">
                    <?php $sp_hero_button = get_field('sp_hero_button'); ?>
                    <?php if ($sp_hero_button) : ?>
                        <a href="<?php echo esc_url($sp_hero_button['url']); ?>" class="btn btn-orange">
                            <?php echo esc_html($sp_hero_button['title']); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- What is SkillsPlanq Section -->
<section class="what-section section-spacing">
    <div class="container">
        <div class="section-header text-center">
            <?php $sp_what_title = get_field('sp_what_title'); ?>
            <?php if ($sp_what_title) : ?>
                <h2><?php echo esc_html($sp_what_title); ?></h2>
            <?php endif; ?>
            
            <?php $sp_what_description = get_field('sp_what_description'); ?>
            <?php if ($sp_what_description) : ?>
                <p><?php echo esc_html($sp_what_description); ?></p>
            <?php endif; ?>
        </div>
        
        <div class="features-grid">
            <?php if (have_rows('sp_features')) : ?>
                <?php while (have_rows('sp_features')) : the_row(); ?>
                    <div class="feature-card">
                        <div class="feature-number">
                            <?php echo esc_html(get_sub_field('number')); ?>
                        </div>
                        <h3><?php echo esc_html(get_sub_field('title')); ?></h3>
                        <p><?php echo esc_html(get_sub_field('description')); ?></p>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Accompagnement Section -->
<section class="accompagnement-section section-spacing bg-light">
    <div class="container">
        <div class="section-header text-center">
            <?php $sp_accompagnement_title = get_field('sp_accompagnement_title'); ?>
            <?php if ($sp_accompagnement_title) : ?>
                <h2><?php echo esc_html($sp_accompagnement_title); ?></h2>
            <?php endif; ?>
        </div>
        
        <div class="accompagnement-grid">
            <?php if (have_rows('sp_accompagnement_items')) : ?>
                <?php while (have_rows('sp_accompagnement_items')) : the_row(); ?>
                    <div class="accompagnement-card">
                        <div class="accompagnement-icon">
                            <i class="<?php echo esc_attr(get_sub_field('icon')); ?>"></i>
                        </div>
                        <h4><?php echo esc_html(get_sub_field('title')); ?></h4>
                        <p><?php echo esc_html(get_sub_field('description')); ?></p>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="benefits-section section-spacing">
    <div class="container">
        <div class="section-header text-center">
            <?php $sp_benefits_title = get_field('sp_benefits_title'); ?>
            <?php if ($sp_benefits_title) : ?>
                <h2><?php echo esc_html($sp_benefits_title); ?></h2>
            <?php endif; ?>
        </div>
        
        <div class="benefits-grid">
            <?php if (have_rows('sp_benefits_items')) : ?>
                <?php while (have_rows('sp_benefits_items')) : the_row(); ?>
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="<?php echo esc_attr(get_sub_field('icon')); ?>"></i>
                        </div>
                        <h4><?php echo esc_html(get_sub_field('title')); ?></h4>
                        <p><?php echo esc_html(get_sub_field('description')); ?></p>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <div class="cta-text">
                <?php $sp_cta_title = get_field('sp_cta_title'); ?>
                <?php if ($sp_cta_title) : ?>
                    <h2><?php echo esc_html($sp_cta_title); ?></h2>
                <?php endif; ?>
                
                <?php $sp_cta_description = get_field('sp_cta_description'); ?>
                <?php if ($sp_cta_description) : ?>
                    <p><?php echo esc_html($sp_cta_description); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="cta-buttons">
            <?php $sp_cta_button = get_field('sp_cta_button'); ?>
            <?php if ($sp_cta_button) : ?>
                <a href="<?php echo esc_url($sp_cta_button['url']); ?>" class="btn btn-white">
                    <?php echo esc_html($sp_cta_button['title']); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>