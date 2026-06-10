<?php
$layout= get_sub_field('cclayout'); 
$heading = get_sub_field('csheading');
$content = get_sub_field('ccontent');
if($layout == 'layout1'): ?>
<section class="heading-section ">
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
<section class="ppc-tools-section">
   <div class="container">
      <section class="content-wrapper">
        <div class="content-inner">
            <?php echo $content; ?>          
        </div>
      </section>
   </div>
</section>
<?php elseif($layout=='layout2'): ?>
<section class="heading-section">
   <div class="shape3 ppc-mistake">
         <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/star-icon.png">
      </div>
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

<section class="ppc-tools-section purple">
   <div class="tbm-doted-nyc-star">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/bepart-of.png">
   </div>
   <div class="container">
      <section class="content-wrapper">
        <div class="content-inner">
         <?php echo $content; ?>
        </div>
      </section>
   </div>
</section>
<?php elseif($layout=='layout3'): ?>
<section class="heading-section">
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

<section class="ppc-tools-section pnk">
   <div class="container">
      <section class="content-wrapper">
        <div class="content-inner">
          <?php echo $content; ?>
        </div>
      </section>
   </div>
</section>



<?php elseif($layout=='layout4'): ?>
<section class="heading-section">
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
<section class="ppc-tools-section ylw">
   <div class="container">
      <section class="content-wrapper">
        <div class="content-inner">
         <?php echo $content; ?>
        </div>
      </section>
   </div>
</section>
<?php endif; ?>