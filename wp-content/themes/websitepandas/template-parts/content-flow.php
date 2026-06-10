<?php
$heading = get_sub_field('flow_heading'); 
?>
<section class="heading-section aus-proven">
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
   </div>
</section>
<section class="ppc-process-section nyc">
   <div class="ppc-icons-doted framwork">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/botttom-tab.png">
   </div>

   <div class="container">

   <?php 
   if ( have_rows('columns') ) :
      $i = 0;
      while ( have_rows('columns') ) : the_row();

         $title   = get_sub_field('flowtitle');
         $content = get_sub_field('fcontent');
         $image   = get_sub_field('fimage');

         // Open row after every 4 columns
         if ( $i % 4 == 0 ) {
            echo '<div class="row gy-4 align-items-start mt-4">';
         }
   ?>

      <!-- Image -->
      <div class="col-lg-3 col-md-6">
         <?php if ( $image ) : ?>
         <div class="ppc-img-box">
            <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>">
         </div>
         <?php endif; ?>
      </div>

      <!-- Text -->
      <div class="col-lg-3 col-md-6">
         <div class="ppc-success-content">
            <?php if ( $title ) : ?>
               <h3><?php echo esc_html( $title ); ?></h3>
            <?php endif; ?>
            <?php echo $content; ?>
         </div>
      </div>

   <?php
         $i++;

         // Close row after 4 columns
         if ( $i % 4 == 0 ) {
            echo '</div>';
         }

      endwhile;

      // Close last row if not closed
      if ( $i % 4 != 0 ) {
         echo '</div>';
      }

   endif;
   ?>

   </div>
</section>
