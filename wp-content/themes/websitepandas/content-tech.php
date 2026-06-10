<?php if($heading = get_sub_field('tech_heading')): ?>
<section class="heading-section seo-ranking google-ads-page masterpieces logo-dsgn-page mob-app-lgmastr">
   <!--  <div class="rght-cir">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/bepart-of.png">
      </div> -->
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <h2 class="revenue-title fnt-60">
               <?php echo $heading; ?>
            </h2>
            <div class="devider">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
         </div>
      </div>
   </div>
</section>
<?php endif;

if(have_rows('tech_list')): ?>
<section class="tech-stack-section">
   <div class="container">
      <div class="tech-wrapper">
         <div class="row g-0">
            <?php while(have_rows('tech_list')): the_row(); 
            if($image = get_sub_field('tech_image')): ?>
            <!-- Row 1 -->
            <div class="col-md-3 tech-item">
               <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
            </div>
           <?php endif;
         endwhile; ?>
         </div>
      </div>
   </div>
</section>
<?php endif; ?>