<?php 
$button = get_sub_field('bbutton');
$heading = get_sub_field('bbheading');
?>
<section class="heading-section stay-informed">
   <div class="blog-cir-dted">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/botttom-tab.png">
   </div>
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <h2 class="revenue-title insp">
              <?php //echo $heading; ?>
              <?php  
                $words = explode(" ", $heading);
                $lastWord = array_pop($words);
                $remainingText = implode(" ", $words);
               ?>
               <?php echo $remainingText; ?> 
               <span class="last-word"><?php echo $lastWord; ?></span>
            </h2>
            <!--
            <div class="devidernew blg">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
            -->
         </div>
         <!-- <div class="col-lg-5 sub-haed">
            <p class="revenue-desc mt-3">
               Lorem Ipsum is simply dummy text of the printing and typesetting industry. 
            </p>
         </div> -->
      </div>
   </div>
</section>

<section class="blog-section">
   <!-- <div class="rgt-icn-bx">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/blgicn.png">
      </div> -->
   <div class="container">
      <!-- Header -->
      <!-- Cards -->
      <div class="blog-grid">
         <?php
      
        $args = [
            'post_type' => 'post',
            'posts_per_page' => 3,
        ];
        $recent = new WP_Query($args);
        
        while($recent->have_posts()): $recent->the_post(); ?>
         <div class="blog-card">
            <?php if(has_post_thumbnail()): ?>
                <img src="<?php the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>" />
            <?php endif; ?>
            <p><?php the_title(); ?></p>
            <span><?php echo get_the_author(); ?> | <?php echo get_the_date('M d, Y'); ?></span>
         </div>
         <?php endwhile; wp_reset_postdata(); ?>
        
         
      </div>
      <div class="container-icons">
         <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/blgicn.png">
      </div>
      <?php if($button): ?>
        <!-- Button -->
        <div class="btn-wrap">
            <a href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>"><button class="view-all"><?php echo $button['title']; ?></button></a>
        </div>
       <?php endif; ?>
      
   </div>
</section>