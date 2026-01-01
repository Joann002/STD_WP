<?php
/**
 * Testimonials Section Template Part
 */

$testimonials = get_field('testimonials');
if ($testimonials && is_array($testimonials)) :
?>

<section class="testimonials-section section-spacing">
    <div class="container">
        <div class="testimonials-wrapper">
            <div class="testimonials-header">
                <?php $testimonials_title = get_field('testimonials_title'); ?>
                <?php if ($testimonials_title) : ?>
                    <h2 class="section-title center" style="color: white;"><?php echo esc_html($testimonials_title); ?></h2>
                <?php endif; ?>
            </div>
            
            <div class="testimonial-slider" id="testimonialSlider">
                <?php foreach ($testimonials as $index => $testimonial) : ?>
                    <div class="testimonial-card" data-testimonial="<?php echo $index; ?>" <?php echo $index > 0 ? 'style="display: none;"' : ''; ?>>
                        <div class="testimonial-quote">
                            <p><?php echo esc_html($testimonial['text']); ?></p>
                        </div>
                        <div class="testimonial-author">
                            <h4><?php echo esc_html($testimonial['name']); ?></h4>
                            <span><?php echo esc_html($testimonial['position']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="testimonial-controls">
                <?php foreach ($testimonials as $index => $testimonial) : ?>
                    <button class="testimonial-dot <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>" aria-label="Testimonial <?php echo $index + 1; ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
