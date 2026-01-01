<?php
/**
 * Configuration du thème Solution Talenteed V2
 * Centralise les couleurs et paramètres du design
 */

if (!defined('ABSPATH')) exit;

/**
 * Configuration des couleurs du thème
 */
class STD_Theme_Config {
    
    /**
     * Couleurs principales du thème V2
     */
    public static function get_colors() {
        return [
            'primary' => '#4ecdc4',
            'primary_hover' => '#3bb5ad',
            'primary_selected' => '#45b8b0',
            'secondary' => '#4ecdc4',
            'secondary_hover' => '#3bb5ad',
            'success' => '#34a853',
            'success_hover' => '#2f994b',
            'warning' => '#e20b32',
            'background' => '#f5f7fc',
            'white' => '#ffffff',
            'black' => '#202124',
            'border' => '#ecedf2',
            'text_color' => '#696969',
            'title_color' => '#202124',
            'sub_title_color' => '#1a2b48',
        ];
    }
    
    /**
     * Configuration des sections de la page d'accueil
     */
    public static function get_homepage_config() {
        return [
            'hero' => [
                'badge' => 'Solution Talenteed',
                'title' => 'Nous accompagnons la performance humaine de votre organisation',
                'subtitle' => 'Conseil RH | Recrutement | Digital & Automatisation | Optimisation',
                'button_1' => [
                    'text' => 'Nous contacter',
                    'url' => '/contact',
                    'class' => 'btn-white'
                ],
                'button_2' => [
                    'text' => 'Nos services',
                    'url' => '/services',
                    'class' => 'btn-outline'
                ]
            ],
            'challenges' => [
                'title' => 'Nous comprenons vos défis',
                'subtitle' => 'Nous vous accompagnons dans vos enjeux de performance humaine',
                'items' => [
                    [
                        'icon' => 'fas fa-users',
                        'title' => 'Recrutement',
                        'description' => 'Identifier et attirer les meilleurs talents pour votre organisation avec des méthodes éprouvées'
                    ],
                    [
                        'icon' => 'fas fa-chart-line',
                        'title' => 'Performance',
                        'description' => 'Optimiser la performance individuelle et collective de vos équipes grâce à nos outils d\'évaluation'
                    ],
                    [
                        'icon' => 'fas fa-cogs',
                        'title' => 'Transformation',
                        'description' => 'Accompagner votre transformation digitale et organisationnelle avec une approche personnalisée'
                    ]
                ]
            ],
            'services' => [
                'title' => 'Nos services',
                'subtitle' => 'Des solutions adaptées à vos besoins spécifiques',
                'items' => [
                    [
                        'icon' => 'fas fa-search',
                        'title' => 'Conseil RH',
                        'description' => 'Stratégie RH, audit organisationnel, accompagnement au changement et optimisation des processus',
                        'link' => '/services/conseil-rh'
                    ],
                    [
                        'icon' => 'fas fa-user-tie',
                        'title' => 'Talent Management',
                        'description' => 'Recrutement, évaluation, développement des compétences et gestion des carrières',
                        'link' => '/services/talent-management'
                    ]
                ]
            ],
            'cta' => [
                'title' => 'Pourquoi nous faire confiance ?',
                'description' => 'Plus de 15 ans d\'expérience dans l\'accompagnement des organisations dans leur transformation RH et digitale. Nous avons aidé des centaines d\'entreprises à optimiser leur performance humaine.',
                'stats' => [
                    [
                        'number' => '15',
                        'label' => 'Années d\'expérience'
                    ]
                ],
                'button' => [
                    'text' => 'Prendre rendez-vous',
                    'url' => '/contact',
                    'class' => 'btn-white'
                ]
            ]
        ];
    }
    
    /**
     * Configuration des breakpoints responsive
     */
    public static function get_breakpoints() {
        return [
            'xs' => '414px',
            'sm' => '576px',
            'md' => '768px',
            'lg' => '992px',
            'xl' => '1200px'
        ];
    }
    
    /**
     * Configuration des animations
     */
    public static function get_animations() {
        return [
            'duration' => '0.8s',
            'easing' => 'ease-out',
            'delays' => [
                'short' => '0.2s',
                'medium' => '0.4s',
                'long' => '0.6s'
            ]
        ];
    }
}

/**
 * Helper function pour récupérer une couleur
 */
function std_get_color($color_name) {
    $colors = STD_Theme_Config::get_colors();
    return isset($colors[$color_name]) ? $colors[$color_name] : '';
}

/**
 * Helper function pour récupérer la config de la homepage
 */
function std_get_homepage_config($section = null) {
    $config = STD_Theme_Config::get_homepage_config();
    return $section ? (isset($config[$section]) ? $config[$section] : []) : $config;
}