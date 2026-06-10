<?php
$heading = get_sub_field('highlight_heading'); 
?>
<section class="heading-section seo-ranking google-ads-page masterpieces logo-dsgn-page mob-app-bmap">
   <!--  <div class="rght-cir">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/bepart-of.png">
      </div> -->
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <h2 class="revenue-title fnt-60">
               <?php echo $heading; ?>
            </h2>
            <div class="devider">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
         </div>
      </div>
   </div>
</section>
<?php if(have_rows('highlights')): ?>
<section class="app-dwnld-soaring">
   <div class="container">
      <div class="row">
        <?php while(have_rows('highlights')): the_row(); 
        
        if($title = get_sub_field('highlight_title')): ?>
         <div class="col-lg-3">
            <div class="soaring-title-list">
               <h3><?php echo $title; ?></h3>
            </div>
         </div>
        <?php endif;
    endwhile; ?>

         <div class="col-lg-3">
            <div class="soaring-title-list">
               <h3>Virtual<br>
Reality (VR)</h3>
            </div>
         </div>
         <div class="col-lg-3">
            <div class="soaring-title-list">
               <h3>Big <br>Data</h3>
            </div>
         </div>
         <div class="col-lg-3">
            <div class="soaring-title-list">
               <h3>Augmented<br>
Reality (AR)</h3>
            </div>
         </div>
         <div class="col-lg-3">
            <div class="soaring-title-list">
               <h3>Data <br>Science</h3>
            </div>
         </div>
         <div class="col-lg-3">
            <div class="soaring-title-list">
               <h3>Artificial<br>
Intelligence</h3>
            </div>
         </div>
         <div class="col-lg-3">
            <div class="soaring-title-list">
               <h3>Block<br>chain</h3>
            </div>
         </div>
         <div class="col-lg-3">
            <div class="soaring-title-list">
               <h3>Image<br>
Recognition</h3>
            </div>
         </div>

         
      </div>
   </div>
</section>
<?php endif; ?>