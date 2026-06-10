<?php 
$heading = get_sub_field('tabheading');

if(have_rows('counters')): ?>
<section class="heading-section brnd-digi <?php echo (!is_front_page())?'bg-white':''; ?>">
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <h2 class="revenue-title fnt-60">
              <?php  
                $words = explode(" ", $heading);
                $lastWord = array_pop($words);
                $remainingText = implode(" ", $words);
               ?>
               <?php echo $remainingText; ?> 
               <span class="last-word"><?php echo $lastWord; ?></span>
            </h2>
            <!--
            <div class="devidernew tbund wdth-65">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/underline.png">
            </div>
            -->
         </div>
      </div>
   </div>
</section>

<section class="services-section">
<div class="container">
<div class="row align-items-start">
    <!-- LEFT TABS -->
    <div class="col-lg-6">
        <div class="nav flex-column nav-pills service-tabs mt-4" role="tablist">
            <?php $i = 1; while(have_rows('counters')): the_row(); 
                    if($title = get_sub_field('tab_title')):
            ?>
                <button class="nav-link <?php echo ($i == 1)?'active':''; ?>" data-bs-toggle="pill" data-bs-target="#ppc<?php echo $i; ?>"><?php echo $title; ?></button>
            <?php $i++; endif; endwhile; ?>
            <!--
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#smm">Social Media Marketing</button>
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#fb">Facebook Marketing</button>
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#ads">Google Ads Management</button>
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#seo">Search Engine Optimization</button>
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#shop">Shopify Services</button>
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#ecom">eCommerce Development</button>
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#web">Website Design</button>
            -->
        </div>
    </div>
    <!-- RIGHT CONTENT -->
    <div class="col-lg-6">
        <div class="tab-content">
            <?php $i = 1; while(have_rows('counters')): the_row(); 
                $title = get_sub_field('tab_title'); 
                $image = get_sub_field('tab_image');
                $content = get_sub_field('tab_content');
                $button = get_sub_field('tab_button');
                ?>
            <!-- TAB 1 -->
            <div class="tab-pane fade <?php echo ($i == 1)?'show active':''; ?>" id="ppc<?php echo $i; ?>">
                <div class="ppc-card <?php echo (!is_front_page())?'ppc-card-inner':''; ?>">
                    <?php 
                    if(is_front_page()):
                    if($image): ?>
                    <!-- FLOATING IMAGE -->
                    <div class="ppc-image-wrap">
                        <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                    </div>
                    <?php endif; endif; ?>
                    <!-- CONTENT -->
                    <div class="ppc-content">
                        <h3><?php echo $title; ?></h3>
                        <?php echo $content; 
                        
                        if($button): ?>
                            <a class="ppc-btn" href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>"><?php echo $button['title']; ?> →</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php $i++; endwhile; ?>
        </div>
    </div>
</div>
<div class="shape1">
    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/botttom-tab.png">
</div>
</div>
</section>
<?php endif; ?>