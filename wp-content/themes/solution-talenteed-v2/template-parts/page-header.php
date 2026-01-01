<?php
/**
 * Page Header Template Part
 */

$page_title = get_field('page_header_title') ?: get_the_title();
?>

<section class="page-header">
    <div class="page-header-bg">
        <div class="page-header-pattern"></div>
    </div>
    <div class="container">
        <div class="page-header-content">
            <h1><?php echo esc_html($page_title); ?></h1>
            <nav class="breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Home', 'solution-talenteed'); ?></a>
                <?php
                // Vérifier si c'est une page service ou support
                $template = get_page_template_slug();
                if ($template === 'page-service.php' || $template === 'page-support.php') {
                    echo '<span>/</span>';
                    echo '<span>Services</span>';
                } else {
                    // Breadcrumb normal pour les autres pages
                    if (is_page()) {
                        $ancestors = get_post_ancestors(get_the_ID());
                        if ($ancestors) {
                            $ancestors = array_reverse($ancestors);
                            foreach ($ancestors as $ancestor) {
                                echo '<span>/</span>';
                                echo '<a href="' . esc_url(get_permalink($ancestor)) . '">' . esc_html(get_the_title($ancestor)) . '</a>';
                            }
                        }
                    }
                }
                ?>
                <span>/</span>
                <span><?php echo esc_html($page_title); ?></span>
            </nav>
        </div>
    </div>
</section>
