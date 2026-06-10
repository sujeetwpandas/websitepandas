<?php if($heading = get_sub_field('list_heading')): ?>
<section class="heading-section">
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <h2 class="revenue-title fnt-ppc">
                <?php echo $heading; ?>
            </h2>
            <div class="devider ppc-trends agen-industry">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
         </div>
      </div>
   </div>
</section>
<?php endif; 
$button = get_sub_field('listbutton'); 

if(have_rows('slist')): ?>
<section class="industry-ppc-section">
   <div class="container">
      <div class="row justify-content-center g-4">
        <?php while(have_rows('slist')): the_row();
            $icon = get_sub_field('sicon');
            $title = get_sub_field('stitle');
        ?>
         <!-- Card -->
         <div class="col-lg-4 col-md-6">
            <div class="industry-card">
            <?php if($icon): ?>
               <span class="industry-icon purple">
                <img src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>">
               </span>
            <?php endif; ?>
               <h3><?php echo $title; ?></h3>
            </div>
         </div>
        <?php endwhile; ?>
         <!-- <div class="col-lg-4 col-md-6">
            <div class="industry-card">
               <span class="industry-icon ">
               <img src="http://localhost/websitepandas/wp-content/themes/websitepandas/assets/images/healthcare.png">
               </span>
               <h3>Healthcare</h3>
            </div>
         </div>
         <div class="col-lg-4 col-md-6">
            <div class="industry-card">
               <span class="industry-icon blue">
               <img src="http://localhost/websitepandas/wp-content/themes/websitepandas/assets/images/realstate.png">
               </span>
               <h3>Real Estate</h3>
            </div>
         </div>
         <div class="col-lg-4 col-md-6">
            <div class="industry-card">
               <span class="industry-icon">
               <img src="http://localhost/websitepandas/wp-content/themes/websitepandas/assets/images/law-firm.png">
               </span>
               <h3>Law Firm</h3>
            </div>
         </div>
         <div class="col-lg-4 col-md-6">
            <div class="industry-card">
               <span class="industry-icon">
               <img src="http://localhost/websitepandas/wp-content/themes/websitepandas/assets/images/restaurant.png">
               </span>
               <h3>Restaurant</h3>
            </div>
         </div>
         <div class="col-lg-4 col-md-6">
            <div class="industry-card">
               <span class="industry-icon green">
               <img src="http://localhost/websitepandas/wp-content/themes/websitepandas/assets/images/constr.png">
               </span>
               <h3>Construction</h3>
            </div>
         </div> -->
      </div>
      <?php if($button): ?>
      <!-- CTA Button -->
      <div class="text-center mt-5">
         <a href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>" class="ppc-cta-btn">
            <?php echo $button['title']; ?>
         </a>
      </div>
      <?php endif; ?>

   </div>
</section>
<?php endif; ?>