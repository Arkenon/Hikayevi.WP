<?php
/*
Helper Name: Useful Functions
Author: Kadim Gültekin
Author URI: https://www.kadimgultekin.com
Description: Login and Registration Operations for Wordpress
Version: 1.0.3
*/

/*Edit Archive Title*/
function clean_archive_title(){
	if(is_post_type_archive()){
		return post_type_archive_title();
	} else {
		return get_the_archive_title();
	}

}

/*Get Axios Post Data*/
function get_axios_data() {
	$request_body = file_get_contents( 'php://input' );
	$data         = (object) json_decode( $request_body, true );

	return $data;
}

/*Get User IP*/
function get_client_ip() {
	$ipaddress = '';
	if (isset($_SERVER['HTTP_CLIENT_IP']))
		$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
	else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
		$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
	else if(isset($_SERVER['HTTP_X_FORWARDED']))
		$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
	else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
		$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
	else if(isset($_SERVER['HTTP_FORWARDED']))
		$ipaddress = $_SERVER['HTTP_FORWARDED'];
	else if(isset($_SERVER['REMOTE_ADDR']))
		$ipaddress = $_SERVER['REMOTE_ADDR'];
	else
		$ipaddress = 'UNKNOWN';
	return $ipaddress;
}

/*Filter String for $_POST $_GET and $_REQUEST*/
function filter_request_string( $str ) {
	return is_array( $str ) ? array_map( 'filter_request_string', $str ) : htmlspecialchars( trim( $str ) );
}

/*Secure $_POST*/
function post( $name ) {
	$_POST = array_map( 'filter_request_string', $_POST );
	if ( isset( $_POST[ $name ] ) ) {
		$http_post = $_POST[ $name ];
	}

	return $http_post;
}

/*Secure $_GET*/
function get( $name ) {
	$_GET = array_map( 'filter_request_string', $_GET );
	if ( isset( $_GET[ $name ] ) ) {
		$http_get = $_GET[ $name ];
	}

	return $http_get;
}

/*Secure $_REQUEST*/
function request( $name ) {
	$_REQUEST = array_map( 'filter_request_string', $_REQUEST );
	if ( isset( $_REQUEST[ $name ] ) ) {
		$http_request = $_REQUEST[ $name ];
	}

	return $http_request;
}

/*Beautify Array*/
function pre( $array ) {
	echo '<pre>';
	print_r( $array );
	echo '</pre>';
}

/*Logout If Getting 404 Error*/
function redirect_404() {
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	get_template_part( 404 );
	wp_logout();
	exit();
}

/*Custom Excerpt*/
function excerpt( $content, $limit = 50 ) {
	return wp_trim_words( $content, $limit );
}

/*Get Comments From comments.php*/
function get_comments_template() {
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
}


/*Mail Html Format*/
add_filter( 'wp_mail_content_type', 'wpse27856_set_content_type' );
function wpse27856_set_content_type() {
	return "text/html";
}

/*WP Multiple Attachment Upload*/
function wp_multiple_handle_upload( $file_name, $i ) {
	if ( ! function_exists( 'wp_handle_upload' ) ) {
		require_once( ABSPATH . 'wp-admin/includes/file.php' );
	}
	$file             = array(
		'name'     => $_FILES[ $file_name ]['name'][ $i ],
		'type'     => $_FILES[ $file_name ]['type'][ $i ],
		'tmp_name' => $_FILES[ $file_name ]['tmp_name'][ $i ],
		'error'    => $_FILES[ $file_name ]['error'][ $i ],
		'size'     => $_FILES[ $file_name ]['size'][ $i ]
	);
	$upload_overrides = array( 'test_form' => false );
	$upload           = wp_handle_upload( $file, $upload_overrides );
	$filename         = $upload['file'];
	$filetype         = wp_check_filetype( basename( $filename ), null );
	$wp_upload_dir    = wp_upload_dir();
	$attachment       = array(
		'guid'           => $wp_upload_dir['url'] . '/' . basename( $filename ),
		'post_mime_type' => $filetype['type'],
		'post_title'     => preg_replace( '/\.[^.]+$/', '', basename( $filename ) ),
		'post_content'   => '',
		'post_status'    => 'inherit'
	);
	$attach_id        = wp_insert_attachment( $attachment, $filename );

	return $attach_id;
}


/*WP Single Attachment Upload*/
function wp_single_handle_upload( $file_name ) {
	if ( ! function_exists( 'wp_handle_upload' ) ) {
		require_once( ABSPATH . 'wp-admin/includes/file.php' );
	}
	$uploadedfile     = $_FILES[ $file_name ];
	$upload_overrides = array(
		'test_form' => false
	);
	$movefile         = wp_handle_upload( $uploadedfile, $upload_overrides );
	$filename         = $movefile['file'];
	$filetype         = wp_check_filetype( basename( $filename ), null );
	$wp_upload_dir    = wp_upload_dir();
	$attachment       = array(
		'guid'           => $wp_upload_dir['url'] . '/' . basename( $filename ),
		'post_mime_type' => $filetype['type'],
		'post_title'     => preg_replace( '/\.[^.]+$/', '', basename( $filename ) ),
		'post_content'   => '',
		'post_status'    => 'inherit'
	);
	$attach_id        = wp_insert_attachment( $attachment, $filename );

	return $attach_id;
}

/*Returns menu items as an array*/
function wp_get_menu_array($current_menu) {

	$menu_array = wp_get_nav_menu_items($current_menu);

	$menu = array();

	function populate_children($menu_array, $menu_item)
	{
		$children = array();
		if (!empty($menu_array)){
			foreach ($menu_array as $k=>$m) {
				if ($m->menu_item_parent == $menu_item->ID) {
					$children[$m->ID] = array();
					$children[$m->ID]['ID'] = $m->ID;
					$children[$m->ID]['title'] = $m->title;
					$children[$m->ID]['url'] = $m->url;
					unset($menu_array[$k]);
					$children[$m->ID]['children'] = populate_children($menu_array, $m);
				}
			}
		};
		return $children;
	}

	foreach ($menu_array as $m) {
		if (empty($m->menu_item_parent)) {
			$menu[$m->ID] = array();
			$menu[$m->ID]['ID'] = $m->ID;
			$menu[$m->ID]['title'] = $m->title;
			$menu[$m->ID]['url'] = $m->url;
			$menu[$m->ID]['children'] = populate_children($menu_array, $m);
		}
	}

	return $menu;

}

/*Replace Tr Characters to English*/
function replace_tr_to_eng($string)
{
	$find = array('ç', 'Ç', 'ğ', 'Ğ', 'ı', 'İ', 'ö', 'Ö', 'ş', 'Ş', 'ü', 'Ü');
	$change = array('c', 'C', 'g', 'G', 'i', 'I', 'o', 'O', 's', 'S', 'u', 'U');
	$result = str_replace($find, $change, $string);
	return $result;
}

/*Html Redirect*/
function html_redirect($duration, $url)
{
	echo '<meta http-equiv="refresh" content="' . $duration . ';URL=' . $url . '">';
}