<?php
/**
 * Single Post Template
 */
get_header();
?>

<?php get_template_part('template-parts/page-header'); ?>

<main id="main-content">
    <div class="container section-spacing">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail" style="margin-bottom: 30px;">
                            <?php the_post_thumbnail('large', ['style' => 'width: 100%; height: auto; border-radius: 12px;']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="entry-meta" style="margin-bottom: 20px; color: var(--text-light);">
                        <span><i class="fa-regular fa-calendar"></i> <?php echo get_the_date(); ?></span>
                        <span style="margin-left: 20px;"><i class="fa-regular fa-user"></i> <?php the_author(); ?></span>
                    </div>
                    
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                    
                    <?php
                    $tags = get_the_tags();
                    if ($tags) : ?>
                        <div class="post-tags" style="margin-top: 30px;">
                            <strong><?php _e('Tags:', 'solution-talenteed'); ?></strong>
                            <?php foreach ($tags as $tag) : ?>
                                <a href="<?php echo get_tag_link($tag->term_id); ?>" style="margin-left: 10px; color: var(--primary);">#<?php echo $tag->name; ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
