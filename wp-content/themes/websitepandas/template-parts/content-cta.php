<?php
$subheading = get_sub_field('cta_subheading');
$heading = get_sub_field('cta_heading');
$content = get_sub_field('cta_content');
$button = get_sub_field('cta_button');
$icon = get_sub_field('show_icon');
?>
<section class="cta-section <?php echo ($icon)?'icons':''; ?>">
   <div class="container">
      <?php if($icon): ?>
         <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/ctashpe.png" class="cta-shape top-left" alt="icon">
      <?php endif; ?>
      <div class="row align-items-center gy-4">
         <!-- LEFT CONTENT -->
         <div class="col-lg-7">
            <span class="cta-small-title"><?php echo $subheading; ?></span>
            <h2 class="cta-title">
               <?php echo $heading; ?>
               <div class="devidercta">
                  <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
               </div>
            </h2>
            <p class="cta-text">
                <?php echo $content; ?>
            </p>
         </div>
         <!-- RIGHT BUTTON -->
         <div class="col-lg-5 text-lg-end <?php echo($icon)?'mgntp0':''; ?>">
            
             <?php if($button): ?>
               <a href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>" class="btn cta-btn">
               <?php echo $button['title']; ?>
               </a>
            <?php endif; ?>
            <div class="cta-bx">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/cta-bg.png">
            </div>
         </div>
      </div>
   </div>
</section>