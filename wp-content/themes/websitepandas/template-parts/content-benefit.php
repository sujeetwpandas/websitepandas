<?php 
$heading = get_sub_field('bheading');
$content = get_sub_field('bcontent');
$image = get_sub_field('bimage');
?>
<section class="heading-section nyc-bene-heading">
   <div class="Benefit-dtstr">
      <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/ppc-frst-dotted.png">
   </div>
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            

            <div class="heading-wrap">
                <h2 class="revenue-title insp">
                    How Our PPC Services Benefit Your Business?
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

<section class="new-york-services-section">
  <div class="container">
    <div class="row align-items-stretch g-4">

      <!-- Left Image -->
      <div class="col-lg-6 pding-rgt">
        <div class="new-york-image-box frmb-none">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/bussines.png" alt="PPC Services">
        </div>
        <div class="fr-dsktop-none bene-img-bx">
           <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/frm-ben.png" alt="PPC Services">
        </div>
      </div>

      <!-- Right Content -->
      <div class="col-lg-6 pding-lft">
        <div class="new-york-content-box">
          <?php echo $content; ?>
          <p class="new-york-intro">
            Our comprehensive array of PPC services has been designed to deliver measurable results and increase your leads while keeping costs low. Here are some ways in which our services can boost your business growth:
          </p>

          <ul class="new-york-list">
            <li>We specialize in creating targeted campaigns that highlight your brand to the right audience that is more likely to convert into customers.</li>
            <li>We analyze strategies and data in real time to identify what is working for you and what clearly isn’t.</li>
            <li>By reducing wasted spend and focusing on aspects that bring in results, we help increase your visibility while optimizing every dollar of your ad budget.</li>
            <li>Fueled by the goal of getting you the best results, we keep working on improving ad placements, keyword targeting, and bid strategies, keeping your business competitive across search engines.</li>
            <li>We offer personalized PPC solutions for all your digital marketing needs be it improving brand awareness, increasing leads, or enhancing sales.</li>
          </ul>

          <p class="new-york-outro">
            Let us take care of your ad campaigns and relieve you from the stresses of overspending or incompetent strategies, while you work on growing your business.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>
