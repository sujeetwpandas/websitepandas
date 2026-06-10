<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Bogarden
 */

get_header();
?>
<section class="case-study-banner">
   <div class="container">
      <div class="banner-section">
         <h1 class="ppc-hero-title"><span class="gradient-text">404</span></h1>
         <span class="breadcrumb-text">
            Home > 404
         </span>
      </div>
   </div>
</section>
	<main id="primary" class="site-main">
		<section class="container mt-10 error-404 not-found text-center">
			<header class="page-header"><br><br>
				<h1 class="page-title"><?php esc_html_e( 'Oops! That page cannot be found.' ); ?></h1>
			</header><!-- .page-header -->
			<div class="page-content">
				<p><?php esc_html_e( "The page you're looking for may have been moved, deleted, or the URL may be incorrect." ); ?></p>
			</div><!-- .page-content --><br><br>
		</section><!-- .error-404 -->
	</main><!-- #main -->

<?php
get_footer();
