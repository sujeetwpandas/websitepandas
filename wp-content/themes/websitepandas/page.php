<?php get_header();

   ?>


	<?php
	// Start the loop.
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/content', 'flexible' );
		// Include the page content template.

		if(get_the_content()){
			echo '<div class="container">';
				the_content();
			echo '</div>';
		}
		
	} ?>
		
	

<?php get_footer(); ?>