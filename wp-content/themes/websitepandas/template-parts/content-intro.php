<?php
$heading = get_sub_field('intro_heading');
$title = get_sub_field('intro_title');
$content = get_sub_field('intro_content');
$image1 = get_sub_field('intro_imagea');
$image2 = get_sub_field('intro_imageb');
$button = get_sub_field('intro_button'); 
?>
<section class="ppc-conversion-section position-relative overflow-hidden">
  <div class="container">
    
    <!-- Top Heading -->
    <div class="ppc-top-title mb-5">
      <h2>
        <?php  
        $words = explode(" ", $heading);
        $lastWord = array_pop($words);
        $remainingText = implode(" ", $words);
        ?>
        <?php echo $remainingText; ?> 
        <span class="last-word"><?php echo $lastWord; ?></span>
      </h2>
      <!--
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png" class="ppc-underline" alt="">
      -->
    </div>

    <div class="row align-items-center">
      
      <!-- Left Image -->
      <div class="col-lg-4 mb-4 mb-lg-0">
        <?php if($image1): ?>
        <div class="ppc-image-card ppc-image-orange1">
          <img src="<?php echo $image1['url']; ?>" class="img-fluid" alt="<?php echo $image1['alt']; ?>">
        </div>
        <?php endif; ?>
      </div>

      <!-- Content -->
      <div class="col-lg-8">
         <h3 class="ppc-content-title">
            <?php echo $title; ?>
        </h3>
         <div class="conversion-bx">
            <div class="conversion-cnt">
                     

                      <?php echo $content; 
                      
                      if($button): ?>
                       <a href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>" class="btn ppc-btn"><?php echo $button['title']; ?></a>
                    <?php endif; ?>
                  </div>
                <?php if($image2): ?>
                 <div class="ppc-image-card ppc-image-pink1 ms-lg-auto">
                   <img src="<?php echo $image2['url']; ?>" class="img-fluid" alt="<?php echo $image2['alt']; ?>">
                 </div>
                <?php endif; ?>
         </div>
         
      </div>

      <!-- Right Small Image -->

    </div>

    <!-- Decorative Icons -->
    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/star.png" class="ppc-star-icon" alt="">
    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/dotted-circle.png" class="ppc-circle-icon" alt="">
    <br>
  </div>
</section>