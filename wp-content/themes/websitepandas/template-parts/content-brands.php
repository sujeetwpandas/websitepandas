<?php
$title = get_sub_field('brand_title');

if(have_rows('counter_list')): ?>
<!-- ================= BRAND LOGOS ================= -->
<section class="py-5 bg-white brand-section">
    <div class="container">
    <div class="row g-3">
        <?php if($title): ?>
        <div class="col-lg-2 txt-mid">
            <div class="brand-logo">
                <p><?php echo $title; ?></p>
            </div>
        </div>
        <?php endif; ?>
        <div class="col-lg-10">
            <div class="row g-3 justify-content-center text-center">
                <?php while(have_rows('counter_list')): the_row(); 
                if($logo = get_sub_field('brand_logo')): ?>
                <div class="col-6 col-sm-4 col-md-2">
                    <div class="brand-box g-bdr">
                        <img src="<?php echo $logo['url']; ?>" alt="<?php echo $logo['alt']; ?>">
                    </div>
                </div>
                <?php endif; endwhile; ?>
                
            </div>
        </div>
    </div>
    </div>
</section>
<?php endif; ?>