<?php if(have_rows('counters')): 
   
if(is_front_page()):  ?>
<section class="stats-section py-8">
   <div class="container">
      <div class="stats-wrapper bg-white rounded-4 p-4 p-lg-5 position-relative">
         <div class="row text-center align-items-center">
             <?php $i = 1; while(have_rows('counters')): the_row(); 
               $icon = get_sub_field('counter_icon');
               $value = get_sub_field('counter_value');
               $label = get_sub_field('counter_label');
            ?>
            <!-- Item -->
            <div class="col-lg-4 stat-col">
               <div class="d-flex justify-content-center align-items-center gap-3">
                  <?php if($icon): ?>
                  <div class="stat-icon bg-yellow">
                     <img src="<?php echo $icon['url']; ?>">
                  </div>
                  <?php endif; ?>
                  <div class="stats-bx1">
                     <span class="stat-number"><?php echo $value; ?></span>
                     <?php if($i == 1): ?>
                     <p class="stat-label mb-0 dsk"><?php echo $label; ?></p>
                     <p class="stat-label mb-0 mbl"><?php echo $label; ?></p>
                     <?php else: ?>
                           <p class="stat-label mb-0"><?php echo $label; ?></p>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
            <!-- Item -->
            <?php $i++; endwhile; ?>
            
         </div>
      </div>
   </div>
</section>
<?php else: ?>

<section class="stats-new-york-section py-5">
  <div class="container">
    <div class="row text-center align-items-center">
       <?php 
            $class = ['orange','green','blue','orange-light','york-pink'];
            $i = 0; while(have_rows('counters')): the_row(); 
               $icon = get_sub_field('counter_icon');
               $value = get_sub_field('counter_value');
               $label = get_sub_field('counter_label');

            ?>
         <div class="col-lg">
            <h2 class="new-york-stat-number new-york-<?php echo $class[$i]; ?>"><?php echo $value; ?></h2>
            <p class="new-york-stat-text"><?php echo $label; ?></p>
         </div>
      
         <div class="col-auto d-none d-lg-block">
         <div class="new-york-stat-divider"></div>
         </div>
      <?php $i++; if($i == 4){ $i = 0; } endwhile; ?>


      <!--
      <div class="col-lg">
        <h2 class="new-york-stat-number new-york-green">20+</h2>
        <p class="new-york-stat-text">Certified<br>Google Ads Experts</p>
      </div>

      <div class="col-auto d-none d-lg-block">
        <div class="new-york-stat-divider"></div>
      </div>

      <div class="col-lg">
        <h2 class="new-york-stat-number new-york-blue">40M+</h2>
        <p class="new-york-stat-text">Generated in<br>eCommerce Revenue</p>
      </div>

      <div class="col-auto d-none d-lg-block">
        <div class="new-york-stat-divider"></div>
      </div>

      <div class="col-lg">
        <h2 class="new-york-stat-number new-york-orange-light">1M+</h2>
        <p class="new-york-stat-text">Leads<br>Generated</p>
      </div>

      <div class="col-auto d-none d-lg-block">
        <div class="new-york-stat-divider"></div>
      </div>

      <div class="col-lg">
        <h2 class="new-york-stat-number new-york-pink">5,000+</h2>
        <p class="new-york-stat-text">Proven ROI Across<br>Campaigns</p>
      </div>
      -->


    </div>
    <div class="fr-dsktop-none whychoose-img">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/fr-dsktop-none.png" alt="PPC Expert" class="img-fluid">
            </div>
  </div>
</section>


<section class="stats-new-york-section google-ads-page web-dev-stats ecom-web-dsn">
   <div class="container">
      <div class="row text-center align-items-center">

          <?php $i = 1; while(have_rows('counters')): the_row(); 
               $icon = get_sub_field('counter_icon');
               $value = get_sub_field('counter_value');
               $label = get_sub_field('counter_label');
            ?>
            

            
         <?php endwhile; ?>

         
      </div>
      <div class="fr-dsktop-none stats-img">
         <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/fr-dsktop-none.png">
      </div>
   </div>
</section>
<?php endif;
 endif; ?>