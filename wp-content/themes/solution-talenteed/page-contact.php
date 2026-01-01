<?php
/**
 * Template Name: Page Contact
 */
get_header();
?>

<?php get_template_part('template-parts/page-header'); ?>

<!-- Contact Section -->
<section class="contact-section section-spacing">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Info -->
            <div class="contact-info">
                <?php $contact_info_title = get_field('contact_info_title'); ?>
                <?php if ($contact_info_title) : ?>
                    <h3><?php echo esc_html($contact_info_title); ?></h3>
                <?php endif; ?>
                <?php $contact_info_text = get_field('contact_info_text'); ?>
                <?php if ($contact_info_text) : ?>
                    <p class="mb-4"><?php echo esc_html($contact_info_text); ?></p>
                <?php endif; ?>
                
                <?php $address = std_get_option('contact_address'); ?>
                <?php if ($address) : ?>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="contact-info-text">
                            <h4><?php _e('Our Office', 'solution-talenteed'); ?></h4>
                            <p><?php echo nl2br(esc_html($address)); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php $email = std_get_option('contact_email'); ?>
                <?php if ($email) : ?>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="contact-info-text">
                            <h4><?php _e('Email Us', 'solution-talenteed'); ?></h4>
                            <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php $phone = std_get_option('contact_phone'); ?>
                <?php if ($phone) : ?>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="contact-info-text">
                            <h4><?php _e('Call Us', 'solution-talenteed'); ?></h4>
                            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="footer-social mt-4">
                    <?php 
                    $facebook = std_get_option('facebook_url');
                    $linkedin = std_get_option('linkedin_url');
                    ?>
                    <?php if ($facebook) : ?>
                        <a href="<?php echo esc_url($facebook); ?>" target="_blank" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($linkedin) : ?>
                        <a href="<?php echo esc_url($linkedin); ?>" target="_blank" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form">
                <?php $form_title = get_field('form_title'); ?>
                <?php if ($form_title) : ?>
                    <h3><?php echo esc_html($form_title); ?></h3>
                <?php endif; ?>
                <?php 
                $form_shortcode = get_field('contact_form_shortcode');
                if ($form_shortcode) {
                    echo do_shortcode($form_shortcode);
                }
                ?>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<?php $map_url = get_field('google_map_url'); ?>
<?php if ($map_url) : ?>
<section class="map-section">
    <iframe 
        src="<?php echo esc_url($map_url); ?>"
        width="100%" 
        height="400" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</section>
<?php endif; ?>

<?php get_footer(); ?>
