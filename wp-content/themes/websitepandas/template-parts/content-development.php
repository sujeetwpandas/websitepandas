<?php
$heading = get_sub_field('devheading'); 
?>
<section class="heading-section seo-like google-ads-page web-dev-stack">
   <!-- <div class="ppc-icons-doted seo-dted frmb-none">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/ppc-frst-dotted.png">
      </div> -->
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <div class="heading-wrap bing-ads">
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
<section class="benefits-sections web-dev-ben">
   <div class="container">
      <div class="row align-items-center">

        <?php 
        $devlist = get_sub_field('devlist');

        if($devlist):

            $total = count($devlist);

            foreach($devlist as $index => $item):

                $title   = $item['pstitle'];
                $class   = $item['psclass'];
                $content = $item['pscontent'];
                $icon    = $item['psicon'];

                // Last item check
                $is_last = ($index == $total - 1);

                // Odd total + last item = full width
                $col_class = ($total % 2 != 0 && $is_last) ? 'col-lg-12' : 'col-lg-6';
        ?>

         <div class="<?php echo $col_class; ?>">
            <div class="seo-trending-card pink h-100">
               <div class="card-inner">

                <?php if($icon): ?>
                  <div class="card-icon">
                     <img src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>">
                  </div>
                <?php endif; ?>

                  <div class="card-content">
                     <h3 class="<?php echo $class; ?>">
                        <?php echo $title; ?>
                     </h3>

                     <?php echo $content; ?>
                  </div>

               </div>
            </div>
         </div>

        <?php endforeach; endif; ?>

      </div>
   </div>
</section>