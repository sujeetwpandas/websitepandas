<?php
$subheading = get_sub_field('about_subheading');
$heading = get_sub_field('about_heading');
$content = get_sub_field('about_content');
$image = get_sub_field('about_image');
$button = get_sub_field('about_button');
$align = get_sub_field('about_align');
?>
<section class="ppc-conversion-section position-relative overflow-hidden seo-gro web-dev ecom-web-dsn">
   <!-- <div class="ppc-icons-doted frmb-none">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/ppc-frst-dotted.png">
      </div> -->
   <div class="container">
      <!-- Top Heading -->
      <div class="heading-wrap bing-ads">
            <h2 class="revenue-title insp">
               <?php echo $subheading; ?>
            </h2>
            <div class="heading-underline">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
         </div>
      <div class="row">

         <?php if($image && empty($align)): ?>
            <!-- Left Image -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                  <div class="ppc-image-card ppc-image-orange1 frmb-none">
                     <img src="<?php echo $image['url']; ?>" class="img-fluid" alt="<?php echo $image['alt']; ?>">
                  </div>
                  <div class="fr-dsktop-none growth-img-mb">
                     <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/growth-img-mb.png" class="img-fluid" alt="growth">
                  </div>
            </div>
         <?php endif; ?>
         <!-- Content -->
         <div class="col-lg-8">
            <div class="conversion-bx seostratgy google-ads-page">
               <h3 class="ppc-content-title">
                  <?php echo $heading; ?>
               </h3>
               <div class="conversion-cnt">
                  <?php echo $content; 
                  if($button): ?>
                     <a href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>" class="btn ppc-btn"><?php echo $button['title']; ?></a>
                  <?php endif; ?>
               </div>
               <!-- <div class="ppc-image-card ppc-image-pink1 ms-lg-auto">
                  <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/seostratgy2.png" class="img-fluid" alt="">
                  </div> -->
            </div>
         </div>
         
          <?php if($image && $align): ?>
            <!-- Left Image -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                  <div class="ppc-image-card ppc-image-orange1 frmb-none">
                     <img src="<?php echo $image['url']; ?>" class="img-fluid" alt="<?php echo $image['alt']; ?>">
                  </div>
                  <div class="fr-dsktop-none growth-img-mb">
                     <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/growth-img-mb.png" class="img-fluid" alt="growth">
                  </div>
            </div>
         <?php endif; ?>
      </div>
      <!-- Decorative Icons -->
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/star.png" class="ppc-star-icon" alt="">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/dotted-circle.png" class="ppc-circle-icon" alt="">
   </div>
</section>