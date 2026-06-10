<?php 
$heading = get_sub_field('csheading');
$title   = get_sub_field('cstitle');
$content = get_sub_field('cscontent');
$button  = get_sub_field('csbutton');
$ids     = get_sub_field('select_case_study');

$args = [
    'post_type'      => 'case-study',
    'post__in'       => $ids,
    'orderby'        => 'post__in',
    'posts_per_page' => 2,
];

$cases = new WP_Query($args);
?>

<section class="real-results-section py-5">
    <div class="container">

        <?php if ($heading): ?>
            <div class="heading-wrap">
                <h2 class="revenue-title insp">
                    <?php echo esc_html($heading); ?>
                </h2>

                <div class="heading-underline">
                    <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/underline.png'); ?>" alt="Underline">
                </div>
            </div>
        <?php endif; ?>

        <div class="row align-items-center g-4">

            <!-- Left Content -->
            <div class="col-lg-4">
                <div class="real-results-content">

                    <?php if ($title): ?>
                        <h2 class="real-results-title">
                            <?php echo $title; ?>
                        </h2>
                    <?php endif; ?>

                    <?php if ($content): ?>
                        <p class="real-results-text">
                            <?php echo esc_html($content); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($button): ?>
                        <a href="<?php echo esc_url($button['url']); ?>" 
                           target="<?php echo esc_attr($button['target']); ?>" 
                           class="real-results-btn">

                            <span class="btn-icon">➜</span>

                            <?php echo esc_html($button['title']); ?>
                        </a>
                    <?php endif; ?>

                </div>
            </div>

            <!-- Right Cards -->
            <div class="col-lg-8">
                <div class="row g-4">

                    <?php if ($cases->have_posts()): ?>

                        <?php while ($cases->have_posts()): $cases->the_post(); ?>

                            <div class="col-md-6">
                                <div class="real-results-card">

                                    <?php if (has_post_thumbnail()): ?>
                                        <div class="real-results-image">
                                            <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>" 
                                                 alt="<?php echo esc_attr(get_the_title()); ?>">
                                        </div>
                                    <?php endif; ?>

                                    <div class="real-results-card-content">

                                        <h3>
                                            <?php the_title(); ?>
                                        </h3>

                                        <div class="real-results-footer">
                                            <a href="<?php the_permalink(); ?>">
                                                Read More
                                            </a>

                                            <span class="arrow-circle">➜</span>
                                        </div>

                                    </div>

                                </div>
                            </div>

                        <?php endwhile; ?>

                        <?php wp_reset_postdata(); ?>

                    <?php else: ?>

                        <div class="col-12">
                            <p>No case studies found.</p>
                        </div>

                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</section>