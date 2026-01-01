<!-- Footer -->
<footer class="footer">
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                        <img src="<?php echo STD_URI; ?>/assets/images/logo-white.png" alt="<?php bloginfo('name'); ?>" width="180">
                    </a>
                    <p>Nous accompagnons la performance humaine, opérationnelle et digitale des organisations au Luxembourg et en Grande Région.</p>
                    <div class="footer-social">
                        <a href="#" target="_blank" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" target="_blank" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <div class="footer-links-widget">
                    <h4 class="footer-title">Navigation</h4>
                    <ul class="footer-links">
                        <li><a href="/">Accueil</a></li>
                        <li><a href="/services">Nos services</a></li>
                        <li><a href="/skillsplanq">SkillsPlanq</a></li>
                        <li><a href="/a-propos">À propos</a></li>
                        <li><a href="/contact">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-links-widget">
                    <h4 class="footer-title">Services</h4>
                    <ul class="footer-links">
                        <li><a href="/services/conseil-rh">Conseil RH</a></li>
                        <li><a href="/services/project-management">Project Management</a></li>
                        <li><a href="/services/digital-compliance">Digital & Compliance</a></li>
                        <li><a href="/services/restructuration">Restructuration</a></li>
                    </ul>
                </div>
                
                <div class="footer-contact-widget">
                    <h4 class="footer-title">Contact</h4>
                    <ul class="footer-contact">
                        <li>
                            <i class="fa-solid fa-location-dot"></i>
                            <span>57 avenue de la gare<br>L-1611 Luxembourg</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-envelope"></i>
                            <a href="mailto:contact@solutiontalenteed.com">contact@solutiontalenteed.com</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Tous droits réservés.</p>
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