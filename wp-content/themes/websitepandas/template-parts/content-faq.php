<?php 
$heading = get_sub_field('faq_heading');
$text = get_sub_field('faq_text');
$button = get_sub_field('faq_button');
?>
<section class="ppc-faq-section seo-faq google-ads-page bing ecom-web-dsn">
   <div class="ppc-icons-doted faq">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/bepart-of.png">
   </div>
   <div class="container">
      <div class="row g-4 align-items-stretch">
         <!-- LEFT PANEL (same as before) -->
         <div class="col-lg-5">
            <div class="ppc-faq-left h-100">
               <h2 class="revenue-title faq">
                 <?php echo $heading; ?>
               </h2>
               <div class="devidernew blg">
                  <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
               </div>
               <div class="faq-support-box">
                  <span class="support-icon">?</span>
                  <span class="support-text"><?php echo $text; ?></span>
                  <?php if($button): ?>
                  <span class="faq-btn-bx">
                     <a href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>" class="support-btn"><?php echo $button['title']; ?></a>
                  </span>
                  <?php endif; ?>
               </div>
            </div>
         </div>
         <!-- RIGHT FAQ ACCORDION -->
         <div class="col-lg-7">
            <div class="accordion ppc-faq-accordion" id="ppcFaq">
               <?php $i = 1; while(have_rows('faqs')): the_row(); 
                $title = get_sub_field('faq_title');
                $content = get_sub_field('faq_content');
               ?>
               <!-- ITEM 1 -->
               <div class="accordion-item">
                  <h2 class="accordion-header">
                     <button class="accordion-button collapsed" data-bs-toggle="collapse"
                        data-bs-target="#faq<?php echo $i; ?>">
                     <?php echo $title; ?>
                     </button>
                  </h2>
                  <div id="faq<?php echo $i; ?>" class="accordion-collapse collapse" data-bs-parent="#ppcFaq">
                     <div class="accordion-body">
                        <?php echo $content; ?>
                     </div>
                  </div>
               </div>
               <?php $i++; endwhile; ?>

            </div>
         </div>
      </div>
   </div>
</section>