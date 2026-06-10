<?php 
$heading = get_sub_field('graph_heading');
$content = get_sub_field('graph_content');
?>
<section class="heading-section">
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <div class="heading-wrap">
              <h2 class="revenue-title insp">
               <?php echo $heading; ?>
              </h2>
              <div class="heading-underline">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
              </div>
            </div>
         </div>
      </div>
      <div class="revenue-info">
         <?php echo $content; ?>
      </div>
   </div>
</section>
<section class="marketing-slider-wrap ppc-new-york-marketing">
   <div class="ppc-icons-doted nyc-mrkt">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/6steps.png">
   </div>
   <div class="container">
      <div id="statsSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
         <div class="carousel-inner">
            <?php $k = 1; $i = 1; while(have_rows('graph_list')): the_row();  
                $title = get_sub_field('graph_title');
                $image = get_sub_field('graph_image');
               echo ($i == 1) ? '<div class="carousel-item '.(($k == 1) ? 'active' : '').'"><div class="row g-4">': '';
            ?>
            <!-- SLIDE 1 -->
            
                  <!-- Left Card -->
                  <div class="col-lg-6">
                     <div class="stats-card <?php echo ($i == 1)?'pink-bg':'blue-bg'; ?>">
                        <h3 class="stats-title">
                           <?php echo $title; ?>
                        </h3>
                        <?php if($image): ?>
                        <div class="chart-box">
                           <img src="<?php echo $image['url']; ?>" class="img-fluid" alt="<?php echo $image['alt']; ?>">
                        </div>
                        <?php endif; ?>
                     </div>
                  </div>
            <?php
            echo ($i == 2)?'</div></div>':''; 
            if($i == 2){
               $i = 0;
            }
            $i++; $k++; endwhile; ?>

         </div>
         <!-- Custom Progress -->
         <div class="slider-progress mt-5">
            <span class="bar active"></span>
            <span class="bar"></span>
         </div>
      </div>
   </div>
</section>