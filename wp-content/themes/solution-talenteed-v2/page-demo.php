<?php
/**
 * Template Name: Demo V2
 * Page de démonstration du nouveau design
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
                <span class="hero-badge">Solution Talenteed</span>
                <h1>Nous accompagnons la performance humaine de votre organisation</h1>
                <p>Conseil RH | Recrutement | Digital & Automatisation | Optimisation</p>
                <div class="hero-buttons">
                    <a href="#contact" class="btn btn-white">Nous contacter</a>
                    <a href="#services" class="btn btn-outline">Nos services</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Défis Section -->
<section class="challenges-section section-spacing" id="defis">
    <div class="container">
        <div class="section-header text-center">
            <h2>Nous comprenons vos défis</h2>
            <p>Nous vous accompagnons dans vos enjeux de performance humaine</p>
        </div>
        
        <div class="challenges-grid">
            <div class="challenge-card">
                <div class="challenge-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Recrutement</h3>
                <p>Identifier et attirer les meilleurs talents pour votre organisation avec des méthodes éprouvées</p>
            </div>
            
            <div class="challenge-card">
                <div class="challenge-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Performance</h3>
                <p>Optimiser la performance individuelle et collective de vos équipes grâce à nos outils d'évaluation</p>
            </div>
            
            <div class="challenge-card">
                <div class="challenge-icon">
                    <i class="fas fa-cogs"></i>
                </div>
                <h3>Transformation</h3>
                <p>Accompagner votre transformation digitale et organisationnelle avec une approche personnalisée</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section section-spacing bg-light" id="services">
    <div class="container">
        <div class="section-header text-center">
            <h2>Nos services</h2>
            <p>Des solutions adaptées à vos besoins spécifiques</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3>Conseil RH</h3>
                <p>Stratégie RH, audit organisationnel, accompagnement au changement et optimisation des processus</p>
                <a href="#" class="service-link">En savoir plus</a>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3>Talent Management</h3>
                <p>Recrutement, évaluation, développement des compétences et gestion des carrières</p>
                <a href="#" class="service-link">En savoir plus</a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section" id="contact">
    <div class="container">
        <div class="cta-content">
            <div class="cta-text">
                <h2>Pourquoi nous faire confiance ?</h2>
                <p>Plus de 15 ans d'expérience dans l'accompagnement des organisations dans leur transformation RH et digitale. Nous avons aidé des centaines d'entreprises à optimiser leur performance humaine.</p>
            </div>
            <div class="cta-stats">
                <div class="stat-item">
                    <span class="stat-number">15+</span>
                    <span class="stat-label">Années d'expérience</span>
                </div>
            </div>
        </div>
        <div class="cta-buttons">
            <a href="/contact" class="btn btn-white">Prendre rendez-vous</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>