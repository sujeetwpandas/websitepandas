<section class="blog-section">
   <div class="container">

      <div class="heading-wrap">
         <h2 class="revenue-title insp">
            Latest Blog Posts
         </h2>

         <div class="heading-underline">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png" alt="">
         </div>
      </div>

      <div class="row g-4">

         <!-- BLOG POSTS -->
         <div class="col-lg-8">
            <div class="row">

               <?php
               $args = [
                  'post_type'      => 'post',
                  'posts_per_page' => 6,
                  'post_status'    => 'publish',
               ];

               $blog_query = new WP_Query($args);

               if ($blog_query->have_posts()) :

                  while ($blog_query->have_posts()) :
                     $blog_query->the_post();
               ?>

                     <div class="col-md-6 mb-4">
                        <div class="case-item-bx">

                           <a href="<?php the_permalink(); ?>">

                              <?php if (has_post_thumbnail()) : ?>
                                 <img src="<?php echo esc_url(get_the_post_thumbnail_url()); ?>" alt="<?php the_title_attribute(); ?>">
                              <?php endif; ?>

                           </a>

                           <p>
                              <a href="<?php the_permalink(); ?>">
                                 <?php the_title(); ?>
                              </a>
                           </p>

                           <span>
                              <?php echo esc_html(get_the_author()); ?> |
                              <?php echo esc_html(get_the_date('F d, Y')); ?>
                           </span>

                        </div>
                     </div>

               <?php
                  endwhile;

                  wp_reset_postdata();

               else :
                  echo '<p>No blog posts found.</p>';
               endif;
               ?>

            </div>
         </div>

         <!-- SIDEBAR -->
         <div class="col-lg-4 sidebar-area">

            <!-- SEARCH -->
            <div class="sidebar-box">
               <div class="search-box">
                  <?php get_search_form(); ?>
               </div>
            </div>

            <!-- CATEGORIES -->
            <div class="sidebar-box">

               <div class="sidebar-title">FILTERS</div>

               <ul class="filter-list">

                  <?php
                  $categories = get_categories();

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
                  'meta_key'       => 'post_views_count',
                  'orderby'        => 'meta_value_num',
                  'order'          => 'DESC',
               ];

               $popular_query = new WP_Query($popular_args);

               if ($popular_query->have_posts()) :

                  while ($popular_query->have_posts()) :
                     $popular_query->the_post();
               ?>

                     <div class="popular-post">

                        <a href="<?php the_permalink(); ?>">

                           <?php if (has_post_thumbnail()) : ?>
                              <img src="<?php echo esc_url(get_the_post_thumbnail_url()); ?>" alt="<?php the_title_attribute(); ?>">
                           <?php endif; ?>

                           <h5><?php the_title(); ?></h5>

                        </a>

                     </div>

               <?php
                  endwhile;

                  wp_reset_postdata();

               endif;
               ?>

            </div>

            <!-- NEWSLETTER -->
            <div class="newsletter-box">

               <h3>Subscribe to our Newsletter</h3>

               <p>
                  Join our community and get expert advice,
                  industry updates, and actionable tips delivered straight to your inbox.
               </p>

               <?php //echo do_shortcode('[contact-form-7 id="YOUR_FORM_ID"]'); ?>

               <input type="email" placeholder="Enter your Email">
               <button>Subscribe Now</button>
               
            </div>

         </div>

      </div>
   </div>
</section>