<?php
$heading = get_sub_field('ccheading');
$desc = get_sub_field('ccdesc');
$content = get_sub_field('cccontent');
$image = get_sub_field('ccimage');
?>
<section class="growth-section position-relative py-8">
   <!-- LEFT DECOR SHAPES -->
   <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/ele.png" class="left-circle-fill" alt="">
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <h2 class="revenue-title">
               <?php  
                $words = explode(" ", $heading);
                $lastWord = array_pop($words);
                $remainingText = implode(" ", $words);
               ?>
               <?php echo $remainingText; ?> 
               <span class="last-word"><?php echo $lastWord; ?></span>
            </h2>
            <!--
            <div class="deviderrvn">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
            -->
         </div>
      </div>
   </div>
   <div class="container position-relative">
      <!-- <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/shpdt.png" class="left-circle-ring" alt=""> -->
      <div class="growth-card d-flex flex-column flex-lg-row align-items-center">
         <!-- IMAGE -->
        
         <?php if($image): ?>
        <!-- IMAGE -->
        <div class="growth-image">
            <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
            <!-- <span class="image-overlay"></span> -->
        </div>
        <?php endif; ?>
         <!-- CONTENT -->
         <div class="growth-content text-center text-lg-start">
            <?php echo $content; ?>
            
            <div class="btn-lft-rght-bx">
               <button class="back-ico">←</button>
               <button class="forw-ico">→</button>
            </div>
         </div>
      </div>
   </div>
</section>