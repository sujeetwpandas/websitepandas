<?php
$heading  = get_sub_field('cs_heading'); 
?>
<section class="heading-section">
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <h2 class="revenue-title fnt-ppc">
                <?php echo $heading; ?>
            </h2>
            <div class="devider ppcpage">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
         </div>
      </div>
   </div>
</section>
<section class="ppc-feature-slider position-relative">
   <div class="container">
      <!-- White Content Box -->
      <div class="ppc-feature-box" style="background: url(<?php echo get_stylesheet_directory_uri(); ?>/assets/images/featureimg.png); background-position: center; background-repeat: no-repeat; background-size: cover;">
         <div class="row bg-white1">
            <?php while(have_rows('cs_features')): the_row(); 
            
            if($text = get_sub_field('cs_feature')): ?>
                <div class="col-lg-4">
                    <div class="ppc-feature-item">
                        <span class="ppc-check">✓</span>
                        <p><?php echo $text; ?></p>
                    </div>
                </div>
            <?php endif;
         endwhile; ?>
            
         </div>
      </div>
      <!-- Slider Indicator -->
      <div class="ppc-slider-indicator">
         <span class="active"></span>
         <span></span>
         <span></span>
      </div>
   </div>
</section>
