<?php
/*NeSoyledi Enqueue Scripts*/

/*Enqueue styles and scripts*/
if ( ! function_exists( 'storysel_register_styles_and_scripts' ) ) :

	/**
	 * Enqueue styles.
	 *
	 * @return void
	 * @since Storysel 1.0
	 *
	 */
	function storysel_register_styles_and_scripts() {
		// Register theme stylesheet.
		$theme_version = wp_get_theme()->get( 'Version' );

		$version_string = is_string( $theme_version ) ? $theme_version : false;

		wp_register_style(
			'storysel-style',
			get_template_directory_uri() . '/style.css',
			array(),
			$version_string
		);

		wp_register_style(
			'bootstrap',
			get_template_directory_uri() . '/assets/css/bootstrap.min.css',
			array(),
			$version_string
		);

		wp_register_script(
			'bootstra-bundle',
			get_template_directory_uri() . '/assets/js/bootstrap.bundle.js',
			array( 'jquery' ),
			$version_string,
			true
		);
	}

endif;

add_action( 'wp_enqueue_scripts', 'storysel_enqueue_public_styles_and_scripts' );

if ( ! function_exists( 'storysel_enqueue_public_styles_and_scripts' ) ) :

	/**
	 * Enqueue styles.
	 *
	 * @return void
	 * @since Storysel 1.0
	 *
	 */
	function storysel_enqueue_public_styles_and_scripts() {

		// Add styles inline.
		wp_add_inline_style( 'storysel-style', storysel_get_font_face_styles() );

		// Enqueue theme styles and scripts.
		wp_enqueue_style( 'storysel-style' );
		wp_enqueue_style( 'bootstrap' );
		wp_enqueue_script( 'bootstrap-bundle' );
	}

endif;

add_action( 'wp_enqueue_scripts', 'storysel_enqueue_public_styles_and_scripts' );

if ( ! function_exists( 'storysel_enqueue_admin_styles_and_scripts' ) ) :

	/**
	 * Enqueue styles.
	 *
	 * @return void
	 * @since Storysel 1.0
	 *
	 */
	function storysel_enqueue_admin_styles_and_scripts() {
		// Enqueue admin styles and scripts.
		wp_enqueue_script( 'bootstrap-bundle' );
		wp_enqueue_script( 'select2', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js', array( 'jquery' ), false, true );
		wp_enqueue_style( 'select2', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css' );

	}

endif;

add_action( 'admin_enqueue_scripts', 'storysel_enqueue_admin_styles_and_scripts' );

if ( ! function_exists( 'storysel_editor_styles' ) ) :

	/**
	 * Enqueue editor styles.
	 *
	 * @return void
	 * @since Storysel 1.0
	 *
	 */
	function storysel_editor_styles() {

		// Add styles inline.
		wp_add_inline_style( 'wp-block-library', storysel_get_font_face_styles() );

	}

endif;

add_action( 'admin_init', 'storysel_editor_styles' );


if ( ! function_exists( 'storysel_get_font_face_styles' ) ) :

	/**
	 * Get font face styles.
	 * Called by functions storysel_styles() and storysel_editor_styles() above.
	 *
	 * @return string
	 * @since Storysel 1.0
	 *
	 */
	function storysel_get_font_face_styles() {

		return "
		@font-face{
			font-family: 'Source Serif Pro';
			font-weight: 200 900;
			font-style: normal;
			font-stretch: normal;
			font-display: swap;
			src: url('" . get_theme_file_uri( 'assets/fonts/SourceSerif4Variable-Roman.ttf.woff2' ) . "') format('woff2');
		}

		@font-face{
			font-family: 'Source Serif Pro';
			font-weight: 200 900;
			font-style: italic;
			font-stretch: normal;
			font-display: swap;
			src: url('" . get_theme_file_uri( 'assets/fonts/SourceSerif4Variable-Italic.ttf.woff2' ) . "') format('woff2');
		}
		";

	}

endif;

if ( ! function_exists( 'storysel_preload_webfonts' ) ) :

	/**
	 * Preloads the main web font to improve performance.
	 *
	 * Only the main web font (font-style: normal) is preloaded here since that font is always relevant (it is used
	 * on every heading, for example). The other font is only needed if there is any applicable content in italic style,
	 * and therefore preloading it would in most cases regress performance when that font would otherwise not be loaded
	 * at all.
	 *
	 * @return void
	 * @since Storysel 1.0
	 *
	 */
	function storysel_preload_webfonts() {
		?>
		<link rel="preload"
		      href="<?php echo esc_url( get_theme_file_uri( 'assets/fonts/SourceSerif4Variable-Roman.ttf.woff2' ) ); ?>"
		      as="font" type="font/woff2" crossorigin>
		<?php
	}

endif;

add_action( 'wp_head', 'storysel_preload_webfonts' );

// Add block patterns
//require get_template_directory() . '/inc/block-patterns.php';
