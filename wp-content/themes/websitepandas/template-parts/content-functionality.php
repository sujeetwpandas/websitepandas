<?php 
$heading = get_sub_field('fn_heading');
?>
<section class="heading-section seo-tren google-ads-page social-page face-head ecom-web-dsn">
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <div class="heading-wrap bing-ads">
            <h2 class="revenue-title insp">
               <?php echo $heading; ?>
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
<section class="seo-trending-slider google-ads-page social-page face-page ecom-web-dsn">
   <!-- <div class="satr-tren-slider">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/star-icon.png">
   </div> -->
   <div class="container">
      <div class="swiper seoSwiper">
         <div class="swiper-wrapper">

            <?php 
                  $class = ['pink','twit','inst','lnkin','pink','green','blue','purple'];
                  $i = 0; while(have_rows('fn_list')): the_row(); 
                  $title = get_sub_field('fn_title');
                  $content = get_sub_field('fn_content');
                  $image = get_sub_field('fn_image'); 
                  
                   ?>
               <!-- Card 1 -->
               <div class="swiper-slide">
                  <div class="seo-trending-card pink h-100">
                     <div class="card-inner">
                        <?php if($image): ?>
                           <div class="card-icon">
                              <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                           </div>
                        <?php endif; ?>
                        <div class="card-content">
                           <h3 class="<?php echo $class[$i]; ?>"><?php echo $title; ?></h3>
                           <?php echo $content; ?>
                        </div>
                     </div>
                  </div>
               </div>
            <?php $i++; if($i == 7){ $i = 0; } endwhile; ?>
         
           
         </div>
         <!-- Dots -->
         <div class="swiper-pagination"></div>
      </div>
   </div>
</section>
