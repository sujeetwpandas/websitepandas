<?php get_header(); ?>

<section class="case-study-banner">
   <div class="container">
      <div class="banner-section">
		<h1 class="ppc-hero-title"><span class="gradient-text"><?php the_title(); ?></span></h1>
        <span class="breadcrumb-text"> Home > <?php the_title(); ?></span>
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
			<?php if(has_post_thumbnail()): ?>
				<img src="<?php the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>" width="100%">
			<?php endif; ?>
			<h2><?php the_title(); ?></h2>
			<?php the_content(); ?>
		</div>

		<!-- SIDEBAR -->
		<?php get_sidebar(); ?>

      </div>
   </div>
</section>

<?php get_footer(); ?>