<?php
/**
 * Template Name: Page Business Cases
 */
get_header();
?>

<?php get_template_part('template-parts/page-header'); ?>

<!-- Business Cases Section -->
<section class="section-spacing">
    <div class="container">
        <div class="business-cases-grid">
            <?php if (have_rows('business_cases')) : ?>
                <?php while (have_rows('business_cases')) : the_row(); ?>
                    <div class="business-case-card">
                        <div class="business-case-image">
                            <?php $image = get_sub_field('image'); ?>
                            <?php if ($image) : ?>
                                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr(get_sub_field('title')); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="business-case-content">
                            <h3><?php echo esc_html(get_sub_field('title')); ?></h3>
                            <p class="problem-label"><strong><?php _e('Problem Statement', 'solution-talenteed'); ?></strong></p>
                            <p><?php echo esc_html(get_sub_field('problem')); ?></p>
                            
                            <div class="accordion-modern">
                                <?php if (get_sub_field('objectives')) : ?>
                                    <div class="accordion-item">
                                        <button class="accordion-header">
                                            <span><?php _e('Objectives and Benefits', 'solution-talenteed'); ?></span>
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                        <div class="accordion-content">
                                            <?php echo wp_kses_post(get_sub_field('objectives')); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (get_sub_field('analysis')) : ?>
                                    <div class="accordion-item">
                                        <button class="accordion-header">
                                            <span><?php _e('Analysis of Options', 'solution-talenteed'); ?></span>
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                        <div class="accordion-content">
                                            <?php echo wp_kses_post(get_sub_field('analysis')); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (get_sub_field('recommendation')) : ?>
                                    <div class="accordion-item">
                                        <button class="accordion-header">
                                            <span><?php _e('Recommendation', 'solution-talenteed'); ?></span>
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                        <div class="accordion-content">
                                            <?php echo wp_kses_post(get_sub_field('recommendation')); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/cta'); ?>

<?php get_footer(); ?>
