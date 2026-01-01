<?php
/**
 * Template Name: Page d'Accueil
 * Front Page Template
 */
get_header();
?>

<!-- Hero Section -->
<section class="hero" id="hero">
    <div class="hero-background">
        <?php 
        $hero_slides = get_field('hero_slides');
        if ($hero_slides) :
            $first_slide = $hero_slides[0];
        ?>
            <img src="<?php echo esc_url($first_slide['image']['url']); ?>" alt="" id="heroImage" class="hero-slide active">
            <img src="<?php echo esc_url($first_slide['image']['url']); ?>" alt="" id="heroImageNext" class="hero-slide">
        <?php endif; ?>
        <div class="hero-pattern"></div>
    </div>
    
    <div class="hero-content">
        <?php 
        $hero_title = get_field('hero_title');
        $hero_subtitle = get_field('hero_subtitle');
        $hero_btn_1 = get_field('hero_button_1');
        $hero_btn_2 = get_field('hero_button_2');
        ?>
        <?php if ($hero_title) : ?>
            <h1 class="animate-fadeInUp"><?php echo esc_html($hero_title); ?></h1>
        <?php endif; ?>
        <?php if ($hero_subtitle) : ?>
            <p class="animate-fadeInUp animate-delay-2"><?php echo esc_html($hero_subtitle); ?></p>
        <?php endif; ?>
        <div class="hero-buttons animate-fadeInUp animate-delay-3">
            <?php if ($hero_btn_1) : ?>
                <a href="<?php echo esc_url($hero_btn_1['url']); ?>" class="btn btn-white"><?php echo esc_html($hero_btn_1['title']); ?></a>
            <?php endif; ?>
            <?php if ($hero_btn_2) : ?>
                <a href="<?php echo esc_url($hero_btn_2['url']); ?>" class="btn btn-outline" style="border-color: white; color: white;"><?php echo esc_html($hero_btn_2['title']); ?></a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if ($hero_slides && count($hero_slides) > 1) : ?>
        <div class="hero-dots">
            <?php foreach ($hero_slides as $index => $slide) : ?>
                <span class="<?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>"></span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- About Section -->
<section class="about-section section-spacing">
    <div class="container">
        <div class="about-grid">
            <div class="about-image">
                <?php 
                $about_image = get_field('about_image');
                if ($about_image) : ?>
                    <img src="<?php echo esc_url($about_image['url']); ?>" alt="<?php echo esc_attr($about_image['alt']); ?>">
                <?php endif; ?>
            </div>
            <div class="about-content">
                <?php $about_title = get_field('about_title'); ?>
                <?php if ($about_title) : ?>
                    <h2 class="section-title"><?php echo esc_html($about_title); ?></h2>
                <?php endif; ?>
                <?php 
                $about_text = get_field('about_text');
                if ($about_text) : 
                    echo wp_kses_post($about_text);
                endif; ?>
                <?php 
                $about_link = get_field('about_link');
                if ($about_link) : ?>
                    <a href="<?php echo esc_url($about_link['url']); ?>" class="btn btn-primary"><?php echo esc_html($about_link['title']); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section section-spacing">
    <div class="container">
        <div class="services-header">
            <?php $services_title = get_field('services_title'); ?>
            <?php if ($services_title) : ?>
                <h2 class="section-title center"><?php echo esc_html($services_title); ?></h2>
            <?php endif; ?>
            <?php $services_subtitle = get_field('services_subtitle'); ?>
            <?php if ($services_subtitle) : ?>
                <p class="mt-3"><?php echo esc_html($services_subtitle); ?></p>
            <?php endif; ?>
        </div>
        
        <div class="services-grid">
            <?php if (have_rows('services_list')) : ?>
                <?php while (have_rows('services_list')) : the_row(); ?>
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
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<?php get_template_part('template-parts/testimonials'); ?>

<?php get_footer(); ?>
