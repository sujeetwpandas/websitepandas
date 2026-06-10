<?php
function websitepandas_setup() {
	

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'websitepandas' ),
			'menu-service' => esc_html__( 'Footer Menu 1', 'websitepandas' ),
			'menu-2' => esc_html__( 'Footer Menu 2', 'websitepandas' ),
			'menu-3' => esc_html__( 'Footer Menu 3', 'websitepandas' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	


	
	
	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'websitepandas_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'websitepandas_setup' );

/**
 * Enqueue scripts and styles.
 */
function websitepandas_scripts() {
	wp_enqueue_style( 'websitepandas-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'websitepandas-style', 'rtl', 'replace' );

	wp_enqueue_script( 'websitepandas-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
//add_action( 'wp_enqueue_scripts', 'websitepandas_scripts' );


//Custom Post


function register_custom_post_types() {

		register_post_type( 'case_studies',
		[
			'labels'             => [
				'name'          => 'Case Studies',
				'singular_name' => 'Case study',
				'menu_name'     => 'Case Studies',
			],
			'public'             => true,
			'publicly_queryable' => true,
			'menu_icon'          => 'dashicons-clipboard',
			'has_archive'        => true,
			'rewrite'            => [ 'slug' => 'case-studies' ],
			'supports'           => [
				'title',
				'excerpt',
				'editor',
				'thumbnail',
			],
		]
	);

}

add_action( 'init', 'register_custom_post_types' );


//add_action( 'init', 'register_taxonomies' );

//register taxonomy
function register_taxonomies() {

	register_taxonomy( 'product_cat', [ 'product' ],
		[
			'hierarchical'      => true,
			'labels'            => [
				'name'          => __( 'Categories' ),
				'singular_name' => __( 'Category' ),
				'menu_name'     => __( 'Categories' ),
			],
			'show_ui'           => true,
			'show_admin_column' => true,
			'rewrite'           => [ 'slug' => __( 'cat' ) ],
		]
	);

}


// Define additional option pages
if ( function_exists( 'acf_add_options_page' ) ) {

	$options = acf_add_options_page( [
		'page_title' => 'Theme options',
		'menu_title' => 'Theme options',
		'menu_slug'  => 'options-theme',
		'capability' => 'edit_posts',
		'redirect'   => false
	] );
}
add_filter('site_transient_update_plugins', 'my_remove_update_nag');
function my_remove_update_nag($value) {
 unset($value->response[ 'advanced-custom-fields-pro/acf.php' ]);
 return $value;
}

add_filter('wpcf7_autop_or_not', '__return_false');



// Save ACF JSON to custom folder
add_filter('acf/settings/save_json', function () {
    return get_stylesheet_directory() . '/acf-json';
});

// Load ACF JSON from custom folder
add_filter('acf/settings/load_json', function ($paths) {
    // Clear the default path
    $paths = [];
    // Append custom path
    $paths[] = get_stylesheet_directory() . '/acf-json';
    return $paths;
});



function custom_submenu_class($classes, $args, $depth) {
    foreach ($classes as $key => $class) {
        if ($class === 'sub-menu') {
            $classes[$key] = 'dropdown-menu'; // Change this to your desired class
        }
    }
    return $classes;
}
add_filter('nav_menu_submenu_css_class', 'custom_submenu_class', 10, 3);



add_action( 'wp_footer', 'prevent_cf7_multiple_emails' );

function prevent_cf7_multiple_emails() {
?>
<script>
var disableSubmit = false;
jQuery('input.wpcf7-submit[type="submit"]').click(function() {
jQuery(':input[type="submit"]').attr('value',"Sending…");
if (disableSubmit == true) {
return false;
}
disableSubmit = true;
return true;
})

jQuery('button.wpcf7-submit').click(function() {
//jQuery('button.wpcf7-submit').innerHTML("");
if (disableSubmit == true) {
return false;
}
disableSubmit = true;
return true;
})

var wpcf7Elm = document.querySelector( '.wpcf7' );
wpcf7Elm.addEventListener( 'wpcf7_before_send_mail', function( event ) {
jQuery('button.wpcf7-submit').innerHTML("Sent");
disableSubmit = false;
}, false );

wpcf7Elm.addEventListener( 'wpcf7_before_send_mail', function( event ) {
jQuery('.wpcf7 :input[type="submit"]').attr('value',"Sent");
disableSubmit = false;
}, false );

wpcf7Elm.addEventListener( 'wpcf7invalid', function( event ) {
jQuery('button.wpcf7-submit').innerHTML("Submit");
disableSubmit = false;
}, false );

wpcf7Elm.addEventListener( 'wpcf7invalid', function( event ) {
jQuery('.wpcf7 :input[type="submit"]').attr('value',"Submit");
disableSubmit = false;
}, false );
		
		</script>
<?php	
}

class Bootstrap_Nav_Walker extends Walker_Nav_Menu {

    // Opening tag of each menu item <li>
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $has_children = in_array( 'menu-item-has-children', $item->classes );

        // <li> classes
        $li_classes = 'nav-item';
        if ( $has_children ) {
            $li_classes .= ' dropdown';
        }

        $output .= '<li class="' . $li_classes . '">';

        // <a> classes
        $a_classes = 'nav-link';
        if ( $has_children ) {
            $a_classes .= ' dropdown-toggle';
        }

        // Dropdown items (depth > 0)
        if ( $depth > 0 ) {
            $a_classes = 'dropdown-item';
        }

        $atts = [];
        $atts['href']  = ! empty( $item->url ) ? $item->url : '#';
        $atts['class'] = $a_classes;

        // Bootstrap dropdown trigger
        if ( $has_children && $depth === 0 ) {
            $atts['data-bs-toggle'] = 'dropdown';
            $atts['role']           = 'button';
        }

        // Active class
        if ( in_array( 'current-menu-item', $item->classes ) ) {
            $atts['class'] .= ' active';
            $atts['aria-current'] = 'page';
        }

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            $attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
        }

        $title   = apply_filters( 'the_title', $item->title, $item->ID );
        $output .= '<a' . $attributes . '>' . $title;

        // Dropdown caret (optional)
        if ( $has_children && $depth === 0 ) {
            $output .= ' <span class="caret"></span>';
        }

        $output .= '</a>';
    }

    // Closing </li>
    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= '</li>';
    }

    // Opening <ul> for submenu
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<ul class="dropdown-menu">';
    }

    // Closing </ul> for submenu
    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</ul>';
    }
}