<?php
/* Template Name: Template Case Study */

get_header();
?>

<section class="case-study-banner">
   <div class="container">
      <div class="banner-section">
         <h1 class="ppc-hero-title">
            <span class="gradient-text">
               Case <span class="gradient-text">Studies</span>
            </span>
         </h1>

         <span class="breadcrumb-text">
            Home > <?php the_title(); ?>
         </span>
      </div>
   </div>
</section>

<section class="case-study-items-section">
   <div class="container">

      <div class="row">

         <?php
         $args = [
            'post_type'      => 'case_studies',
            'posts_per_page' => -1,
         ];

         $cases = new WP_Query($args);

         if ($cases->have_posts()) :

            while ($cases->have_posts()) :
               $cases->the_post();
         ?>

               <div class="col-lg-4">
                  <div class="case-item-bx">

                     <?php if (has_post_thumbnail()) : ?>
                        <img src="<?php echo esc_url(get_the_post_thumbnail_url()); ?>" alt="<?php the_title_attribute(); ?>">
                     <?php endif; ?>

                     <p><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></p>

                     <span>
                        <?php echo ucfirst(esc_html(get_the_author())); ?> |
                        <?php echo esc_html(get_the_date('M d, Y')); ?>
                     </span>

                  </div>
               </div>

         <?php
            endwhile;

            wp_reset_postdata();

         else :
            echo '<p>No case studies found.</p>';

         endif;
         ?>

      </div>
   </div>
</section>

<?php get_footer(); ?>