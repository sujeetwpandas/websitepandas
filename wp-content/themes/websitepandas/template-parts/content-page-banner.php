<?php 
$heading = get_sub_field('bheading');
$hide = get_sub_field('hide_breadcrumb');
$content = get_sub_field('bcontent');
if(empty($heading)){
    $heading = get_the_title();
}
?>
<section class="case-study-banner">
   <div class="container">
      <div class="banner-section">
         <h1 class="ppc-hero-title">
            <span class="gradient-text"><?php echo $heading; ?></span>
         </h1>
        <?php if(empty($hide)): ?>
        <span class="breadcrumb-text">
            Home > <?php the_title(); ?>
         </span>
        <?php 
        endif; 
        
        echo $content; ?> 
      </div>
   </div>
</section>