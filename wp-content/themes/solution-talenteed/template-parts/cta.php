<?php
/**
 * CTA Section Template Part
 */

$cta_title = get_field('cta_title');
$cta_text = get_field('cta_text');
$cta_button = get_field('cta_button');

if ($cta_title || $cta_text || $cta_button) :
?>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <?php if ($cta_title) : ?>
                <h2><?php echo esc_html($cta_title); ?></h2>
            <?php endif; ?>
            <?php if ($cta_text) : ?>
                <p><?php echo esc_html($cta_text); ?></p>
            <?php endif; ?>
            <?php if ($cta_button) : ?>
                <a href="<?php echo esc_url($cta_button['url']); ?>" class="btn btn-white"><?php echo esc_html($cta_button['title']); ?></a>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>
