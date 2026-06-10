<?php 
$heading = get_sub_field('story_heading'); ?>
<section class="process-header tp-30 be-prt-sccs-stry">
   <div class="container">
      <div class="row align-items-center">
         <!-- LEFT TITLE -->
         <div class="col-lg-12">
            <h2 class="process-title font-zse">
               <?php  
                $words = explode(" ", $heading);
                $lastWord = array_pop($words);
                $remainingText = implode(" ", $words);
               ?>
               <?php echo $remainingText; ?> 
               <span class="last-word"><?php echo $lastWord; ?></span>
            </h2>
            <!--
            <div class="devider succ">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/underline.png">
            </div>
            -->
         </div>
         <!-- RIGHT DESCRIPTION -->
         <!-- <div class="col-lg-6">
            <p class="process-header-text">
               Lorem Ipsum is simply dummy text of the
               printing and typesetting industry.
            </p>
         </div> -->
      </div>
   </div>
</section>
<?php 
if(have_rows('stories')): ?>
<section class="success-stories position-relative">
    <div class="container">

        <!-- Decorative Shapes -->
        

        <div class="success-stories-slider">
        <div class="success-stories-track">

            <?php $i = 1; while(have_rows('stories')): the_row(); 
                $title = get_sub_field('stitle');
                $content = get_sub_field('scontent');
            if($i == 1): ?>
                <!-- CARD 1 (TOP FULL WIDTH ON DESKTOP) -->
                <div class="success-stories-slide full">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/crc1.png" class="shap top-left" alt="">
                    <div class="case-card bg-blue">
                        <div class="boxess">
                        <div class="cnt-bxes">
                            <h3><?php echo $title; ?></h3>
                        </div>
                        <div class="icons-bx">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/frwdarr.png">
                        </div>
                        </div>
                        <?php echo $content; ?>
                        
                        <?php if(have_rows('stats')): ?>
                            <div class="stats">
                                <?php while(have_rows('stats')): the_row();
                                    $value = get_sub_field('stats_value');
                                    $label = get_sub_field('stats_label');
                                ?>
                                <div class="stat">
                                    <h4><?php echo $value; ?></h4>
                                    <span><?php echo $label; ?></span>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>



                    </div>
                </div>
            <?php elseif($i == 2): ?>
            <!-- CARD 2 -->
            <div class="success-stories-slide half">
                <div class="case-card bg-pink">
                    <div class="boxess1">
                    <div class="icons-bx2">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/frwdarr.png">
                    </div>
                    <div class="cnt-bxes">
                        <h3><?php echo $title; ?></h3>
                    </div>
                    </div>
                    <?php echo $content; ?>
                    <?php if(have_rows('stats')): ?>
                        <div class="stats">
                            <?php while(have_rows('stats')): the_row();
                                $value = get_sub_field('stats_value');
                                $label = get_sub_field('stats_label');
                            ?>
                            <div class="stat">
                                <h4><?php echo $value; ?></h4>
                                <span><?php echo $label; ?></span>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php elseif($i==3): ?>
            <!-- CARD 3 -->
            <div class="success-stories-slide half">
            
            <div class="case-card bg-purple">
                <div class="boxess1">
                    <div class="icons-bx3">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/frwdarr.png">
                    </div>
                    <div class="cnt-bxes">
                        <h3><?php echo $title; ?></h3>
                    </div>
                </div>
                <?php echo $content; ?>
                <?php if(have_rows('stats')): ?>
                    <div class="stats">
                        <?php while(have_rows('stats')): the_row();
                            $value = get_sub_field('stats_value');
                            $label = get_sub_field('stats_label');
                        ?>
                        <div class="stat">
                            <h4><?php echo $value; ?></h4>
                            <span><?php echo $label; ?></span>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/crc2.png" class="shap bottom-right" alt="">
            </div>
            <?php endif; ?>
            <?php 
            if($i == 3){
                $i = 0;
            }
            $i++;
        
            endwhile; ?>

        </div>
        </div>

        <!-- Dots (Mobile Only) -->
        <div class="success-stories-dots">
        <span class="active"></span>
        <span></span>
        <span></span>
        </div>

    </div>
</section>

<?php endif; ?>