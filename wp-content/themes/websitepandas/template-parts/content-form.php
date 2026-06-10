<?php
$heading = get_sub_field('form_heading');
$shortcode = get_sub_field('form_shortcode');
$image = get_sub_field('form_image'); 
?>
<section class="quote-section" id="from_call">
   <div class="quote-card">
      <!-- Left Form -->
      <div class="quote-form">
         <div class="logo">
            <!--<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/frmlogo.png">-->
         </div>
         <p><?php echo $heading; ?></p>
         <?php echo do_shortcode($shortcode); ?>
      </div>
      <?php if($image): ?>
        <!-- Right Image -->
        <div class="quote-image">
            <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" />
        </div>
    <?php endif; ?>
      
   </div>
   <div class="container-icons1">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/botttom-tab.png">
   </div>
</section>