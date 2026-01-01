<?php
/**
 * Template Name: Page Contact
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
                <?php $contact_hero_badge = get_field('contact_hero_badge'); ?>
                <?php if ($contact_hero_badge) : ?>
                    <span class="hero-badge hero-badge-orange"><?php echo esc_html($contact_hero_badge); ?></span>
                <?php endif; ?>
                
                <?php $contact_hero_title = get_field('contact_hero_title'); ?>
                <?php if ($contact_hero_title) : ?>
                    <h1><?php echo esc_html($contact_hero_title); ?></h1>
                <?php endif; ?>
                
                <?php $contact_hero_description = get_field('contact_hero_description'); ?>
                <?php if ($contact_hero_description) : ?>
                    <p><?php echo esc_html($contact_hero_description); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Contact Content Section -->
<section class="contact-content-section section-spacing">
    <div class="container">
        <div class="contact-grid">
            <!-- Coordonnées -->
            <div class="contact-info">
                <?php $contact_coordinates_title = get_field('contact_coordinates_title'); ?>
                <?php if ($contact_coordinates_title) : ?>
                    <h2><?php echo esc_html($contact_coordinates_title); ?></h2>
                <?php endif; ?>
                
                <div class="contact-details">
                    <?php $contact_address = get_field('contact_address'); ?>
                    <?php if ($contact_address) : ?>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Adresse</h4>
                                <p><?php echo nl2br(esc_html($contact_address)); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php $contact_email = get_field('contact_email'); ?>
                    <?php if ($contact_email) : ?>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <h4>Email</h4>
                                <p><a href="mailto:<?php echo esc_attr($contact_email); ?>"><?php echo esc_html($contact_email); ?></a></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Confidentialité -->
                <div class="confidentiality-card">
                    <?php $contact_confidentiality_title = get_field('contact_confidentiality_title'); ?>
                    <?php if ($contact_confidentiality_title) : ?>
                        <h3><?php echo esc_html($contact_confidentiality_title); ?></h3>
                    <?php endif; ?>
                    
                    <?php $contact_confidentiality_text = get_field('contact_confidentiality_text'); ?>
                    <?php if ($contact_confidentiality_text) : ?>
                        <p><?php echo esc_html($contact_confidentiality_text); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Formulaire de Contact -->
            <div class="contact-form-wrapper">
                <?php $contact_form_title = get_field('contact_form_title'); ?>
                <?php if ($contact_form_title) : ?>
                    <h2><?php echo esc_html($contact_form_title); ?></h2>
                <?php endif; ?>
                
                <form class="contact-form" id="contactForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nom *</label>
                            <input type="text" id="name" name="name" required placeholder="Votre nom">
                        </div>
                        <div class="form-group">
                            <label for="company">Entreprise</label>
                            <input type="text" id="company" name="company" placeholder="Nom de votre entreprise">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required placeholder="votre@email.com">
                        </div>
                        <div class="form-group">
                            <label for="subject">Sujet</label>
                            <select id="subject" name="subject">
                                <option value="">Sélectionnez un sujet</option>
                                <option value="conseil-rh">Conseil RH</option>
                                <option value="recrutement">Recrutement</option>
                                <option value="digital">Digital & Automatisation</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" required placeholder="Décrivez votre projet ou votre problématique..." rows="6"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-full">
                        Envoyer ma demande
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>