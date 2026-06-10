<?php if($heading = get_sub_field('tsheading')): ?>
<section class="heading-section ser-seo google-ads-page bing">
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

<?php 
endif;

if(have_rows('tcolumns')): 

while(have_rows('tcolumns')): the_row();
    $total++;
endwhile;
?>
<section class="seo-services-section google-ads-page bingmc">
   <div class="container">
      <div class="row g-4">
        <?php while(have_rows('tcolumns')): the_row(); 

            $i++;
            $title = get_sub_field('tstitle');
            $class = get_sub_field('tsclass');
            $content = get_sub_field('tscontent');
            $button = get_sub_field('tsbutton');

             // default
            if($class != 'shopify-pricing-support-card'){

               $col_class = 'col-lg-6';

            }else{

               $col_class = 'col-lg-4 col-md-6';
               
            }
            
            if($total % 2 != 0 && $i == $total && $class != 'shopify-pricing-support-card'){
                $col_class = 'col-lg-12';
            }
        ?>
         <div class="<?php echo $col_class; ?>">
            <div class="seo-service-card <?php echo $class; ?>">
               <?php if($title): ?>
                    <h3><?php echo $title; ?></h3>
               <?php endif;
               
               echo $content; 
               
               if($button): ?>
               <div class="<?php echo $class; ?>-strted">
                  <a href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>"><?php echo $button['title']; ?></a>
               </div>
               <?php endif; ?>
            </div>
         </div>
        <?php endwhile; ?>
        
      </div>
   </div>
</section>
<?php endif; ?>