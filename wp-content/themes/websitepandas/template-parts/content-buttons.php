<?php
$heading = get_sub_field('buttons_heading');
?>
<section class="list-item-btn-section">
   <div class="container">
   <?php if($heading): ?>
      <div class="heading-wrap">
        <h2 class="revenue-title insp">
          <?php echo $heading; ?>
        </h2>
        <div class="heading-underline">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
        </div>
      </div>
   <?php endif; ?>
      <div class="row">
         <?php if(have_rows('left_buttons')): ?>
            <div class="col-lg-6">
               <div class="list-item-btn">
                  <?php $i = 1; while(have_rows('left_buttons')): the_row(); 
                  if($left_button = get_sub_field('left_button')): ?>
                     <h3 <?php echo ($i == 1)?'class="active"':''; ?>><a href="<?php echo $left_button['url']; ?>" target="<?php echo $left_button['target']; ?>"><?php echo $left_button['title']; ?></a></h3>
                  <?php endif; $i++; endwhile; ?>
               </div>
            </div>
         <?php endif; 
         
         if(have_rows('right_buttons')): ?>
         <div class="col-lg-6">
            <div class="list-item-btn">
               <?php while(have_rows('right_buttons')): the_row(); 
                  if($right_button = get_sub_field('right_button')): ?>
                     <h3><a href="<?php echo $right_button['url']; ?>" target="<?php echo $right_button['target']; ?>"><?php echo $right_button['title']; ?></a></h3>
               <?php endif;  endwhile; ?>
            </div>
         </div>
         <?php endif; ?>
      </div>
   </div>
</section>