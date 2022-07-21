<?php
function ns_get( $url ) {
	$response     = wp_remote_get( $url );
	$responseBody = wp_remote_retrieve_body( $response );
	$result       = json_decode( $responseBody );

	return $result;
}

function ns_get_categories( $number ) {
	$categories = get_categories( array(
		'hide_empty' => true,
		'number'     => $number,
		'orderby'    => 'count',
		'order'      => 'DESC'
	) );

	return $categories;
}

function ns_list_categories() {
	$categories = ns_get_categories( 10 );
	foreach ( $categories as $category ) {
		$category_link = sprintf(
			'<a class="p-2 link-secondary" href="%1$s" alt="%2$s">%3$s</a>',
			esc_url( get_category_link( $category->term_id ) ),
			esc_attr( sprintf( __( '%s kategorisindeki içeriklere göz at', 'nesoyledi' ), $category->name ) ),
			esc_html( $category->name )
		);

		echo $category_link;
	}
}

function get_discourses_by_cat_id( int $cat_id, int $per_page, $excerpt = false,$title_class='card-title-small' ) {
	$data = ns_get( API_URL . 'discourses?categories=' . $cat_id . '&per_page=' . $per_page );
	?>
    <div class="widget-title col-12"><?php echo $data[0]->meta_data->term_meta->name ?><?php echo is_archive() ? ' Söylemleri' : ''; ?></div>
	<?php foreach ( $data as $item ) { ?>
        <div class="px-3 m-0">
            <div class="card mb-3 border-0">
                <div class="row no-gutters">
                    <div class="col-2 p-0">
                        <a href="<?php echo get_permalink( $item->id ) ?>">
                            <img src="<?php echo $item->meta_data->discourse_meta->image_url ?>"
                                 class="card-img" alt="<?php echo $item->title->rendered ?>">
                        </a>
                    </div>
                    <div class="col-10 p-0">
                        <div class="card-body py-0">
                            <a href="<?php echo get_permalink( $item->id ) ?>"
                               class="<?php echo $title_class; ?> text-dark">
								<?php echo $item->title->rendered ?>
                            </a>
                            <p class="card-text-small">
                                <small class="text-muted">
                                    <a class="me-2"
                                       href="<?php echo get_permalink( $item->meta_data->person_meta->post_id ) ?>">
										<?php echo $item->meta_data->person_meta->title ?>
                                    </a>
									<?php echo date( "d.m.Y", strtotime( $item->meta_data->discourse_meta->date ) ) ?>
                                </small>
                            </p>
							<?php echo $excerpt ? excerpt( $item->content->rendered, 25 ) : ""; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
	<?php }
}

/*Lists discourses by random category ids*/
function list_home_discourses_by_random_cats() {
	$categories = ns_get_categories( 0 );
	foreach ( $categories as $category ) {
		$cat_ids[] = $category->term_id;
	}
	shuffle( $cat_ids );
	for ( $i = 0; $i <= 2; $i ++ ) {
		echo '<div class="col-md-4 px-2 m-0">';
		get_discourses_by_cat_id( $cat_ids[ $i ], 5 );
		echo '</div>';
	}

}

/*Remove Admin Bar*/
add_action( 'after_setup_theme', 'remove_admin_bar' );
function remove_admin_bar() {
	show_admin_bar( false );
}

/*Block wp admin for users*/
function block_wp_admin() {
	if ( ! current_user_can( 'administrator' ) ) {
		wp_safe_redirect( home_url() );
		exit;
	}
}

/**
 * Disable the emoji's
 */
function disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

	// Remove from TinyMCE
	add_filter( 'tiny_mce_plugins', 'disable_emojis_tinymce' );
}

add_action( 'init', 'disable_emojis' );
/**
 * Filter out the tinymce emoji plugin.
 */
function disable_emojis_tinymce( $plugins ) {
	if ( is_array( $plugins ) ) {
		return array_diff( $plugins, array( 'wpemoji' ) );
	} else {
		return array();
	}
}

/*
*Count Reads for All Post Types
*/
function update_post_reads_and_shares( string $type, string $table, int $post_id ) {
	$meta    = new Meta_Query();
	$get     = $meta->get( $table, "post_id={$post_id}" );
	$current = $get->$type;
	$meta->update(
		$table,
		[ $type => $current + 1 ],
		[ 'post_id' => $post_id ],
		[ "%d" ],
		[ "%d" ]
	);
}