<?php
/**
 * Storysel functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Two
 * @since Storysel 1.0
 */

/*Include Classes and Functions*/
require "inc/classes/Meta_Query.php";
//require "inc/classes/Rest_Fields.php";
require "inc/classes/Custom_Fields.php";
require "inc/classes/Custom_Post_Types.php";
require "inc/classes/Db_Delta.php";
//require "inc/classes/Rest_Routes.php";
require "inc/classes/Jwt_Auth.php";
require "inc/functions/helpers.php";
require "inc/functions/definitions.php";
require "inc/functions/enqueue.php";
require "inc/functions/admin.php";
//require "inc/functions/public.php";
require "inc/functions/simple_login.php";
//require "inc/functions/ns_seo.php";

/*Theme setup*/
if ( ! function_exists( 'storysel_support' ) ) :

	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * @return void
	 * @since Storysel 1.0
	 *
	 */
	function storysel_support() {

		// Add support for block styles.
		add_theme_support( 'wp-block-styles' );

		// Enqueue editor styles.
		add_editor_style( 'style.css' );
		add_editor_style( get_template_directory_uri() . '/assets/css/bootstrap.min.css' );

		/*Translations*/
		load_theme_textdomain( 'storysel', get_template_directory() . '/inc/languages' );
	}

endif;

add_action( 'after_setup_theme', 'storysel_support' );
