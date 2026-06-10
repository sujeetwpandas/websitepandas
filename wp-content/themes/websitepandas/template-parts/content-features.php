<?php
$heading = get_sub_field('featureheading');
$type = get_sub_field('select_style'); 
if($type == 'gray'){
    $class= 'app-features-section';
}else{
    $class= 'app-solution-section';
}
?>
<section class="heading-section seo-ranking google-ads-page masterpieces logo-dsgn-page mob-app-feat">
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
<?php if(have_rows('featurelist')): ?>
<section class="<?php echo $class; ?>">
   <div class="container">
      <div class="befre-pd">
         <div class="features-wrapper">
            <div class="row g-0">
               <?php while(have_rows('featurelist')): the_row(); 
                    $icon = get_sub_field('featureicon');
                    $title = get_sub_field('featuretitle');
               ?>
               <!-- Item -->
               <div class="col-md-4 feature-item">
                    <?php if($icon): ?>
                        <img src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>">
                    <?php endif; ?>
                    <h5><?php echo $title; ?></h5>
               </div>
               <?php endwhile; ?>
            </div>
         </div>
      </div>
   </div>
</section>
<?php endif; ?>