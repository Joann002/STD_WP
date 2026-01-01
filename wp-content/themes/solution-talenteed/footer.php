<!-- Footer -->
<footer class="footer">
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                        <?php 
                        $footer_logo = std_get_option('footer_logo');
                        if ($footer_logo) : ?>
                            <img src="<?php echo esc_url($footer_logo['url']); ?>" alt="<?php bloginfo('name'); ?>" width="180">
                        <?php endif; ?>
                    </a>
                    <p><?php echo esc_html(std_get_option('footer_description', 'Our expert advice, tailored to a fast-changing global market, enables us to serve both Luxembourg-based and international clients across various sectors.')); ?></p>
                    <div class="footer-social">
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
                
                <div class="footer-links-widget">
                    <h4 class="footer-title"><?php _e('Explore', 'solution-talenteed'); ?></h4>
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'footer-links',
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    ]);
                    ?>
                </div>
                
                <div class="footer-links-widget">
                    <h4 class="footer-title"><?php _e('Services', 'solution-talenteed'); ?></h4>
                    <?php if (have_rows('footer_services', 'option')) : ?>
                        <ul class="footer-links">
                            <?php while (have_rows('footer_services', 'option')) : the_row(); ?>
                                <li>
                                    <a href="<?php echo esc_url(get_sub_field('link')); ?>">
                                        <?php echo esc_html(get_sub_field('title')); ?>
                                    </a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                
                <div class="footer-contact-widget">
                    <h4 class="footer-title"><?php _e('Contact', 'solution-talenteed'); ?></h4>
                    <ul class="footer-contact">
                        <?php $address = std_get_option('contact_address'); ?>
                        <?php if ($address) : ?>
                            <li>
                                <i class="fa-solid fa-location-dot"></i>
                                <span><?php echo nl2br(esc_html($address)); ?></span>
                            </li>
                        <?php endif; ?>
                        
                        <?php $email = std_get_option('contact_email'); ?>
                        <?php if ($email) : ?>
                            <li>
                                <i class="fa-solid fa-envelope"></i>
                                <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                            </li>
                        <?php endif; ?>
                        
                        <?php $phone = std_get_option('contact_phone'); ?>
                        <?php if ($phone) : ?>
                            <li>
                                <i class="fa-solid fa-phone"></i>
                                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php _e('All rights reserved.', 'solution-talenteed'); ?></p>
        </div>
    </div>
</footer>

<!-- Scroll to Top -->
<button class="scroll-top" id="scrollTop" aria-label="Scroll to top">
    <i class="fa-solid fa-chevron-up"></i>
</button>

<?php wp_footer(); ?>
</body>
</html>
