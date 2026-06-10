<?php
/* Template Name: Template Blog */

get_header();
?>
<style>
   .blog-pagination{
    margin-top:40px;
    text-align:center;
   }

   .blog-pagination .page-numbers{
      display:inline-block;
      padding:10px 15px;
      margin:0 5px;
      border:1px solid #ddd;
      text-decoration:none;
      color:#333;
      border-radius:4px;
   }

   .blog-pagination .current{
      background:#000;
      color:#fff;
      border-color:#000;
   }

   .blog-pagination .prev,
   .blog-pagination .next{
      font-weight:600;
   }
</style>
<?php
$term = get_queried_object();
?>
<section class="case-study-banner">
   <div class="container">
      <div class="banner-section">
         <h1 class="ppc-hero-title">
            <span class="gradient-text">
               <?php echo esc_html( $term->name ); ?>
            </span>
         </h1>

         <span class="breadcrumb-text">
            Home >  <?php echo esc_html( $term->name ); ?>
         </span>
      </div>
   </div>
</section>
<section class="blog-section">
   <div class="container">

     <!--
      <div class="heading-wrap">
         <h2 class="revenue-title insp">
            Latest Blog Posts
         </h2>

         <div class="heading-underline">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png" alt="">
         </div>
      </div>
    -->
      <div class="row g-4">

         <!-- BLOG POSTS -->
         <div class="col-lg-8">
            <div class="row">

               <?php

               $paged = ( get_query_var('paged') ) ? get_query_var('paged') : 1;

               $args = [
                  'post_type'      => 'post',
                  'posts_per_page' => 8,
                  'post_status'    => 'publish',
                  'paged'          => $paged,
                  'tax_query'      => [
                        [
                            'taxonomy' => $term->taxonomy, // dynamically get taxonomy
                            'field'    => 'slug',          // use slug to match
                            'terms'    => $term->slug,     // current term slug
                        ]
                    ],
                ];

               $blog_query = new WP_Query($args);

               if ($blog_query->have_posts()) :

                while ($blog_query->have_posts()) : $blog_query->the_post();
                    get_template_part( 'template-parts/loop', 'post' );
                endwhile;

                wp_reset_postdata();

               else :
                  echo '<p>No blog posts found.</p>';
               endif;
               ?>


               <div class="blog-pagination">
                  <?php
                  echo paginate_links([
                     'total'     => $blog_query->max_num_pages,
                     'current'   => max(1, get_query_var('paged')),
                     'prev_text' => '&laquo; Prev',
                     'next_text' => 'Next &raquo;',
                  ]);
                  ?>
               </div>



            </div>
         </div>

        <!-- SIDEBAR -->
        <?php get_sidebar(); ?> 

      </div>
   </div>
</section>
<?php get_footer(); ?>