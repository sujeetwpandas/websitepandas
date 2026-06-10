<?php 
$heading = get_sub_field('testimonial_heading');
$image = get_sub_field('testimonial_image');
?>
<section class="testimonial-section">
    <div class="container">
    <h2 class="testimonial-title"><?php echo $heading; ?></h2>
    <div class="devideragn test">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
        </div>
    <div class="testimonial-row">
        <!-- LEFT FIXED IMAGE -->
        <?php if($image): ?>
        <div class="testimonial-left">
            <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
        </div>
        <?php endif; ?>
        <!-- RIGHT CONTENT -->
        <div class="testimonial-right">
            <?php while(have_rows('testimonials')): the_row();
                    $name = get_sub_field('testimonial_name');
                    $content = get_sub_field('testimonial_content');
                ?>
            <div class="testimonial-slide active">
                <?php echo $content; ?>
                <div class="line"></div>
                <h4><?php echo $name; ?></h4>
            </div>
            <?php endwhile; ?>
            
            <!-- DOTS -->
            <div class="testimonial-dots">
                <span class="dot active" data-index="0"></span>
                <span class="dot" data-index="1"></span>
                <span class="dot" data-index="2"></span>
            </div>
        </div>
    </div>
    <div class="shape3">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/star-icon.png">
    </div>
    </div>
</section>