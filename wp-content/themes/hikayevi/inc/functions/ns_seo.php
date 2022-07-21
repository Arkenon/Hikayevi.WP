<?php
function seo_image( $image ) {
	$substr = substr( $image, - 5 );
	if ( $substr == '.webp' ) {
		$seo_image = substr( $image, 0, - 5 );
	} else {
		$seo_image = $image;
	}

	return $seo_image;
}

function homepage_seo_tags() {
	if ( is_home() || is_front_page() ) {
		$summary     = 'summary';
		$site_name   = get_bloginfo( 'name' );
		$url         = site_url();
		$title       = $site_name;
		$description = get_bloginfo( 'description' );
		$image       = LOGO_URL;
		$locale      = get_locale();
		print_seo_tags( $url, $title, $description, $locale, $site_name, $image, $summary );
	}
}

function discourse_seo_tags() {
	if ( is_singular( 'soylem' ) ) {
		$ns_rest         = new Rest_Fields();
		$meta_table_name = 'discoursemeta';
		$summary         = 'summary ';
		$post_id         = get_queried_object_id();
		$site_name       = get_bloginfo( 'name' );
		$url             = get_permalink( $post_id );
		$title           = get_the_title( $post_id ) . ' | söylem | ne söyledi?';
		$get_meta_data   = $ns_rest->get_meta_data( $post_id, $meta_table_name );
		$description     = wp_trim_words( $get_meta_data->description, 25 );
		$image           = seo_image($get_meta_data->image_url);
		$locale          = get_locale();
		print_seo_tags( $url, $title, $description, $locale, $site_name, $image, $summary );
	}
}

function person_seo_tags() {
	if ( is_singular( 'kisi' ) ) {
		$ns_rest         = new Rest_Fields();
		$meta_table_name = 'personmeta';
		$summary         = 'summary';
		$post_id         = get_queried_object_id();
		$site_name       = get_bloginfo( 'name' );
		$url             = get_permalink( $post_id );
		$get_title       = get_the_title( $post_id );
		$title           = $get_title . ' | ' . $get_title . ' ne söyledi? ' . $get_title . ' kimdir? ' . $get_title . ' nereli? ' . $get_title . ' kaç yaşında? ' . $get_title . ' söylemleri...';
		$description     = wp_trim_words( get_post_field( 'post_content', $post_id ), 25 );
		$get_meta_data   = $ns_rest->get_meta_data( $post_id, $meta_table_name );
		$image           = seo_image($get_meta_data->image_url);
		$locale          = get_locale();
		print_seo_tags( $url, $title, $description, $locale, $site_name, $image, $summary );
	}
}

function versus_seo_tags() {
	if ( is_singular( 'versus' ) ) {
		$ns_rest         = new Rest_Fields();
		$meta_table_name = 'versusmeta';
		$summary         = 'summary_large_image';
		$post_id         = get_queried_object_id();
		$site_name       = get_bloginfo( 'name' );
		$url             = get_permalink( $post_id );
		$title           = get_the_title( $post_id ) . ' | versus | ne söyledi?';
		$description     = wp_trim_words( get_post_field( 'post_content', $post_id ), 25 );
		$get_meta_data   = $ns_rest->get_meta_data( $post_id, $meta_table_name );
		$image           = seo_image($get_meta_data->image_url);
		$locale          = get_locale();
		print_seo_tags( $url, $title, $description, $locale, $site_name, $image, $summary );
	}
}

function post_seo_tags() {
	if ( is_singular( 'post' ) ) {
		$ns_rest         = new Rest_Fields();
		$meta_table_name = 'post_custommeta';
		$summary         = 'summary_large_image';
		$post_id         = get_queried_object_id();
		$site_name       = get_bloginfo( 'name' );
		$url             = get_permalink( $post_id );
		$title           = get_the_title( $post_id ) . ' | haber | ne söyledi?';
		$description     = wp_trim_words( get_post_field( 'post_content', $post_id ), 25 );
		$get_meta_data   = $ns_rest->get_meta_data( $post_id, $meta_table_name );
		$image           = seo_image($get_meta_data->image_url);
		$locale          = get_locale();
		print_seo_tags( $url, $title, $description, $locale, $site_name, $image, $summary );
	}
}

function page_seo_tags() {
	if ( is_singular( 'page' ) ) {
		$summary     = 'summary';
		$post_id     = get_queried_object_id();
		$site_name   = get_bloginfo( 'name' );
		$url         = get_permalink( $post_id );
		$title       = get_the_title( $post_id ) . ' | ne söyledi?';
		$description = wp_trim_words( get_post_field( 'post_content', $post_id ), 25 );
		$image       = LOGO_URL;
		$locale      = get_locale();
		if ( is_page( 'hesap-ayarlari' ) || is_page( 'aktivasyon' ) || is_page( 'cikis-yap' ) ) {
			$nofollow = true;
		} else {
			$nofollow = false;
		}
		print_seo_tags( $url, $title, $description, $locale, $site_name, $image, $summary, $nofollow );
	}
}

function archive_seo_tags() {
	if ( is_archive() ) {
		$summary     = 'summary';
		$post_id     = get_queried_object()->term_id;
		$get_title   = get_the_category_by_ID( $post_id );
		$site_name   = get_bloginfo( 'name' );
		$url         = site_url( 'kategori/' . $get_title . '/' );
		$title       = $get_title . ' kategorisine ilişkin içerikler | ne söyledi?';
		$description = wp_trim_words( $get_title . " kategorisindeki tüm söylemler, önemli açıklamalar, haberler...", 25 );
		$image       = LOGO_URL;
		$locale      = get_locale();
		print_seo_tags( $url, $title, $description, $locale, $site_name, $image, $summary );
	}
}

function print_seo_tags( $url, $title, $description, $locale, $site_name, $image, $summary, $nofollow = false ) {
	//Standart
	echo '<link rel="canonical" href="' . $url . '">';
	echo '<meta name="author" content="NeSoyledi.com">';
	echo $nofollow ? '<meta name="robots" content="noindex, nofollow">' : '<meta name="robots" content="index, follow, max-image-preview:large">';
	echo '<title>' . strtolower( $title ) . '</title>';
	echo '<meta name="description" content="' . strtolower( $description ) . '">';
	// Facebook OG
	echo '<meta property="og:locale" content="' . esc_attr( $locale ) . '" />';
	echo '<meta property="og:type" content="article" />';
	echo '<meta property="og:title" content="' . esc_attr( strtolower( $title ) ) . '" />';
	echo '<meta property="og:description" content="' . esc_attr( strtolower( $description ) ) . '" />';
	echo '<meta property="og:url" content="' . esc_url( $url ) . '" />';
	echo '<meta property="og:site_name" content="' . esc_attr( strtolower( $site_name ) ) . '" />';
	echo '<meta property="og:image" content="' . esc_url( $image ) . '" />';
	// Twitter Card
	echo '<meta name="twitter:card" content="' . $summary . '" />';
	echo '<meta name="twitter:site" content="@nesoyledicom" />';
	echo '<meta name="twitter:creator" content="@nesoyledicom" />';
	echo '<meta name="twitter:title" content="' . esc_attr( strtolower( $title ) ) . '" />';
	echo '<meta name="twitter:description" content="' . esc_attr( strtolower( $description ) ) . '" />';
	echo '<meta name="twitter:url" content="' . esc_url( $url ) . '" />';
	echo '<meta name="twitter:image" content="' . esc_url( $image ) . '" />';
}

function nyl_content_image_rss ( ) {
	global $post;
	$meta = new Meta_Query();
	$id = $post->ID;
	$get_metadata = $meta->get( 'discoursemeta', "post_id = {$id}" );
	if ( 'soylem' === get_post_type() )
		$image = '<a href="'.get_permalink().'"><img alt="'.get_the_title().'" src="'.$get_metadata->image_url.'" /></a>';

	return $image;
}

remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'index_rel_link' );
remove_action( 'wp_head', 'parent_post_rel_link', 10, 0 );
remove_action( 'wp_head', 'start_post_rel_link', 10, 0 );
remove_action( 'wp_head', 'adjacent_posts_rel_link', 10, 0 );
remove_action( 'wp_head', 'noindex' );
remove_action( 'wp_head', 'robots' );
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_content_feed', 'nyl_content_image_rss' );
add_action( 'wp_head', 'homepage_seo_tags' );
add_action( 'wp_head', 'post_seo_tags' );
add_action( 'wp_head', 'discourse_seo_tags' );
add_action( 'wp_head', 'person_seo_tags' );
add_action( 'wp_head', 'versus_seo_tags' );
add_action( 'wp_head', 'page_seo_tags' );
add_action( 'wp_head', 'archive_seo_tags' );