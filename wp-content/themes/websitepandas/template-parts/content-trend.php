<?php if($heading = get_sub_field('trend_heading')): ?>
<section class="heading-section">
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <h2 class="revenue-title fnt-ppc">
               <?php echo $heading; ?>
            </h2>
            <div class="devider ppc-trends">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
         </div>
      </div>
   </div>
</section>
<?php endif;

if(have_rows('trend_list')): ?>
<section class="ppc-trends-section">
   <div class="container">
    <?php while(have_rows('trend_list')): the_row(); 
        $title = get_sub_field('trend_title');
        $icon = get_sub_field('trend_icon');
        $content = get_sub_field('trend_content');
        $class = get_sub_field('trends_icon');
    ?>
      <!-- Item 1 -->
      <div class="trend-box trend-<?php echo $class; ?> mb-4">
         <div class="row align-items-center">
            <?php if($icon): ?>
            <div class="col-lg-3">
               <div class="trend-icon">
                  <img src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>">
               </div>
            </div>
            <?php endif; ?>
            <div class="col-lg-9">
               <h3><?php echo $title; ?></h3>
               <?php echo $content; ?>
            </div>
         </div>
      </div>
    <?php endwhile; ?>
   </div>
</section>
<?php endif; ?>