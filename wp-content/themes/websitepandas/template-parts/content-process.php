<?php
$heading = get_sub_field('proecess_heading');
$content = get_sub_field('process_content');
$image = get_sub_field('process_image');
?>
<section class="container py-5 new-age">
   <!-- Header -->
   <div class="row mb-5">
      <div class="col-lg-12">
         <h2 class="section-title">
            <?php  
            $words = explode(" ", $heading);
            $lastWord = array_pop($words);
            $remainingText = implode(" ", $words);
            ?>
            <?php echo $remainingText; ?> 
            <span class="last-word"><?php echo $lastWord; ?></span>
         </h2>
         <!--
         <div class="devideragn ma">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
         </div>
        -->
      </div>
      <!-- <div class="col-lg-6 d-flex align-items-center">
         <p class="text-muted fnt">
            Lorem Ipsum is simply dummy text of the printing and typesetting industry.
         </p>
      </div> -->
   </div>
   <!-- Content -->



    <?php 
    $process_list = get_sub_field('process_list');
  
    if($process_list): 

        // Left & Right array
        $left_items  = [];
        $right_items = [];

        foreach($process_list as $index => $item){

            // Odd -> Left | Even -> Right
            if(($index + 1) % 2 != 0){
                $left_items[] = $item;
            } else {
                $right_items[] = $item;
            }
        }
    ?>
    <div class="row align-items-center">

        <!-- Left Features -->
        <div class="col-lg-4">

            <?php foreach($left_items as $index => $item): ?>

                <?php if($index != 0): ?>
                    <div class="divider"></div>
                <?php endif; ?>

                <div class="mb-4">
                    <div class="feature-number">
                        <?php echo ($index * 2) + 1; ?>
                    </div>

                    <h3 class="feature-title">
                        <?php echo $item['process_title']; ?>
                    </h3>

                    <p class="text-muted1">
                        <?php echo $item['process_content']; ?>
                    </p>
                </div>

            <?php endforeach; ?>

        </div>

        <!-- Center Image -->
        <?php if($image): ?>
        <div class="col-lg-4 center-image my-4 my-lg-0 dn-m">
            <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
        </div>
        <?php endif; ?>

        <!-- Right Features -->
        <div class="col-lg-4">

            <?php foreach($right_items as $index => $item): ?>

                <?php if($index != 0): ?>
                    <div class="divider"></div>
                <?php endif; ?>

                <div class="mb-4">

                    <div class="feature-number">
                        <?php echo ($index * 2) + 2; ?>
                    </div>

                    <h3 class="feature-title">
                        <?php echo $item['process_title']; ?>
                    </h3>

                    <p class="text-muted1">
                        <?php echo $item['process_content']; ?>
                    </p>

                </div>

            <?php endforeach; ?>

            <div class="shape2">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/botttom-tab.png">
            </div>

        </div>

    </div>
    <?php endif; ?>

</section>