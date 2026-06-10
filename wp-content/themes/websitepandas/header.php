<!DOCTYPE html>
<html <?php language_attributes(); ?>>
   <head>
 <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
      <!-- Google Font -->
      <!-- Bootstrap CSS -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
      <link rel="stylesheet" type="text/css" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/css/style.css">
      <!-- Custom CSS -->
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<style>
    .testimonial-slide::before {
  content: "";
  position: absolute;
  top: -150px;
  left: 0;
  width: 450px;
  height: 450px;
  background: url("<?php echo get_stylesheet_directory_uri(); ?>/assets/images/coma.png") no-repeat;
  background-size: contain;
  opacity: 1; /* soft like screenshot */
}
@media (max-width: 992px) {
   .testimonial-slide::before{
      width: 200px;
      top: unset;
   }
}
/* =========================
   Desktop Multi Level Menu
========================= */

@media (min-width:992px){

    /* sab submenu hide */
    .navbar-nav .dropdown-menu{
        display:none !important;
    }

    /* sirf first level open */
    .navbar-nav > li.dropdown:hover > .dropdown-menu{
        display:block !important;
    }

    /* third level hide */
    .navbar-nav .dropdown-menu .dropdown > .dropdown-menu{
        display:none !important;
        position:absolute;
        top:0;
        left:unset;
        min-width:280px;
		right: 100%;
    }
	.dropdown-item {
	  padding: 12px;
	  border-bottom: 1px solid #f2f2f2;
	}
	.dropdown-item:focus, .dropdown-item:hover {
	  color: #fff;
	  background-color: #ff6700;
	}
	.dropdown-menu {
	  padding: 0;
	}
    /* sirf hovered item ka third level open */
    .navbar-nav .dropdown-menu .dropdown:hover > .dropdown-menu{
        display:block !important;
    }
	.dropdown-menu .dropdown > .dropdown-item::after{
        content: "›";
        float: right;
        font-size: 20px;
        line-height: 1;
        margin-left: 10px;
    }
}
	.dropdown-menu .dropdown > .dropdown-item::after{
        content: "›";
        float: right;
        font-size: 20px;
        line-height: 1;
        margin-left: 10px;
    }
	.dropdown-item {
	  padding: 10px;
	  border-bottom: 1px solid #f2f2f2;
	}
	.dropdown-item:focus, .dropdown-item:hover {
	  color: #fff;
	  background-color: #ff6700;
	}
	.dropdown-item.active, .dropdown-item:active{
		background-color: #ff6700;
	}
/* =========================
   Mobile Menu
========================= */

@media (max-width: 991px) {

    .navbar-nav .dropdown-menu {
        display: none !important;
        position: static !important;
        transform: none !important;
        width: 100%;
        border: 0;
        box-shadow: none;
        padding-left: 15px;
    }

    .navbar-nav .dropdown-menu.show {
        display: block !important;
    }

    .navbar-nav .dropdown-menu .dropdown-menu {
        padding-left: 15px;
    }
	.navbar.navbar-expand-lg.bg-white1.shadow-sm1.sticky-top {
	  padding-left: 15px !important;
	  padding-right: 15px !important;
	}
	.nav-item.dropdown .dropdown-menu.show{
		padding-left: 0;
	}
}
</style>
   </head>
   <body <?php body_class(); ?>>
      <!-- ================= NAVBAR ================= -->
      <!-- <nav class="navbar navbar-expand-lg bg-white shadow-sm">
         <div class="container">
             <a class="navbar-brand" href="#">Website Pandas</a>
         
             <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
                 <span class="navbar-toggler-icon"></span>
             </button>
         
             <div class="collapse navbar-collapse" id="mainMenu">
                 <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                     <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
                     <li class="nav-item"><a class="nav-link" href="#">Design & Development</a></li>
                     <li class="nav-item"><a class="nav-link" href="#">Digital Marketing</a></li>
                     <li class="nav-item"><a class="nav-link" href="#">Technologies</a></li>
                     <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
                     <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                 </ul>
         
                 <a href="#" class="btn btn-orange">Start a Project</a>
             </div>
         </div>
         </nav> -->
      
      <nav class="navbar navbar-expand-lg bg-white1 shadow-sm1 sticky-top">
         <div class="container bdr-btm">
            <a class="navbar-brand fw-bold" href="<?php echo esc_url(home_url()); ?>">
               <?php if($logo = get_field('header_logo','option')): ?>
                  <img src="<?php echo $logo['url']; ?>" alt="<?php bloginfo('name'); ?>">
               <?php else: ?>
                  <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/new-logo-1.webp">
               <?php endif; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainMenu">
               <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                  <?php
                  wp_nav_menu([
                     'theme_location' => 'menu-1',
                     'container'      => '',
                     'items_wrap'     => '%3$s',   // sirf <li> items, koi wrapper nahi
					  'depth'          => 3,
					  'fallback_cb'    => false,
                     'walker'         => new Bootstrap_Nav_Walker(),
                  ]);
                  ?>
               </ul>

               <?php if($button = get_field('header_button','option')): ?>
                  <a href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>" class="btn btn-orange d-none d-lg-inline-block"><?php echo $button['title']; ?></a>
               <?php endif; ?>

            </div>
         </div>
      </nav>