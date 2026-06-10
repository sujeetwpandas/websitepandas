<?php $heading = get_sub_field('highlight_heading'); ?>
<section class="heading-section seo-ranking google-ads-page masterpieces logo-dsgn-page mob-app-bmap">
   <!--  <div class="rght-cir">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/bepart-of.png">
      </div> -->
   <?php if($heading): ?>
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
   <?php endif; ?>
</section>
<?php if(have_rows('highlights')): ?>
<section class="app-dwnld-soaring">
   <div class="container">
      <div class="row">
        <?php while(have_rows('highlights')): the_row(); 
        if($title = get_sub_field('highlight_title')): ?>
         <div class="col-lg-3">
            <div class="soaring-title-list">
               <h3><?php echo $title; ?></h3>
            </div>
         </div>
        <?php endif;
    endwhile; ?> 
      </div>
   </div>
</section>
<?php endif; ?>