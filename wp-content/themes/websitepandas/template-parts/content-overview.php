<?php
$content = get_sub_field('overview_content');
$image = get_sub_field('overview_image');
$title = get_sub_field('overview_title');
$last_icon = get_sub_field('last_icon');
?>
<section class="martech-section1">
   <div class="container">
      <!-- Left Image Card -->
      <div class="row">
         <div class="col-lg-4">
            <?php if($image): ?>
            <div class="card01 image-card">
                <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                <!-- <div class="image-overlay"></div> -->
            </div>
            <?php endif; ?>
         </div>
         <div class="col-lg-4">
            <div class="card1 content-card">
              <?php echo $content; ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="card1 tools-card">
               <h3><?php echo $title; ?></h3>
               <div class="tools-grid">
                <?php $i = 1; while(have_rows('overview_icons')): the_row(); 
                $class = get_sub_field('overview_class');
                 if($icon = get_sub_field('overview_icon')): ?>
                    <div class="<?php echo $class; ?>"><img src="<?php echo $icon['url']; ?>"></div>
                <?php endif; $i++; endwhile; ?>
                  
               </div>
               <?php if($last_icon): ?>
               <div class="frs7"><img src="<?php echo $last_icon['url']; ?>"></div>
               <?php endif; ?>
            </div>
         </div>
      </div>
      <!-- Middle Content Card -->
      <!-- Right Tools Card -->
   </div>
</section>