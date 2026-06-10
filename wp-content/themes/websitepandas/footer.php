<?php
$email = get_field('email','option');
$phone1 = get_field('phone1','option');
$phone_2 = get_field('phone_2','option');
$facebook = get_field('facebook_profile','option');
$instagram = get_field('instagram_profile','option');
$linkedin = get_field('linkedin_profile','option');
$pinterest = get_field('pinterest_profile','option');
$youtube = get_field('youtube_profile','option');
$twitter = get_field('twitter_profile','option');
?>

      <footer class="footer">
        <div class="container">
          <?php //echo do_shortcode('[mc4wp_form id=212]'); ?>
            <div class="subscribe-box">
            <p>Subscribe For Updates And Insights</p>
            <div class="subscribe-form">
               <input type="email" placeholder="Enter your email" />
               <button>SUBSCRIBE</button>
            </div>
         </div>
            <div class="row">
              <?php if(has_nav_menu('menu-service')): ?>
                <div class="col-lg-3">
                    <div class="footer-col">
                       <p>Design & Development</p>
                       <ul>
                          <?php
                          wp_nav_menu([
                            'theme_location' => 'menu-service',
                            'container' => '',
                            'items_wrap' => '%3$s',
                          ]); 
                          ?>
                       </ul>
                    </div>
                </div>
              <?php endif; 
              
              if(has_nav_menu('menu-2')): ?>
                <div class="col-lg-3">
                    <div class="footer-col">
                       <p>Digital Marketing</p>
                       <ul>
                          <?php
                          wp_nav_menu([
                            'theme_location' => 'menu-2',
                            'container' => '',
                            'items_wrap' => '%3$s',
                          ]); 
                          ?>
                       </ul>
                    </div>
                </div>
              <?php endif; 
              
              if(has_nav_menu('menu-3')): ?>
                <div class="col-lg-3">
                    <div class="footer-col">
                       <p>Other Links</p>
                       <ul>
                          <?php
                          wp_nav_menu([
                            'theme_location' => 'menu-3',
                            'container' => '',
                            'items_wrap' => '%3$s',
                          ]); 
                          ?>
                       </ul>
                    </div>
                </div>
              <?php endif; ?>

                <div class="col-lg-3">
                    <div class="footer-col">
                       <p>Contact Us</p>
                       <ul class="contact">
                        <?php if($email): ?>
                          <li><i class="fa-regular fa-envelope"></i> <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a></li>
                        <?php endif; 
                        
                        if($phone1): ?>
                          <li><i class="fa-solid fa-phone-volume"></i> <a href="tel:<?php echo $phone1; ?>"><?php echo $phone1; ?></a></li>
                        <?php endif; 
                        
                        if($phone_2): ?>
                          <li><i class="fa-solid fa-phone-volume"></i> <a href="tel:<?php echo $phone_2; ?>"><?php echo $phone_2; ?></a></li>
                        <?php endif; ?>
                       </ul>
                       <p class="follow">Follow Us On</p>
                       <div class="socials">
                        <?php if($facebook): ?>
                        <span><a href="<?php echo $facebook; ?>" target="_blank"><i class="fa-brands fa-facebook"></i></a></span>
                        <?php endif; 
                        
                        if($instagram): ?>
                          <span><a href="<?php echo $instagram; ?>" target="_blank"><i class="fa-brands fa-instagram"></i></a></span>
                        <?php endif;
                        
                        if($linkedin): ?>
                          <span><a href="<?php echo $linkedin; ?>" target="_blank"><i class="fa-brands fa-linkedin"></i></a></span>
                        <?php endif; 
                        
                        if($pinterest): ?>
                          <span><a href="<?php echo $pinterest; ?>" target="_blank"><i class="fa-brands fa-pinterest"></i></a></span>
                        <?php endif; 
                        
                        if($youtube): ?>
                          <span><a href="<?php echo $youtube; ?>" target="_blank"><i class="fa-brands fa-square-youtube"></i></a></span>
                        <?php endif; 
                        
                        if($twitter): ?>
                          <span><a href="<?php echo $twitter; ?>" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></span>
                        <?php endif; ?>
                       </div>
                    </div>
                </div>
            </div>
        </div>
         <!-- Subscribe -->
         
         <!-- Footer Content -->
         <!-- <div class="footer-content">
          
            
            
            
         </div> -->
         <!-- Bottom -->
          <!--
         <div class="footer-bottom">
            Copyright ©2026, All rights reserved  / Privacy Policy
         </div>
      </footer>
      <!-- Bootstrap JS -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
      <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

      <script>
         document.addEventListener('DOMContentLoaded', function () {
           const slides = document.querySelectorAll('.testimonial-slide');
           const dots = document.querySelectorAll('.dot');
           let index = 0;
         
           function showSlide(i) {
             slides.forEach(slide => slide.classList.remove('active'));
             dots.forEach(dot => dot.classList.remove('active'));
             slides[i].classList.add('active');
             dots[i].classList.add('active');
             index = i;
           }
         
           dots.forEach(dot => {
             dot.addEventListener('click', function () {
               showSlide(parseInt(this.dataset.index));
             });
           });
         
           setInterval(() => {
             index = (index + 1) % slides.length;
             showSlide(index);
           }, 5000);
         });
      </script>
      <script>
         const track = document.querySelector(".success-stories .slider-track");
         const slides = document.querySelectorAll(".success-stories .slider-slide");
         const dotsContainer = document.querySelector(".success-stories .dots");
         
         let current = 0;
         
         function updateSlider() {
           track.style.transform = `translateX(-${current * 100}%)`;
         
           document.querySelectorAll(".success-stories .dots button").forEach((dot, i) => {
             dot.classList.toggle("active", i === current);
           });
         }
         
         slides.forEach((_, i) => {
           const dot = document.createElement("button");
           dot.addEventListener("click", () => {
             current = i;
             updateSlider();
           });
           dotsContainer.appendChild(dot);
         });
         
         updateSlider();
      </script>


      <script>
jQuery(document).ready(function ($) {

    $('.brand-section .col-lg-10 > .row').slick({
        slidesToShow: 6,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2000,
        arrows: false,
        dots: false,
        infinite: true,
        responsive: [
            {
                breakpoint: 1200,
                settings: { slidesToShow: 5 }
            },
            {
                breakpoint: 992,
                settings: { slidesToShow: 3 }
            },
            {
                breakpoint: 768,
                settings: { slidesToShow: 3 }
            },
            {
                breakpoint: 576,
                settings: { slidesToShow: 2 }
            }
        ]
    });

});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

  if (window.innerWidth > 767) return;

  const track = document.querySelector(".success-stories-track");
  const slides = document.querySelectorAll(".success-stories-slide");
  const dots = document.querySelectorAll(".success-stories-dots span");

  let index = 0;
  let startX = 0;
  let endX = 0;

  function updateSlider() {
    track.style.transform = `translateX(-${index * 100}%)`;
    dots.forEach(dot => dot.classList.remove("active"));
    dots[index].classList.add("active");
  }

  track.addEventListener("touchstart", e => {
    startX = e.touches[0].clientX;
  });

  track.addEventListener("touchmove", e => {
    endX = e.touches[0].clientX;
  });

  track.addEventListener("touchend", () => {
    if (startX - endX > 50 && index < slides.length - 1) {
      index++;
    } else if (endX - startX > 50 && index > 0) {
      index--;
    }
    updateSlider();
  });

  dots.forEach((dot, i) => {
    dot.addEventListener("click", () => {
      index = i;
      updateSlider();
    });
  });

});
</script>
<script>
new Swiper(".seoSwiper", {
  slidesPerView: 2,
  slidesPerGroup: 2,
  grid: {
    rows: 2,
    fill: "row"
  },
  spaceBetween: 24,
  loop: true,
  autoplay: {
    delay: 3500,
    disableOnInteraction: false
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true
  },
  breakpoints: {
    0: {
      slidesPerView: 1,
      slidesPerGroup: 1,
      grid: { rows: 1 }
    },
    768: {
      slidesPerView: 2,
      slidesPerGroup: 2,
      grid: { rows: 1 }
    },
    992: {
      slidesPerView: 2,
      slidesPerGroup: 2,
      grid: { rows: 2 }
    }
  }
});
</script>
<script>
   const slider = document.getElementById('statsSlider');
   const bars = document.querySelectorAll('.slider-progress .bar');
   
   slider.addEventListener('slide.bs.carousel', function (e) {
     bars.forEach(b => b.classList.remove('active'));
     bars[e.to].classList.add('active');
   });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const grid = document.querySelector(".blog-grid");
  if (!grid) return;

  // Add swiper class
  grid.classList.add("swiper");

  // Create wrapper
  const wrapper = document.createElement("div");
  wrapper.className = "swiper-wrapper";

  // Move cards into swiper slides
  [...grid.children].forEach(card => {
    const slide = document.createElement("div");
    slide.className = "swiper-slide";
    slide.appendChild(card);
    wrapper.appendChild(slide);
  });

  grid.appendChild(wrapper);

  // Init Swiper
  new Swiper(".blog-grid", {
    slidesPerView: 3,
    spaceBetween: 24,
    loop: true,
    grabCursor: true,

    autoplay: {
      delay: 3000,          // ⏱ Auto slide speed
      disableOnInteraction: false,
      pauseOnMouseEnter: true,
    },

    breakpoints: {
      0: {
        slidesPerView: 1,
      },
      768: {
        slidesPerView: 2,
      },
      1024: {
        slidesPerView: 3,
      }
    }
  });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

  const tabs = document.querySelectorAll('.service-tabs .nav-link');
  const originalTabContent = document.querySelector('.services-section .tab-content');

  function handleMobile(tab) {
    if (window.innerWidth > 767) {
      // Desktop: restore original content
      if (originalTabContent) originalTabContent.style.display = '';
      document.querySelectorAll('.mobile-tab-content').forEach(el => el.remove());
      return;
    }

    // Mobile: hide original right content
    if (originalTabContent) originalTabContent.style.display = 'none';

    const targetId = tab.getAttribute('data-bs-target');
    const content = document.querySelector(targetId);
    if (!content) return;

    // Remove old injected content
    document.querySelectorAll('.mobile-tab-content').forEach(el => el.remove());

    // Clone active content
    const clone = content.cloneNode(true);
    clone.classList.add('mobile-tab-content', 'active', 'show');

    // Insert just after active tab
    tab.insertAdjacentElement('afterend', clone);
  }

  // On tab change
  tabs.forEach(tab => {
    tab.addEventListener('shown.bs.tab', function () {
      handleMobile(this);
    });
  });

  // Initial load
  const activeTab = document.querySelector('.service-tabs .nav-link.active');
  if (activeTab) handleMobile(activeTab);

  // On resize (rotate / responsive)
  window.addEventListener('resize', () => {
    const active = document.querySelector('.service-tabs .nav-link.active');
    if (active) handleMobile(active);
  });

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    if (window.innerWidth < 1024) {

        document.querySelectorAll('.navbar-nav .dropdown > a').forEach(function(link) {

            link.addEventListener('click', function(e) {

                let submenu = this.nextElementSibling;

                if (!submenu || !submenu.classList.contains('dropdown-menu')) {
                    return;
                }

                e.preventDefault();

                let siblings = this.parentElement.parentElement.children;

                Array.from(siblings).forEach(function(item) {

                    if (item !== link.parentElement) {

                        item.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                            menu.classList.remove('show');
                        });

                    }

                });

                submenu.classList.toggle('show');

            });

        });

    }

});
	
	document.addEventListener('DOMContentLoaded', function () {

    const btn = document.querySelector('.navbar-toggler');
    const menu = document.querySelector('#mainMenu');

    btn.addEventListener('click', function (e) {

        e.preventDefault();

        if (menu.style.display === 'block') {
            menu.style.display = 'none';
        } else {
            menu.style.display = 'block';
        }

    });

});
</script>
      <?php wp_footer(); ?>
   </body>
</html>