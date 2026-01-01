<?php
/**
 * Template Name: Page Services
 */
get_header();
?>

<!-- Hero Section -->
<section class="hero" id="hero">
    <div class="hero-background">
        <div class="hero-gradient"></div>
    </div>
    
    <div class="hero-content">
        <div class="container">
            <div class="hero-text">
                <h1><?php echo esc_html(std_get_field('services_hero_title', false, 'Nos services')); ?></h1>
                <p><?php echo esc_html(std_get_field('services_hero_subtitle', false, 'Des solutions complètes pour votre performance')); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Main Services Section -->
<section class="main-services-section section-spacing fade-in-section">
    <div class="container">
        <div class="section-header text-center">
            <h2><?php echo esc_html(std_get_field('services_main_title', false, 'Notre expertise à votre service')); ?></h2>
            <p><?php echo esc_html(std_get_field('services_main_description', false, 'Nous proposons une gamme complète de services pour accompagner votre organisation dans sa transformation et son développement.')); ?></p>
        </div>
        
        <div class="main-services-grid">
            <div class="main-service-card" style="--service-color: #4ecdc4;">
                <div class="service-header">
                    <div class="service-icon">
                        <i class="<?php echo esc_attr(std_get_field('service_main_1_icon', false, 'fas fa-users')); ?>"></i>
                    </div>
                    <h3><?php echo esc_html(std_get_field('service_main_1_title', false, 'Conseil RH')); ?></h3>
                </div>
                <p><?php echo esc_html(std_get_field('service_main_1_description', false, 'Stratégie RH, audit organisationnel, accompagnement au changement et optimisation des processus humains.')); ?></p>
                <ul class="service-features">
                    <li>Audit et diagnostic RH</li>
                    <li>Stratégie de développement</li>
                    <li>Accompagnement au changement</li>
                    <li>Optimisation des processus</li>
                </ul>
                <a href="/contact" class="service-link">
                    En savoir plus <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="main-service-card" style="--service-color: #ff6b35;">
                <div class="service-header">
                    <div class="service-icon">
                        <i class="<?php echo esc_attr(std_get_field('service_main_2_icon', false, 'fas fa-project-diagram')); ?>"></i>
                    </div>
                    <h3><?php echo esc_html(std_get_field('service_main_2_title', false, 'Project Management')); ?></h3>
                </div>
                <p><?php echo esc_html(std_get_field('service_main_2_description', false, 'Gestion de projets complexes, coordination d\'équipes et pilotage de la transformation organisationnelle.')); ?></p>
                <ul class="service-features">
                    <li>Pilotage de projets</li>
                    <li>Coordination d'équipes</li>
                    <li>Gestion des risques</li>
                    <li>Suivi et reporting</li>
                </ul>
                <a href="/contact" class="service-link">
                    En savoir plus <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="main-service-card" style="--service-color: #1a2332;">
                <div class="service-header">
                    <div class="service-icon">
                        <i class="<?php echo esc_attr(std_get_field('service_main_3_icon', false, 'fas fa-shield-alt')); ?>"></i>
                    </div>
                    <h3><?php echo esc_html(std_get_field('service_main_3_title', false, 'Digital & Compliance')); ?></h3>
                </div>
                <p><?php echo esc_html(std_get_field('service_main_3_description', false, 'Transformation digitale, mise en conformité RGPD et optimisation des processus numériques.')); ?></p>
                <ul class="service-features">
                    <li>Transformation digitale</li>
                    <li>Conformité RGPD</li>
                    <li>Automatisation des processus</li>
                    <li>Sécurité des données</li>
                </ul>
                <a href="/contact" class="service-link">
                    En savoir plus <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Vision Section -->
<section class="vision-section section-spacing bg-light fade-in-section">
    <div class="container">
        <div class="section-header text-center">
            <h2><?php echo esc_html(std_get_field('services_vision_title', false, 'Notre approche')); ?></h2>
        </div>
        
        <div class="vision-grid">
            <div class="vision-item">
                <div class="vision-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h4>Analyse</h4>
                <p>Diagnostic approfondi de vos besoins et enjeux</p>
            </div>
            
            <div class="vision-item">
                <div class="vision-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h4>Stratégie</h4>
                <p>Élaboration d'une stratégie sur-mesure</p>
            </div>
            
            <div class="vision-item">
                <div class="vision-icon">
                    <i class="fas fa-cogs"></i>
                </div>
                <h4>Mise en œuvre</h4>
                <p>Accompagnement dans la réalisation</p>
            </div>
            
            <div class="vision-item">
                <div class="vision-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h4>Suivi</h4>
                <p>Mesure des résultats et optimisation continue</p>
            </div>
        </div>
        
        <div class="vision-cta">
            <h3><?php echo esc_html(std_get_field('services_cta_title', false, 'Prêt à transformer votre organisation ?')); ?></h3>
            <p><?php echo esc_html(std_get_field('services_cta_description', false, 'Contactez-nous pour discuter de vos besoins et découvrir comment nous pouvons vous accompagner.')); ?></p>
            <a href="<?php echo esc_url(std_get_field('services_cta_button_url', false, '/contact')); ?>" class="btn btn-primary">
                <?php echo esc_html(std_get_field('services_cta_button_text', false, 'Demander un devis')); ?>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>