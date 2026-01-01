<?php
/**
 * Template Name: Page À Propos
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
                <?php $about_hero_badge = get_field('about_hero_badge'); ?>
                <?php if ($about_hero_badge) : ?>
                    <span class="hero-badge hero-badge-orange"><?php echo esc_html($about_hero_badge); ?></span>
                <?php endif; ?>
                
                <?php $about_hero_title = get_field('about_hero_title'); ?>
                <?php if ($about_hero_title) : ?>
                    <h1><?php echo esc_html($about_hero_title); ?></h1>
                <?php endif; ?>
                
                <?php $about_hero_description = get_field('about_hero_description'); ?>
                <?php if ($about_hero_description) : ?>
                    <p><?php echo esc_html($about_hero_description); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Main Content Section -->
<section class="about-main-section section-spacing">
    <div class="container">
        <div class="about-main-grid">
            <div class="about-main-content">
                <?php $about_main_title = get_field('about_main_title'); ?>
                <?php if ($about_main_title) : ?>
                    <h2><?php echo esc_html($about_main_title); ?></h2>
                <?php endif; ?>
                
                <?php $about_main_content = get_field('about_main_content'); ?>
                <?php if ($about_main_content) : ?>
                    <div class="about-content-text">
                        <?php echo wp_kses_post($about_main_content); ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="about-stats-card">
                <?php if (have_rows('about_stats')) : ?>
                    <div class="stats-grid">
                        <?php while (have_rows('about_stats')) : the_row(); ?>
                            <div class="stat-item">
                                <span class="stat-number"><?php echo esc_html(get_sub_field('number')); ?></span>
                                <span class="stat-label"><?php echo esc_html(get_sub_field('label')); ?></span>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="values-section section-spacing bg-light">
    <div class="container">
        <div class="section-header text-center">
            <?php $about_values_title = get_field('about_values_title'); ?>
            <?php if ($about_values_title) : ?>
                <h2><?php echo esc_html($about_values_title); ?></h2>
            <?php endif; ?>
        </div>
        
        <div class="values-grid">
            <?php if (have_rows('about_values')) : ?>
                <?php while (have_rows('about_values')) : the_row(); ?>
                    <div class="value-card">
                        <div class="value-icon">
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

<!-- Why Choose Us Section -->
<section class="why-section section-spacing">
    <div class="container">
        <div class="why-grid">
            <div class="why-content">
                <?php $about_why_title = get_field('about_why_title'); ?>
                <?php if ($about_why_title) : ?>
                    <h2><?php echo esc_html($about_why_title); ?></h2>
                <?php endif; ?>
                
                <?php if (have_rows('about_why_items')) : ?>
                    <ul class="why-list">
                        <?php while (have_rows('about_why_items')) : the_row(); ?>
                            <li>
                                <i class="fas fa-check"></i>
                                <?php echo esc_html(get_sub_field('text')); ?>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php endif; ?>
            </div>
            
            <div class="team-card">
                <?php $about_team_title = get_field('about_team_title'); ?>
                <?php if ($about_team_title) : ?>
                    <h3><?php echo esc_html($about_team_title); ?></h3>
                <?php endif; ?>
                
                <?php if (have_rows('about_team_items')) : ?>
                    <div class="team-items">
                        <?php while (have_rows('about_team_items')) : the_row(); ?>
                            <div class="team-item">
                                <div class="team-icon">
                                    <i class="<?php echo esc_attr(get_sub_field('icon')); ?>"></i>
                                </div>
                                <div class="team-content">
                                    <h5><?php echo esc_html(get_sub_field('title')); ?></h5>
                                    <p><?php echo esc_html(get_sub_field('description')); ?></p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <div class="cta-text">
                <h2>Envie d'en savoir plus ?</h2>
                <p>Contactez-nous pour découvrir comment nous pouvons vous accompagner dans vos projets.</p>
            </div>
        </div>
        <div class="cta-buttons">
            <a href="/contact" class="btn btn-white">Nous contacter</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>