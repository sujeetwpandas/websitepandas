<?php if($heading = get_sub_field('descheading')): ?>
<section class="heading-section seo-like google-ads-page bing social-page">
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
<?php endif; 
$content = get_sub_field('desccontent');
$image = get_sub_field('descimage');

?>
<section class="star-social-sec social-page">
    <div class="star-ico-social">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/star-icon.png">
    </div>
   <div class="container">
      <div class="row box-star-sec">
        <?php if($image): ?>
         <div class="col-lg-6 pd-left-0">
            <div class="star-sect-img">
               <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
            </div>
         </div>
        <?php endif; ?>
         <div class="col-lg-6 pd-rights-0">
            <div class="star-sect-cnt">
               <?php echo $content; ?>
            </div>
         </div>
      </div>
   </div>
</section>