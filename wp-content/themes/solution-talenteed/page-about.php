<?php
/**
 * Template Name: Page About
 */
get_header();
?>

<?php get_template_part('template-parts/page-header'); ?>

<!-- About Content -->
<section class="section-spacing">
    <div class="container">
        <div class="about-grid">
            <div class="about-image">
                <?php 
                $story_image = get_field('story_image');
                if ($story_image) : ?>
                    <img src="<?php echo esc_url($story_image['url']); ?>" alt="<?php echo esc_attr($story_image['alt']); ?>">
                <?php endif; ?>
            </div>
            <div class="about-content">
                <?php $story_title = get_field('story_title'); ?>
                <?php if ($story_title) : ?>
                    <h2 class="section-title"><?php echo esc_html($story_title); ?></h2>
                <?php endif; ?>
                <?php 
                $story_text = get_field('story_text');
                if ($story_text) : 
                    echo wp_kses_post($story_text);
                endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<?php if (have_rows('core_values')) : ?>
<section class="core-values section-spacing">
    <div class="container">
        <div class="services-header">
            <?php $values_title = get_field('values_title'); ?>
            <?php if ($values_title) : ?>
                <h2 class="section-title center"><?php echo esc_html($values_title); ?></h2>
            <?php endif; ?>
            <?php $values_intro = get_field('values_intro'); ?>
            <?php if ($values_intro) : ?>
                <p class="mt-3"><?php echo esc_html($values_intro); ?></p>
            <?php endif; ?>
        </div>
        
        <div class="core-values-grid">
            <?php while (have_rows('core_values')) : the_row(); ?>
                <div class="core-value-card">
                    <div class="core-value-image">
                        <?php $image = get_sub_field('image'); ?>
                        <?php if ($image) : ?>
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr(get_sub_field('title')); ?>">
                        <?php endif; ?>
                        <div class="core-value-overlay">
                            <p><?php echo esc_html(get_sub_field('overlay_text')); ?></p>
                        </div>
                    </div>
                    <div class="core-value-content">
                        <h3><?php echo esc_html(get_sub_field('title')); ?></h3>
                        <p><?php echo esc_html(get_sub_field('description')); ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Team Section -->
<?php if (have_rows('team_members')) : ?>
<section class="team-section section-spacing">
    <div class="container">
        <div class="services-header">
            <?php $team_title = get_field('team_title'); ?>
            <?php if ($team_title) : ?>
                <h2 class="section-title center"><?php echo esc_html($team_title); ?></h2>
            <?php endif; ?>
        </div>
        
        <div class="team-grid">
            <?php while (have_rows('team_members')) : the_row(); ?>
                <div class="team-member-card">
                    <div class="team-member-image">
                        <?php $photo = get_sub_field('photo'); ?>
                        <?php if ($photo) : ?>
                            <img src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr(get_sub_field('name')); ?>">
                        <?php endif; ?>
                        <div class="team-member-overlay">
                            <div class="team-member-social">
                                <?php $linkedin = get_sub_field('linkedin'); ?>
                                <?php if ($linkedin) : ?>
                                    <a href="<?php echo esc_url($linkedin); ?>" target="_blank" aria-label="LinkedIn">
                                        <i class="fa-brands fa-linkedin-in"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="team-member-info">
                        <h4><?php echo esc_html(get_sub_field('name')); ?></h4>
                        <span><?php echo esc_html(get_sub_field('position')); ?></span>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php get_template_part('template-parts/cta'); ?>

<?php get_footer(); ?>
