<?php
$heading = get_sub_field('csheading'); 
?>

<section class="heading-section">
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <h2 class="revenue-title fnt-ppc">
               <?php echo $heading; ?>
            </h2>
            <div class="devider ppc-trends ppc-successstories">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
         </div>
      </div>
   </div>
</section>

<?php if(have_rows('columns')): ?>
<section class="ppc-tools-section">
   <div class="container">
      <div class="row g-4">

         <?php 
         $i = 1; 
         while(have_rows('columns')): the_row(); 
            $title = get_sub_field('cstitle');
            $content = get_sub_field('cscontent');
            $image = get_sub_field('csimage');
            $icon = get_sub_field('csicon');

         if($i % 2 == 0): ?>

            <!-- Card Odd -->
            <div class="col-lg-4">
                <div class="ppc-tools-card">

                <?php if($image): ?>
                <div class="ppc-tools-image bg-orange top">
                    <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                </div>
                <?php endif; ?>

                <?php if($icon): ?>
                <div class="ppc-tools-icon posrlt">
                    <img src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>">
                    <span class="ppc-tools-number1">0<?php echo $i; ?></span>
                </div>
                <?php endif; ?>

                <h3><?php echo $title; ?></h3>
                <?php echo $content; ?>

                </div>
            </div>

         <?php else: ?>

            <!-- Card Even -->
            <div class="col-lg-4">
                <div class="ppc-tools-card">

                <span class="ppc-tools-number">0<?php echo $i; ?></span>

                <?php if($icon): ?>
                <div class="ppc-tools-icon">
                    <img src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>">
                </div>
                <?php endif; ?>

                <h3><?php echo $title; ?></h3>
                <?php echo $content; ?>

                <?php if($image): ?>
                <div class="ppc-tools-image bg-yellow">
                    <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                </div>
                <?php endif; ?>

                </div>
            </div>

         <?php endif; 
         $i++; 
         endwhile; ?>

      </div>
   </div>
</section>
<?php endif; ?>