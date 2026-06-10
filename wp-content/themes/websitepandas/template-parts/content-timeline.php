<?php 
$heading = get_sub_field('ts_heading');
?>
<section class="heading-section seo-like google-ads-page web-dev-stack ecom-web-dsn-key">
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
<section class="ppc-flow-section new-york-pd chi-flow">
   <div class="container">
      <div class="row gx-5 gy-5">
         <!-- LEFT COLUMN -->
         <div class="col-lg-6">
            <?php

            $rows = get_sub_field('leftside_timeline');
            $total = count($rows);

             $i = 1; while(have_rows('leftside_timeline')): the_row(); 
                $number = get_sub_field('ts_number');
                $title = get_sub_field('ts_title');
            ?>
                <!-- ITEM 1 -->
                <div class="ppc-flow-item <?php echo ($i==1)?'top':'bottom'; ?>">
                <div class="ppc-flow-circle"><span><?php echo $number; ?></span></div>
                <div class="ppc-flow-line"></div>
                <div class="ppc-flow-card">
                    
                        <?php echo $title; ?>
                    
                </div>

               <?php if($i != $total): ?>
                  <div class="ppc-flow-line"></div>
               <?php endif; ?>
                
                </div>
            <?php $i++; endwhile; ?>
            
         </div>
         <!-- RIGHT COLUMN -->
         <div class="col-lg-6 mrgzero">
             <?php
             
              $rows = get_sub_field('rightside_timeline');
               $total = count($rows);
             
             $i = 1; while(have_rows('rightside_timeline')): the_row(); 
                $number = get_sub_field('ts_rnumber');
                $title = get_sub_field('ts_rtitle');
            ?>
                <!-- ITEM 1 -->
                <div class="ppc-flow-item <?php echo ($i==1)?'top':'bottom'; ?>">
                <div class="ppc-flow-circle"><span><?php echo $number; ?></span></div>
                <div class="ppc-flow-line"></div>
                <div class="ppc-flow-card">
                     <?php echo $title; ?>
                </div>

                <?php if($i != $total): ?>
                  <div class="ppc-flow-line"></div>
                <?php endif; ?>
                
                </div>
            <?php $i++; endwhile; ?>
         </div>
      </div>
   </div>
   <!-- <div class="shape3 mt-3">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/star-icon.png">
      </div> -->
</section>