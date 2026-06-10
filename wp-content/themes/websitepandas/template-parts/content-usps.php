<?php 
$heading = get_sub_field('usp_heading');
$style = get_sub_field('usp_style');

if(empty($style)): ?>
<section class="heading-section ser-seo google-ads-page cust-web-dsn">
   <div class="container">
      <div class="row heading-bx">
         <div class="col-lg-12 heading-main">
            <h2 class="revenue-title fnt-ppc">
               <?php  
                $words = explode(" ", $heading);
                $lastWord = array_pop($words);
                $remainingText = implode(" ", $words);
               ?>
               <?php echo $remainingText; ?> 
               <span class="last-word"><?php echo $lastWord; ?></span>
            </h2>
            <div class="devider ppc-succ">
               <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/underline.png">
            </div>
         </div>
      </div>
   </div>
</section>
<section class="seo-services-section google-ads-page cust-web-dsn">
   <div class="container">
      <div class="row g-4">
        <?php while(have_rows('usps')): the_row(); 
            $title = get_sub_field('usp_title');
            $class = get_sub_field('usp_class');
            $content = get_sub_field('usp_content');
        ?>
         <div class="col-lg-6">
            <div class="seo-service-card <?php echo $class; ?>">
               <h4><?php echo $title; ?></h4>
               <?php echo $content; ?>
            </div>
         </div>
         <?php endwhile; ?>
         <div class="col-lg-6">
            <div class="seo-service-card green">
               <h4>Planning & Information Architecture</h4>
               <p>We make navigation easy on your website, so that your users can find
                  information quickly. Our process includes sitemaps, wireframes, and
                  content organization to create a smooth browsing experience. A wellstructured site keeps visitors engaged, improves navigation, and leads
                  them to key actions without confusion.
               </p>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="seo-service-card blue">
               <h4>Creative Design</h4>
               <p>You need a website that mirrors your brand image. Trust us, it s not as easy
                  as it sounds. We focus on impressive layouts that are easy to navigate and
                  match your business identity. Every detail, from color schemes to
                  typography, is carefully selected to create a site that s both functional and
                  engaging.
               </p>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="seo-service-card blue">
               <h4>Responsive Development</h4>
               <p>A website must work flawlessly on all devices. Our development team
                  builds responsive, mobile-friendly designs that adjust seamlessly to
                  different screen sizes. Whether on a phone, tablet, or desktop, visitors get
                  a consistent, user-friendly experience that keeps them engaged and
                  encourages action.
               </p>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="seo-service-card purple">
               <h4>Quality Assurance (QA)</h4>
               <p>At Website Pandas, quality always comes first. To ensure that
                  your website passes the most stringent quality checks, we test the
                  site for speed, security, accessibility, and functionality before
                  launching. With us, you get a smooth-running website.
               </p>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="seo-service-card purple">
               <h4>Launch & Optimization</h4>
               <p>Launching a website is definitely a huge leap for your business. Once your
                  site goes live, we begin monitoring site performance. Our experts gather
                  user data and make improvements based on real-time data. From
                  technical updates to content optimization, we ensure your website stays
                  efficient, up-to-date, and aligned with your business goals.
               </p>
            </div>
         </div>
      </div>
   </div>
</section>

<?php else: ?>

<section class="heading-section seo-tren google-ads-page web-dev-prtnr">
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
<section class="wed-dev-expertise-section">
   <div class="container">
    <?php while(have_rows('usps')): the_row(); 
        $title = get_sub_field('usp_title');
        $class = get_sub_field('usp_class');
        $content = get_sub_field('usp_content');
    ?>
      <div class="web-dev-expertise-box <?php echo $class; ?>">
         <h3><?php echo $title; ?></h3>
         <?php echo $content; ?>
      </div>
      <?php endwhile; ?>
      <div class="web-dev-expertise-box red">
         <h3>Flexible Engagement Models</h3>
         <p>
            Every business has unique needs, and we adapt to yours. Whether you need
            a dedicated team, short-term support, or full-scale project execution,
            we offer engagement models that fit your goals. No rigid contracts, no
            one-size-fits-all approach—just flexible solutions tailored to your
            budget and project scope.
         </p>
      </div>
      <div class="web-dev-expertise-box purple">
         <h3>Trusted Development Partner Since 2015</h3>
         <p>
            We’re not just another web development agency—we’re a long-term partner
            invested in your success. Since 2015, we’ve delivered 1,200+ websites for
            startups, enterprises, and global brands. Our track record speaks for
            itself, with a loyal client base that trusts us for quality, reliability,
            and innovative solutions.
         </p>
      </div>
      <div class="web-dev-expertise-box blue">
         <h3>Clarity</h3>
         <p>
            No technical jargon, no confusing processes—just clear, transparent
            communication. We keep you in the loop at every stage of development,
            ensuring your vision is fully realized. Expect regular updates,
            straightforward timelines, and honest feedback.
         </p>
      </div>
      <div class="web-dev-expertise-box orange">
         <h3>Proven Record</h3>
         <p>
            Each website we build is another success story in the making. We’ve worked
            with clients ranging from fresh startups to Fortune 500 companies. Real
            results—higher traffic, better conversions, and smoother user experiences.
         </p>
      </div>
   </div>
   </div>
</section>
<?php endif; ?>