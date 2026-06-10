<?php 
$image = get_sub_field('banner_image');
$subtitle = get_sub_field('banner_subtitle');
$title = get_sub_field('banner_title');
$content = get_sub_field('banner_content');
$button = get_sub_field('banner_button');
if(!empty($image) || !empty($title) || !empty($content) || !empty($button)): ?>
<!-- ================= HERO SECTION ================= -->
<section class="hero-section">
    <div class="container text-center position-relative">
    <!-- Top Right Star -->
    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/star-icon.png" class="hero-star-img" alt="star">
    <?php if(!empty($subtitle) || !empty($title)): ?>
    <h1 class="hero-title">
        <?php echo $subtitle; ?> <span class="gradient-text"><?php echo $title; ?></span>
    </h1>
    <?php endif; 
    
    if($content): ?>
    <p class="hero-subtext mx-auto">
        <?php echo $content; ?>
    </p>
    <?php endif; 
    
    if(!empty($button)): ?>
    <a href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>" class="btn btn-orange hero-btn"><?php echo $button['title']; ?></a>
    <?php endif; 
    
    if($image): ?>
        <!-- Dashboard Image -->
        <div class="hero-image-wrap">
            <img src="<?php echo $image; ?>" alt="Dashboad">
        </div>
        <!-- Bottom Right Dots -->
    <?php endif; ?>
    </div>
    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/nbrrght.png" class="hero-dots-img" alt="dots">
</section>
<?php endif; ?>