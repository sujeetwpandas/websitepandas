<?php 
$heading = get_sub_field('cs_heading');
$content = get_sub_field('cs_content');
$image = get_sub_field('cs_image');
?>
<section class="heading-section why-choose google-ads-page web-dev-why ecom-web-dsn">
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <div class="heading-wrap bing-ads">
            <h2 class="revenue-title insp">
               <?php echo $heading; ?>
            </h2>
            <div class="heading-underline">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
         </div>
            <?php echo $content; ?>
         </div>
      </div>
   </div>
</section>
<section class="makes-us-different nyc google-ads-page web-dev-why-steps ecom-web-dsn">
   <div class="container">
      <div class="row align-items-start g-5">
         <!-- LEFT IMAGE -->
         <div class="col-lg-5 frmb-none">
            <?php if($image): ?>
            <div class="makes-us-different-image">
               <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" class="img-fluid">
            </div>
            <?php endif; ?>
         </div>
         <!-- RIGHT CONTENT -->
         <div class="col-lg-7">
            <div class="makes-us-different-list">
               <?php $i = 1; while(have_rows('cs_list')): the_row();  
                    $title = get_sub_field('cs_title');
                    $content = get_sub_field('cs_content');
               ?>
                    <div class="makes-us-different-item">
                        <span class="makes-us-different-num">0<?php echo $i; ?></span>
                        <div class="makes-us-different-text">
                            <h3><?php echo $title; ?></h3>
                            <?php echo $content; ?>
                        </div>
                    </div>
                    <hr>
               <?php $i++; endwhile; ?>
               
            </div>
         </div>
      </div>
   </div>
</section>