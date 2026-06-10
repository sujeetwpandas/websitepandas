<?php
$heading = get_sub_field('banner_heading');
$content = get_sub_field('banner_content');
$image = get_sub_field('banner_image');
$button = get_sub_field('banner_button'); 
?>
<style>
   .brand-section{
      margin-top: 0;
   }
   .swiper-pagination.swiper-pagination-clickable.swiper-pagination-bullets.swiper-pagination-horizontal {
      margin-top: 30px;
      position: unset !important;
   }
   /*.swiper{
   overflow: unset;
   }*/
   span.swiper-pagination-bullet{
      width: 15px;
      height: 15px;
   }
   section.ppc-process-section .ppc-img-box {
      height: auto;
   }
</style>
<section class="ppc-hero position-relative overflow-hidden1">
   <div class="fr-dsktop-none fr-bnr-mb-str">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/star-icon.png">
   </div>
   <div class="container">
      <div class="row align-items-center">
         <!-- Left Content -->
         <div class="col-lg-5">
            <h1 class="ppc-hero-title"><span class="gradient-text"><?php echo $heading; ?></span>
            </h1>
            <?php echo $content; ?>
            <?php if($button): ?>
            <div class="ppc-btn-bx">
               <a href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>" class="btn btn-orange d-lg-inline-block"><?php echo $button['title']; ?></a>
            </div>
            <?php endif; ?>
            
         </div>
         <!-- Right Image -->
         <div class="col-lg-7 text-center position-relative mt-5 mt-lg-0 disk-dispaly">
           <?php if($image): ?>
            <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
           <?php endif; ?>
            <!-- Decorative Icons -->
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/star-icon.png" class="ppc-decor ppc-star1" alt="">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/arros.png" class="ppc-decor ppc-arrow" alt="">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/cirepp.png" class="ppc-decor ppc-circle" alt="">
         </div>
         <div class="col-lg-6 mob-display">
            <div class="img-bnr-bx">
               <?php if($image): ?>
                  <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" class="img-fluid ppc-hero-img">
               <?php endif; ?>
               <!--
               <img src="<?php //echo get_stylesheet_directory_uri(); ?>/assets/images/seo-mob.png" class="img-fluid ppc-hero-img" alt="Dashboard">
               -->
            </div>
         </div>
      </div>
   </div>
   <div class="half-circle-star dsktp">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/nbrrght.png" class="half-cir" alt="">
   </div>
   <div class="half-circle-star mble">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/circle-star-mobile.png" class="half-cir" alt="">
   </div>
</section>