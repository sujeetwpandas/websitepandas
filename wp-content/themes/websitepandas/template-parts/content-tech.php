<?php if($heading = get_sub_field('tech_heading')): ?>
<section class="heading-section seo-ranking google-ads-page masterpieces logo-dsgn-page mob-app-lgmastr">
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
<?php endif;


if($style = get_sub_field('tech_style')): ?>
<style>
   /* Section */
.tech-section {
padding: 60px 0;
padding-top: 0px !important;
padding-bottom: 60 !important;
}

/* Card */
.tech-card {
border: 1px solid #B8B4B4;
border-radius: 22px;
padding: 40px 20px;
background: #fff;
text-align: center;
height: 100%;
}

.tech-card img {
max-width: 150px;
width: 100%;
object-fit: contain;
}
.swiper{
   overflow: auto !important;
}

/* Desktop Grid */
@media (min-width: 768px) {
.techSwiper .swiper-wrapper {
display: grid;
grid-template-columns: repeat(4, 1fr);
gap: 11px;
}

.techSwiper .swiper-slide {
width: 100% !important;
}
}
</style>
<section class="tech-section">
   <div class="container">

      <div class="swiper techSwiper">
         <div class="swiper-wrapper">
         <?php while(have_rows('tech_list')): the_row(); 
            if($image = get_sub_field('tech_image')): ?>
               <div class="swiper-slide">
                  <div class="tech-card"><img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>"></div>
               </div>
            <?php endif;
         endwhile; ?>

         </div>
      </div>

   </div>
</section>

<?php 

else:

if(have_rows('tech_list')): ?>
<section class="tech-stack-section">
   <div class="container">
      <div class="tech-wrapper">
         <div class="row g-0">
            <?php while(have_rows('tech_list')): the_row(); 
            if($image = get_sub_field('tech_image')): ?>
            <!-- Row 1 -->
            <div class="col-md-3 tech-item">
               <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
            </div>
           <?php endif;
         endwhile; ?>
         </div>
      </div>
   </div>
</section>
<?php endif;


endif; ?>