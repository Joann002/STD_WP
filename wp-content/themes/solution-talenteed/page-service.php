<?php
/**
 * Template Name: Page Service
 */
get_header();
?>

<?php get_template_part('template-parts/page-header'); ?>

<!-- Consulting Section -->
<?php 
$consulting_title = get_field('consulting_title');
$consulting_text = get_field('consulting_text');
if ($consulting_title || $consulting_text) : 
?>
<section class="consulting-section section-spacing">
    <div class="container">
        <div class="consulting-banner">
            <?php if ($consulting_title) : ?>
                <h3 class="consulting-title"><?php echo esc_html($consulting_title); ?></h3>
            <?php endif; ?>
            <?php if ($consulting_text) : ?>
                <p class="consulting-text"><?php echo esc_html($consulting_text); ?></p>
            <?php endif; ?>
            <?php 
            $consulting_button = get_field('consulting_button');
            if ($consulting_button) : ?>
                <a href="<?php echo esc_url($consulting_button['url']); ?>" class="btn btn-primary consulting-button"><?php echo esc_html($consulting_button['title']); ?></a>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Service Details Sections -->
<?php if (have_rows('service_sections')) : ?>
    <?php $index = 0; ?>
    <?php while (have_rows('service_sections')) : the_row(); ?>
        <section class="service-detail section-spacing" <?php echo $index % 2 === 1 ? 'style="background: var(--background);"' : ''; ?>>
            <div class="container">
                <div class="service-detail-grid <?php echo $index % 2 === 1 ? 'reverse' : ''; ?>">
                    <div class="service-detail-image">
                        <?php $image = get_sub_field('image'); ?>
                        <?php if ($image) : ?>
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr(get_sub_field('title')); ?>">
                        <?php endif; ?>
                    </div>
                    <div class="service-detail-content">
                        <h2><?php echo esc_html(get_sub_field('title')); ?></h2>
                        <?php echo wp_kses_post(get_sub_field('content')); ?>
                    </div>
                </div>
            </div>
        </section>
        <?php $index++; ?>
    <?php endwhile; ?>
<?php endif; ?>

<!-- Solutions Grid (optional) -->
<?php if (have_rows('solutions_grid')) : ?>
<section class="services-section section-spacing">
    <div class="container">
        <div class="services-header">
            <?php $solutions_title = get_field('solutions_title'); ?>
            <?php if ($solutions_title) : ?>
                <h2 class="section-title center"><?php echo esc_html($solutions_title); ?></h2>
            <?php endif; ?>
        </div>
        
        <div class="services-grid">
            <?php while (have_rows('solutions_grid')) : the_row(); ?>
                <div class="service-card">
                    <div class="service-icon">
                        <?php $icon = get_sub_field('icon'); ?>
                        <?php if ($icon) : ?>
                            <img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr(get_sub_field('title')); ?>">
                        <?php endif; ?>
                    </div>
                    <h3><?php echo esc_html(get_sub_field('title')); ?></h3>
                    <p><?php echo esc_html(get_sub_field('description')); ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php get_template_part('template-parts/cta'); ?>

<?php get_footer(); ?>
