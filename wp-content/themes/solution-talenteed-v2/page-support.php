<?php
/**
 * Template Name: Page Support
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

<!-- Support Cards Section -->
<?php if (have_rows('support_cards')) : ?>
<section class="section-spacing">
    <div class="container">
        <div class="support-cards-grid">
            <?php $card_index = 0; ?>
            <?php while (have_rows('support_cards')) : the_row(); ?>
                <?php 
                $card_index++;
                $is_full = get_sub_field('full_width'); 
                // Forcer la 3ème carte en full width
                $force_full = ($card_index == 3);
                ?>
                <div class="support-card<?php echo ($is_full == 1 || $is_full === true || $force_full) ? ' support-card-full' : ''; ?>">
                    <?php $image = get_sub_field('image'); ?>
                    <?php if ($image) : ?>
                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr(get_sub_field('title')); ?>">
                    <?php endif; ?>
                    <div class="support-card-content">
                        <h3><?php echo esc_html(get_sub_field('title')); ?></h3>
                        <?php echo wp_kses_post(get_sub_field('content')); ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php get_template_part('template-parts/cta'); ?>

<?php get_footer(); ?>