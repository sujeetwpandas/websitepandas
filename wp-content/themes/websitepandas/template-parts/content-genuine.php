<?php 
$heading = get_sub_field('gheading');
$content = get_sub_field('gcontent');
$true_image = get_sub_field('true_image');
$false_image = get_sub_field('false_image');

?>
<section class="heading-section seo-tren google-ads-page social-page-mrk">
   <div class="half-cir">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/bepart-of.png">
   </div>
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
<section class="social-dos-donts social-page">
   <div class="container">
      <div class="row g-4">
         <!-- SHOULD -->
         <div class="col-lg-6">
            <div class="dos-card">
               <div class="card-header">
                 <?php if($true_image): ?>
                  <span class="icon success"><img src="<?php echo $true_image['url']; ?>" alt="<?php echo $true_image['alt']; ?>"></span>
                 <?php endif; ?>
                  <h3>Should</h3>
               </div>
               <?php if(have_rows('true_list')): ?>
               <ul class="list">
                  <?php while(have_rows('true_list')): the_row(); 
                    if($true_title = get_sub_field('true_title')): ?>
                        <li><?php echo $true_title; ?></li>
                  <?php endif; endwhile; ?>
               </ul>
               <?php endif; ?>
            </div>
         </div>
         <!-- SHOULD NOT -->
         <div class="col-lg-6">
            <div class="donts-card">
               <div class="card-header">
                <?php if($false_image): ?>
                  <span class="icon danger"><img src="<?php echo $false_image['url']; ?>" alt="<?php echo $false_image['alt']; ?>"></span>
                <?php endif; ?>
                  <h3>Should Not</h3>
               </div>
               <ul class="list">
                  <?php while(have_rows('false_list')): the_row(); 
                    if($false_title = get_sub_field('false_title')): ?>
                        <li><?php echo $false_title; ?></li>
                  <?php endif; endwhile; ?>
               </ul>
            </div>
         </div>
      </div>
   </div>
</section>