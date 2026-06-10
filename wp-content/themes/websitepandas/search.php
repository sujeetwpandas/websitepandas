<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Bogarden
 */

get_header();

?>


<section class="case-study-banner">
   <div class="container">
      <div class="banner-section">
         <h1 class="ppc-hero-title">
            <span class="gradient-text">
               Search
            </span>
         </h1>

         <span class="breadcrumb-text">
            Home >  Search
         </span>
      </div>
   </div>
</section>
<section class="blog-section">
   <div class="container">
     <div class="row g-4">
        <div class="col-lg-8">
            <h3 class="page-title">
                <?php printf( esc_html__( 'Search Results for: %s', 'elel' ), '<span>' . get_search_query() . '</span>' ); ?>
            </h3>
        </div>
        <div class="col-lg-4">
        </div>
    </div>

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

                if (have_posts()) :

                     while ( have_posts() ) : the_post(); 
                        get_template_part( 'template-parts/loop', 'post' ); 
                    endwhile; 


               else :
                  echo '<p>No blog posts found.</p>';
               endif;
               ?>


               <div class="blog-pagination">
                  <?php
                  echo paginate_links([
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

<!--
<section class="th-blog-wrapper space-top space-extra-bottom">
	<div class="container">
		    <h2 class="page-title">
				<?php
				printf( esc_html__( 'Search Results for: %s', 'elel' ), '<span>' . get_search_query() . '</span>' );
				?>
			</h2>
		<div class="row">
			<div class="col-xxl-8 col-lg-7">

			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'template-parts/loop', 'post' ); ?>
			<?php endwhile; ?>
			<?php get_template_part( 'template-parts/content', 'paginate' ); ?>
	
			</div>
			<div class="col-xxl-4 col-lg-5">
				<?php get_sidebar(); ?>
			</div>
		</div>
	</div>
</section>
-->
<?php
get_footer();
