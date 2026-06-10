<?php $heading = get_sub_field('ts_heading'); ?>
<section class="heading-section seo-like google-ads-page web-dev-stack ecom-web-dsn">
   <!-- <div class="ppc-icons-doted seo-dted frmb-none">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/ppc-frst-dotted.png">
      </div> -->
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <div class="heading-wrap bing-ads">
            <h2 class="revenue-title insp">
                <?php  
                $words = explode(" ", $heading);
                $lastWord = array_pop($words);
                $remainingText = implode(" ", $words);
               ?>
               <?php echo $remainingText; ?> 
               <span class="last-word"><?php echo $lastWord; ?></span>
            </h2>
            <!--
            <div class="heading-underline">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
            -->
         </div>
         </div>
      </div>
   </div>
</section>
<section class="ecommerce-platforms ecom-web-dsn">
   <div class="lft-btm-cir">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/succ-story-head.png">
   </div>
   <div class="container">
    <?php while(have_rows('technology_list')): the_row();
            $title = get_sub_field('ts_title');
            $icon = get_sub_field('ts_icon');
            $content = get_sub_field('ts_content'); ?>
         <div class="platform-card <?php echo $icon; ?>">
            <h3><?php echo $title; ?></h3>
            <?php echo $content; ?>
         </div>
    <?php endwhile; ?>
   </div>
</section>