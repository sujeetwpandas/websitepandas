<?php
$heading = get_sub_field('tl_heading');
$grid = get_sub_field('tl_grid');
?>
<section class="tech-emp-section py-5">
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
      <div class="row g-4">
        <?php 
        
        $color = ['tech-emp-frontend','tech-emp-backend','tech-emp-database','tech-emp-integration'];
        $i = 0;
        while(have_rows('tech_list')): the_row(); 
            $image = get_sub_field('tl_image');
            $title = get_sub_field('tl_title');
            $class = get_sub_field('tl_class');
        ?>
         <div class="<?php echo $grid; ?>">
            <div class="tech-emp-card">
            <?php if($title): ?>
               <div class="tech-emp-label <?php echo $class; ?>"><?php echo $title; ?></div>
            <?php endif; 
            
            if($image): ?>
               <div class="tech-emp-icon">
                  <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
               </div>
            <?php endif; 
            
            if(have_rows('tl_list')): ?>
               <ul class="tech-emp-list">
                <?php while(have_rows('tl_list')): the_row(); 
                    $text = get_sub_field('li_text'); ?>
                  <li><?php echo $text; ?></li>
                <?php endwhile; ?>
               </ul>
            <?php endif; ?>
            </div>
         </div>
        <?php
        $i++;
        if($i== 3){
            $i = 0;
        }
    endwhile; ?>
      </div>
   </div>
</section>