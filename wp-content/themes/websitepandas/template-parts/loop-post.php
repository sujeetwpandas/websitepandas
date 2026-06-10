<div class="col-md-6 mb-4">
    <div class="case-item-bx">
        <a href="<?php the_permalink(); ?>">
            <?php if (has_post_thumbnail()) : ?>
                <img src="<?php echo esc_url(get_the_post_thumbnail_url()); ?>" alt="<?php the_title_attribute(); ?>">
            <?php endif; ?>
        </a>
        <p><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></p>
        <span>
            <?php echo esc_html(ucfirst(get_the_author())); ?> |
            <?php echo esc_html(get_the_date('F d, Y')); ?>
        </span>
    </div>
</div>