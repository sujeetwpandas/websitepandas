<?php 
if(have_rows('reviews')): ?>
<section class="customer-review-section">
   <div class="container">
      <div class="row">
        <?php $i = 1; while(have_rows('reviews')): the_row();
                $title = get_sub_field('review_title'); 
                $content = get_sub_field('review_content');
                $image = get_sub_field('review_image'); ?>

         <div class="col-lg-4 <?php echo ($i %2 == 0)?'mbt-3':''; ?>">
            <div class="custo-rvw-bx h-100">
                <?php if($image): ?>
                <div class="custo-icn">
                    <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                </div>
               <?php endif; ?>
               <span><?php echo $title; ?></span>
               <?php echo $content; ?>
            </div>
         </div>
        <?php $i++;
        endwhile; ?>

      </div>
   </div>
</section>
<?php endif; ?>