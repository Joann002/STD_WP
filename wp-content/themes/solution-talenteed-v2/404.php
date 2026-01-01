<?php
/**
 * 404 Page Template
 */
get_header();
?>

<section class="page-header">
    <div class="page-header-bg">
        <div class="page-header-pattern"></div>
    </div>
    <div class="container">
        <div class="page-header-content">
            <h1><?php _e('Page Not Found', 'solution-talenteed'); ?></h1>
        </div>
    </div>
</section>

<section class="section-spacing">
    <div class="container" style="text-align: center;">
        <h2 style="font-size: 120px; color: var(--primary); margin-bottom: 20px;">404</h2>
        <p style="font-size: 1.25rem; margin-bottom: 30px;"><?php _e("Sorry, the page you're looking for doesn't exist or has been moved.", 'solution-talenteed'); ?></p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary"><?php _e('Back to Home', 'solution-talenteed'); ?></a>
    </div>
</section>

<?php get_footer(); ?>
