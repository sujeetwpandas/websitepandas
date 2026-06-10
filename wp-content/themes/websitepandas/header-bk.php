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
      .blog-section{
         padding:70px 0;
         }
         .sidebar-box{
         margin-bottom:30px;
         }
         .list-item-btn h3 {
         padding: 20px 20px;
         text-align: center;
         box-shadow: 0px 8px 8px rgba(0, 0, 0, 0.21);
         color: #000;
         margin-bottom: 30px;
         border-radius: 50px;
         }
         .list-item-btn h3 a {
         text-decoration: none;
         color: #000;
         font-weight: 700;
         }
         h3.active {
         background: #ff6700;
         color: #fff;
         }
         h3.active a{
         color: #fff;
         }
         .search-box{
         display:flex;
         overflow:hidden;
         border-radius:8px;
         }
         .search-box input{
         width:100%;
         border:none;
         background:#ececec;
         padding:12px 15px;
         outline:none;
         }
         .search-box button{
         width:60px;
         border:none;
         background:#000;
         color:#fff;
         font-size:22px;
         }
         .sidebar-title{
         display:inline-block;
         background:#ececec;
         padding:8px 15px;
         border-radius:8px;
         font-size:18px;
         font-weight:700;
         margin-bottom:20px;
         }
         .filter-list{
         list-style:none;
         padding:0;
         margin:0;
         }
         .filter-list li{
         margin-bottom:10px;
         font-size:18px;
         }
         .popular-post{
         display:flex;
         gap:15px;
         margin-bottom:20px;
         border-bottom:1px solid #ccc;
         padding-bottom:20px;
         }
         .popular-post:last-child{
         border-bottom:none;
         }
         .popular-post img{
         width:90px;
         height:70px;
         object-fit:cover;
         border-radius:8px;
         }
         .popular-post h5{
         font-size:16px;
         line-height:1.4;
         margin:0;
         font-weight:600;
         }
         .newsletter-box{
         background:#000;
         color:#fff;
         border-radius:14px;
         padding:35px 25px;
         }
         .newsletter-box h3{
         font-size:32px;
         margin-bottom:15px;
         }
         .newsletter-box p{
         font-size:15px;
         color:#ddd;
         margin-bottom:25px;
         }
         .newsletter-box input{
         width:100%;
         height:55px;
         border:none;
         border-radius:8px;
         padding:0 15px;
         margin-bottom:20px;
         }
         .newsletter-box button{
         width:100%;
         height:55px;
         border:none;
         background:#ff6700;
         color:#fff;
         border-radius:40px;
         font-size:18px;
         font-weight:600;
         }
         @media(max-width:991px){
         .blog-image img{
         height:220px;
         }
         .blog-title{
         font-size:28px;
         }
         }
         @media(max-width:767px){
         .blog-section{
         padding:50px 0;
         }
         .blog-image img{
         height:200px;
         }
         .blog-title{
         font-size:24px;
         }
         .sidebar-area{
         margin-top:40px;
         }
         }
         /* Section */
         .tech-section {
         padding: 60px 0;
         }
         /* Card */
         .tech-card {
         border: 1px solid #b8b4b4;
         border-radius: 22px;
         padding: 40px 20px;
         background: #fff;
         text-align: center;
         height: 100%;
         }
         span.breadcrumb-text {
         font-size: 22px;
         font-weight: 600;
         }
         .tech-card img {
         max-width: 150px;
         width: 100%;
         object-fit: contain;
         }
         .case-item-bx img{
         width: 100%;
         aspect-ratio: 16/9;
         object-fit: cover;
         border-radius: 20px;
         }
         .case-item-bx {
         padding-top: 30px;
         }
         section.case-study-items-section {
         padding: 70px 0;
         }
         .case-item-bx p {
         font-size: 22px;
         font-weight: 700;
         margin-top: 10px;
         margin-bottom: 0;
         }
         section.case-study-banner {
         background: linear-gradient(90deg, #fff8f3 10%, #ffe6d6 54%, #ffe7e3 99%);
         text-align: center;
         padding: 100px 0;
         }
         .gradient-text {
         font-weight: bold;
         background: linear-gradient(90deg, #ff6700, #ff9349, #ffa7a7);
         -webkit-background-clip: text;
         -webkit-text-fill-color: transparent;
         }
         /* Desktop Grid */
         @media (min-width: 768px) {
         .techSwiper .swiper-wrapper {
         display: grid;
         grid-template-columns: repeat(4, 1fr);
         gap: 25px;
         }
         .techSwiper .swiper-slide {
         width: 100% !important;
         }
         }
         .tech-emp-section{
         /*background:#f3f3f3;*/
         position:relative;
         overflow:hidden;
         }
         .tech-emp-main-title{
         font-size:60px;
         font-weight:800;
         color:#2f2d36;
         margin-bottom:20px;
         line-height:1.1;
         }
         .tech-emp-title-line{
         width:180px;
         height:6px;
         background:#f58220;
         margin:0 auto;
         border-radius:50px;
         position:relative;
         }
         .tech-emp-title-line::before{
         content:'';
         width:110px;
         height:6px;
         background:#f58220;
         position:absolute;
         top:-10px;
         left:35px;
         border-radius:50px;
         }
         .tech-emp-card{
         background:#efefef;
         padding:40px 30px;
         height:100%;
         position:relative;
         transition:0.3s;
         }
         .tech-emp-card:hover{
         transform:translateY(-5px);
         }
         .tech-emp-label{
         position:absolute;
         top:0;
         left:50%;
         transform:translateX(-50%);
         padding:14px 45px;
         color:#fff;
         font-size:32px;
         font-weight:700;
         line-height:1;
         }
         .tech-emp-frontend{
         background: hsl(186.49deg 92.96% 39.02%);
         }
         .tech-emp-backend{
         background: hsl(155.47deg 60.35% 44.51%);
         }
         .tech-emp-database{
         background: hsl(264deg 100% 71.57%);
         }
         .tech-emp-integration{
         background: hsl(213.71deg 83.18% 58.04%);
         }
         .tech-emp-icon{
         text-align:center;
         margin-top:70px;
         margin-bottom:35px;
         }
         .tech-emp-icon img{
         width:50px;
         }
         .tech-emp-list{
         list-style:none;
         padding:0;
         margin:0;
         }
         .tech-emp-list li{
         font-size:22px;
         font-weight:600;
         color:#2d2d2d;
         margin-bottom:18px;
         position:relative;
         padding-left:45px;
         line-height:1.3;
         }
         .tech-emp-list li::before{
         content:'✓';
         position:absolute;
         left:0;
         top:-2px;
         width:28px;
         height:28px;
         border:2px solid #000;
         border-radius:50%;
         display:flex;
         align-items:center;
         justify-content:center;
         font-size:16px;
         font-weight:700;
         }
         /* Responsive */
         @media(max-width:991px){
         .tech-emp-main-title{
         font-size:42px;
         }
         .tech-emp-label{
         font-size:26px;
         padding:12px 35px;
         }
         .tech-emp-list li{
         font-size:20px;
         }
         }
         @media(max-width:767px){
         .tech-emp-main-title{
         font-size:34px;
         }
         .tech-emp-card{
         padding:35px 25px;
         }
         .tech-emp-label{
         font-size:24px;
         width:80%;
         text-align:center;
         }
         .tech-emp-list li{
         font-size:18px;
         }
         }
         /*.shopify-pricing-support-section{
         background:#f3f3f3;
         overflow:hidden;
         }*/
         .shopify-pricing-support-title{
         font-size:62px;
         font-weight:800;
         color:#2f2d36;
         line-height:1.1;
         margin-bottom:18px;
         }
         .shopify-pricing-support-line{
         width:180px;
         height:5px;
         background:#f58220;
         margin:0 auto;
         border-radius:50px;
         position:relative;
         }
         .shopify-pricing-support-line::before{
         content:'';
         width:110px;
         height:5px;
         background:#f58220;
         position:absolute;
         top:-10px;
         left:35px;
         border-radius:50px;
         }
         .shopify-pricing-support-card{
         background:#f5eee8;
         border-top:1px solid #efc7a7;
         border-right:1px solid #efc7a7;
         border-bottom:1px solid #efc7a7;
         border-left:2px solid #ff6700;
         border-radius:22px;
         border-top-left-radius:0;
         border-bottom-left-radius:0;
         padding:40px 28px;
         height:100%;
         transition:0.3s ease;
         }
         .shopify-pricing-support-card:hover{
         transform:translateY(-6px);
         }
         .shopify-pricing-support-card h3{
         font-size:30px;
         font-weight:800;
         color:#2f2d36;
         margin-bottom:25px;
         }
         .shopify-pricing-support-card p {
         font-size: 18px;
         color: #000;
         margin-bottom: 10px;
         }
         .shopify-pricing-support-card ul{
         padding-left:22px;
         margin-bottom:18px;
         }
         .shopify-pricing-support-card ul li{
         font-size:18px;
         color:#000;
         }
         .shopify-pricing-support-card a{
         color:#2f2d36;
         font-weight:600;
         text-decoration:underline;
         }
         @media(max-width:991px){
         .shopify-pricing-support-title{
         font-size:46px;
         }
         .shopify-pricing-support-card h3{
         font-size:26px;
         }
         .shopify-pricing-support-card p,
         .shopify-pricing-support-card ul li{
         font-size:18px;
         }
         }
         @media(max-width:767px){
         .shopify-pricing-support-title{
         font-size:34px;
         }
         .shopify-pricing-support-card{
         padding:30px 22px;
         }
         .shopify-pricing-support-card h3{
         font-size:24px;
         }
         .shopify-pricing-support-card p,
         .shopify-pricing-support-card ul li{
         font-size:16px;
         }
         .shopify-pricing-support-line{
         width:120px;
         }
         }
         /*.real-results-title{
         font-size:58px;
         font-weight:800;
         color:#2f2d36;
         line-height:1.15;
         margin-bottom:15px;
         }*/
         .real-results-line{
         width:170px;
         height:5px;
         background:#f58220;
         border-radius:50px;
         position:relative;
         margin-bottom:35px;
         }
         .real-results-line::before{
         content:'';
         width:110px;
         height:5px;
         background:#f58220;
         position:absolute;
         top:-10px;
         left:25px;
         border-radius:50px;
         }
         .real-results-text{
         font-size:24px;
         line-height:1.7;
         color:#333;
         max-width:430px;
         margin-bottom:35px;
         font-weight:500;
         }
         .real-results-btn{
         display:inline-flex;
         align-items:center;
         gap:14px;
         background:#ff6700;
         color:#fff;
         text-decoration:none;
         padding:14px 26px;
         border-radius:50px;
         font-size:22px;
         font-weight:700;
         transition:0.3s;
         }
         .real-results-btn:hover{
         background:#df6d0e;
         color:#fff;
         }
         .btn-icon{
         width:34px;
         height:34px;
         background:#fff;
         color:#ff6700;
         border-radius:50%;
         display:flex;
         align-items:center;
         justify-content:center;
         font-size:18px;
         font-weight:700;
         }
         .real-results-card{
         border:1px solid #efc7c7;
         background:#fff;
         transition:0.3s ease;
         }
         .real-results-card:hover{
         transform:translateY(-5px);
         }
         .real-results-image img{
         width:100%;
         height:300px;
         object-fit:cover;
         display:block;
         }
         .real-results-card-content{
         padding:22px;
         }
         .real-results-card-content h3{
         font-size:28px;
         line-height:1.4;
         color:#2f2d36;
         font-weight:800;
         margin-bottom:28px;
         }
         .real-results-footer{
         display:flex;
         align-items:center;
         justify-content:space-between;
         }
         .real-results-footer a{
         font-size:15px;
         color:#999;
         text-decoration:none;
         position:relative;
         padding-right:100px;
         }
         .real-results-footer a::after{
         content:'';
         position:absolute;
         top:50%;
         transform:translateY(-50%);
         right:0;
         width:85px;
         height:1px;
         background:#efc7c7;
         }
         .arrow-circle {
         width: 30px;
         height: 30px;
         border: 2px solid hsl(0.8deg 90.36% 83.73%);
         border-radius: 50%;
         display: flex;
         align-items: center;
         justify-content: center;
         color: hsl(0.8deg 90.36% 83.73%);
         font-size: 16px;
         font-weight: 700;
         }
         /* Responsive */
         @media(max-width:991px){
         .real-results-title{
         font-size:44px;
         }
         .real-results-text{
         font-size:20px;
         }
         .real-results-card-content h3{
         font-size:22px;
         }
         }
         @media(max-width:767px){
         .real-results-title{
         font-size:34px;
         }
         .real-results-text{
         font-size:17px;
         }
         .real-results-btn{
         font-size:18px;
         padding:12px 20px;
         }
         .real-results-card-content{
         padding:18px;
         }
         .real-results-card-content h3{
         font-size:20px;
         }
         .real-results-image img{
         height:240px;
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
            <a class="navbar-brand fw-bold" href="#"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/new-logo-1.webp"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainMenu">
               <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                  <?php
                  wp_nav_menu([
                     'theme_location' => 'menu-1',
                     'container'      => '',
                     'items_wrap'     => '%3$s',
                     'walker'         => new Bootstrap_Nav_Walker(),
                  ]);
                  ?>
                  <!--
                  <li class="nav-item">
                     <a class="nav-link" href="#">About Us</a>
                  </li>
                  
                  <li class="nav-item dropdown">
                     <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                     Design & Development
                     </a>
                     <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="https://websitepan1dev.wpenginepowered.com/website-design/">Website Design</a></li>
                        <li><a class="dropdown-item" href="#">UI/UX Design</a></li>
                        <li><a class="dropdown-item" href="https://websitepan1dev.wpenginepowered.com/wordpress-development-2/">WordPress Development</a></li>
                        <li><a class="dropdown-item" href="https://websitepan1dev.wpenginepowered.com/ecommerce-development/">Ecommerce Development</a></li>
                     </ul>
                  </li>
                  
                  <li class="nav-item dropdown">
                     <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                     Digital Marketing
                     </a>
                     <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">SEO Services</a></li>
                        <li><a class="dropdown-item" href="#">PPC Advertising</a></li>
                        <li><a class="dropdown-item" href="#">Social Media Marketing</a></li>
                        <li><a class="dropdown-item" href="#">Content Marketing</a></li>
                     </ul>
                  </li>
                  <li class="nav-item dropdown">
                     <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                     Analyze & Optimize
                     </a>
                     <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">SEO Services</a></li>
                        <li><a class="dropdown-item" href="#">PPC Advertising</a></li>
                        <li><a class="dropdown-item" href="#">Social Media Marketing</a></li>
                        <li><a class="dropdown-item" href="#">Content Marketing</a></li>
                     </ul>
                  </li>
                  <li class="nav-item dropdown">
                     <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                     Technologies
                     </a>
                     <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">SEO Services</a></li>
                        <li><a class="dropdown-item" href="https://websitepan1dev.wpenginepowered.com/ppc-advertising/">PPC Advertising</a></li>
                        <li><a class="dropdown-item" href="https://websitepan1dev.wpenginepowered.com/social-media-marketing-agency/">Social Media Marketing</a></li>
                        <li><a class="dropdown-item" href="#">Content Marketing</a></li>
                     </ul>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link" href="#">Contact</a>
                  </li>
                  -->
               </ul>
               <?php if($button = get_field('header_button','option')): ?>
                  <a href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>" class="btn btn-orange d-none d-lg-inline-block"><?php echo $button['title']; ?></a>
               <?php endif; ?>
            </div>
         </div>
      </nav>