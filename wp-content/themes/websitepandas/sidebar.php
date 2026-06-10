<!-- SIDEBAR -->
<div class="col-lg-4 sidebar-area">

    <!-- SEARCH -->
    <div class="sidebar-box">
        <form action="<?php echo esc_url(home_url()); ?>">
            <div class="search-box">
                <input type="text" name="s" placeholder="Search...">
                <button>⌕</button>
            </div>
        </form>
    </div>

    <!-- CATEGORIES -->
    <div class="sidebar-box">

        <div class="sidebar-title">FILTERS</div>

        <ul class="filter-list">

            <?php
            
            $categories = get_categories([
                /*
                'orderby' => 'term_id',
                'order'   => 'DESC',
                */
                'orderby' => 'name',
                    'order'   => 'ASC',
            ]);

            foreach ($categories as $category) :
            ?>

                <li>
                <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
                    <?php echo esc_html($category->name); ?>
                </a>
                </li>

            <?php endforeach; ?>

        </ul>

    </div>


    <!-- POPULAR POSTS -->
    <div class="sidebar-box">

        <div class="sidebar-title">POPULAR POSTS</div>

        <?php
        $popular_args = [
            'post_type'      => 'post',
            'posts_per_page' => 3,
            //'meta_key'       => 'post_views_count',
            //'orderby'        => 'meta_value_num',
            //'order'          => 'DESC',
        ];

        $popular_query = new WP_Query($popular_args);

        if ($popular_query->have_posts()) :

        while ($popular_query->have_posts()) :
            $popular_query->the_post(); ?>
            <div class="popular-post">
                <?php if (has_post_thumbnail()) : ?>
                    <img src="<?php echo esc_url(get_the_post_thumbnail_url()); ?>" alt="<?php the_title_attribute(); ?>">
                <?php endif; ?>
                <h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
            </div>
        <?php
        endwhile; wp_reset_postdata();
        endif;
        ?>
    </div>

    <?php
        $title = get_field('newsletter_title','option');
        $form = get_field('newsletter_form','option');
        $content = get_sub_field('newsletter_content');
    ?>
    <!-- NEWSLETTER -->
    <div class="newsletter-box">
        <?php if($title): ?>
            <h3><?php echo $title; ?></h3>
        <?php endif;

        echo $content;

        if($form){
            echo do_shortcode($form);
        }
        
        ?>
        
        <!--
        <input type="email" placeholder="Enter your Email">
        <button>Subscribe Now</button>
        -->
    </div>

</div>