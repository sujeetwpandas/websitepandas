<?php 
$heading = get_sub_field('infoheading');
$image = get_sub_field('info_image'); 

if($heading): ?>
<section class="process-header odmp">
   <div class="container">
      <div class="row align-items-center">
         <!-- LEFT TITLE -->
         <div class="col-lg-12">
            <h2 class="process-title">
              <?php //echo $heading; ?>
              <?php  
                $words = explode(" ", $heading);
                $lastWord = array_pop($words);
                $remainingText = implode(" ", $words);
               ?>
               <?php echo $remainingText; ?> 
               <span class="last-word"><?php echo $lastWord; ?></span>
            </h2>
            <!--
            <div class="devider proundr">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
            -->
         </div>
         <!-- RIGHT DESCRIPTION -->
         <!-- <div class="col-lg-6">
            <p class="process-header-text tssze">
               A result-oriented process that combines strategy, creativity, and analytics
               to help your business grow faster in the digital space.
            </p>
         </div> -->
      </div>
   </div>
</section>
<?php
endif; 
if(have_rows('info_list')): ?>

<section class="process-body">
    <div class="container">
        <div class="row">
            <?php if($image): ?>
            <!-- LEFT IMAGE -->
            <div class="col-lg-7 text-center">
                <img src="<?php echo $image['url']; ?>" class="img-fluid process-image" alt="<?php echo $image['alt']; ?>">
            </div>
            <?php endif; ?>
            <!-- RIGHT STEPS -->
            <div class="col-lg-5 mgt0">
                <?php $i = 1; while(have_rows('info_list')): the_row(); 
                        $title = get_sub_field('info_title');
                        $content = get_sub_field('info_content');
                ?>
                <div class="process-step">
                    <h3 <?php echo ($i == 1)?'class="mgt0"':''; ?>><?php echo $title; ?></h3>
                    <?php echo  $content; ?>
                </div>
                <?php $i++; endwhile; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>