<?php

abstract class Custom_Post_Types {

	/*STORIES*/
	public function stories() {
		$labels = array(
			"name"               => __( 'Story', 'storysel' ),
			"singular_name"      => __( 'story', 'storysel' ),
			"menu_name"          => __( 'Stories', 'storysel' ),
			"all_items"          => __( 'All Stories', 'storysel' ),
			"add_new"            => __( 'Add New', 'storysel' ),
			"add_new_item"       => __( 'Add New Story', 'storysel' ),
			"edit_item"          => __( 'Edit', 'storysel' ),
			"new_item"           => __( 'Add New Story', 'storysel' ),
			"view_item"          => __( 'View Story', 'storysel' ),
			"search_items"       => __( 'Search in stories', 'storysel' ),
			"not_found"          => __( 'Not found', 'storysel' ),
			"not_found_in_trash" => __( 'Not found on trash', 'storysel' ),
		);

		$args = array(
			"label"               => __( 'Stories', 'storysel' ),
			"labels"              => $labels,
			"description"         => "",
			"public"              => true,
			"show_ui"             => true,
			"show_in_rest"        => true,
			"rest_base"           => "stories",
			"has_archive"         => 'stories',
			"show_in_menu"        => true,
			"exclude_from_search" => false,
			"capability_type"     => "post",
			"map_meta_cap"        => true,
			"hierarchical"        => true,
			"query_var"           => true,
			"menu_position"       => 6,
			"rewrite"             => array( "slug" => "story", "with_front" => true ),
			"menu_icon"           => "dashicons-welcome-write-blog",
			"supports"            => array( "title", "editor", "author", "comments" ),
			'taxonomies'          => array( 'category', 'post_tag' ),
		);
		register_post_type( "story", $args );
	}

	public function story_post_type_link( $link, $post = 0 ) {
		if ( $post->post_type == 'story' ) {
			return home_url( 'story/' . $post->post_name . '/' . $post->ID );
		} else {
			return $link;
		}
	}

	public function story_change_rewrites_init() {
		add_rewrite_rule(
			'story/([^/]*)/([0-9]+)?$',
			'index.php?post_type=story&p=$matches[2]',
			'top' );
	}

	/*AUTHORS*/
	public function authors() {
		$labels = array(
			"name"               => __( 'Author', 'storysel' ),
			"singular_name"      => __( 'author', 'storysel' ),
			"menu_name"          => __( 'Authors', 'storysel' ),
			"all_items"          => __( 'All Authors', 'storysel' ),
			"add_new"            => __( 'Add New', 'storysel' ),
			"add_new_item"       => __( 'Add New Author', 'storysel' ),
			"edit_item"          => __( 'Edit', 'storysel' ),
			"new_item"           => __( 'Add New Author', 'storysel' ),
			"view_item"          => __( 'View Author', 'storysel' ),
			"search_items"       => __( 'Search in authors', 'storysel' ),
			"not_found"          => __( 'Not found', 'storysel' ),
			"not_found_in_trash" => __( 'Not found on trash', 'storysel' ),
		);

		$args = array(
			"label"               => __( 'Authors', 'storysel' ),
			"labels"              => $labels,
			"description"         => "",
			"public"              => true,
			"show_ui"             => true,
			"show_in_rest"        => true,
			"rest_base"           => "authors",
			"has_archive"         => 'authors',
			"show_in_menu"        => true,
			"exclude_from_search" => false,
			"capability_type"     => "post",
			"map_meta_cap"        => true,
			"hierarchical"        => true,
			"query_var"           => true,
			"menu_position"       => 6,
			"rewrite"             => array( "slug" => "author", "with_front" => true ),
			"menu_icon"           => "dashicons-businessman",
			"supports"            => array( "title", "editor", "author", "comments" ),
			'taxonomies'          => array( 'category', 'post_tag' ),
		);
		register_post_type( "author", $args );
	}

	public function author_post_type_link( $link, $post = 0 ) {
		if ( $post->post_type == 'author' ) {
			return home_url( 'author/' . $post->post_name . '/' . $post->ID );
		} else {
			return $link;
		}
	}

	public function author_change_rewrites_init() {
		add_rewrite_rule(
			'author/([a-z-]+)/([0-9]+)?$',
			'index.php?post_type=author&p=$matches[2]',
			'top' );
		add_rewrite_rule(
			'author/([a-z-]+)/([a-z-]+)/([0-9]+)?$',
			'index.php?post_type=author&p=$matches[3]&person_section=$matches[2]',
			'top' );
	}

	public function author_sections( $query_vars ) {
		$query_vars[] = 'author_section';

		return $query_vars;
	}

	public function author_template( $template ) {
		if ( get_query_var( 'author_section' ) == false || get_query_var( 'author_section' ) == '' ) {
			return $template;
		}
		/*if ( get_query_var( 'person_section' ) === 'soylemleri-yeni-eski' ) {
			return get_template_directory() . '/page_templates/person_discourses_desc.php';
		} else if ( get_query_var( 'person_section' ) === 'soylemleri-eski-yeni' ) {
			return get_template_directory() . '/page_templates/person_discourses_asc.php';
		} else if ( get_query_var( 'person_section' ) === 'soylemleri-filtrele' ) {
			return get_template_directory() . '/page_templates/person_discourses_filtered.php';
		}*/
	}

	/*NARRATORS*/
	public function narrators() {
		$labels = array(
			"name"               => __( 'Narrator', 'storysel' ),
			"singular_name"      => __( 'narrator', 'storysel' ),
			"menu_name"          => __( 'Narrators', 'storysel' ),
			"all_items"          => __( 'All Narrators', 'storysel' ),
			"add_new"            => __( 'Add New', 'storysel' ),
			"add_new_item"       => __( 'Add New Narrator', 'storysel' ),
			"edit_item"          => __( 'Edit', 'storysel' ),
			"new_item"           => __( 'Add New Narrator', 'storysel' ),
			"view_item"          => __( 'View Narrator', 'storysel' ),
			"search_items"       => __( 'Search in narrators', 'storysel' ),
			"not_found"          => __( 'Not found', 'storysel' ),
			"not_found_in_trash" => __( 'Not found on trash', 'storysel' ),
		);

		$args = array(
			"label"               => __( 'Narrators', 'storysel' ),
			"labels"              => $labels,
			"description"         => "",
			"public"              => true,
			"show_ui"             => true,
			"show_in_rest"        => true,
			"rest_base"           => "narrators",
			"has_archive"         => 'narrators',
			"show_in_menu"        => true,
			"exclude_from_search" => false,
			"capability_type"     => "post",
			"map_meta_cap"        => true,
			"hierarchical"        => true,
			"query_var"           => true,
			"menu_position"       => 6,
			"rewrite"             => array( "slug" => "narrator", "with_front" => true ),
			"menu_icon"           => "dashicons-media-audio",
			"supports"            => array( "title", "editor", "author", "comments" ),
			'taxonomies'          => array( 'category', 'post_tag' ),
		);
		register_post_type( "narrator", $args );
	}

	public function narrator_post_type_link( $link, $post = 0 ) {
		if ( $post->post_type == 'narrator' ) {
			return home_url( 'narrator/' . $post->post_name . '/' . $post->ID );
		} else {
			return $link;
		}
	}

	public function narrator_change_rewrites_init() {
		add_rewrite_rule(
			'narrator/([a-z-]+)/([0-9]+)?$',
			'index.php?post_type=narrator&p=$matches[2]',
			'top' );
		add_rewrite_rule(
			'narrator/([a-z-]+)/([a-z-]+)/([0-9]+)?$',
			'index.php?post_type=narrator&p=$matches[3]&narrator_section=$matches[2]',
			'top' );
	}

	public function narrator_sections( $query_vars ) {
		$query_vars[] = 'narrator_section';

		return $query_vars;
	}

	public function narrator_template( $template ) {
		if ( get_query_var( 'narrator_section' ) == false || get_query_var( 'narrator_section' ) == '' ) {
			return $template;
		}
		/*if ( get_query_var( 'person_section' ) === 'soylemleri-yeni-eski' ) {
			return get_template_directory() . '/page_templates/person_discourses_desc.php';
		} else if ( get_query_var( 'person_section' ) === 'soylemleri-eski-yeni' ) {
			return get_template_directory() . '/page_templates/person_discourses_asc.php';
		} else if ( get_query_var( 'person_section' ) === 'soylemleri-filtrele' ) {
			return get_template_directory() . '/page_templates/person_discourses_filtered.php';
		}*/
	}

	/*TRANSLATORS*/
	public function translators() {
		$labels = array(
			"name"               => __( 'Translator', 'storysel' ),
			"singular_name"      => __( 'translator', 'storysel' ),
			"menu_name"          => __( 'Translators', 'storysel' ),
			"all_items"          => __( 'All Translators', 'storysel' ),
			"add_new"            => __( 'Add New', 'storysel' ),
			"add_new_item"       => __( 'Add New Translator', 'storysel' ),
			"edit_item"          => __( 'Edit', 'storysel' ),
			"new_item"           => __( 'Add New Translator', 'storysel' ),
			"view_item"          => __( 'View Translator', 'storysel' ),
			"search_items"       => __( 'Search in translators', 'storysel' ),
			"not_found"          => __( 'Not found', 'storysel' ),
			"not_found_in_trash" => __( 'Not found on trash', 'storysel' ),
		);

		$args = array(
			"label"               => __( 'Narrators', 'storysel' ),
			"labels"              => $labels,
			"description"         => "",
			"public"              => true,
			"show_ui"             => true,
			"show_in_rest"        => true,
			"rest_base"           => "translators",
			"has_archive"         => 'translators',
			"show_in_menu"        => true,
			"exclude_from_search" => false,
			"capability_type"     => "post",
			"map_meta_cap"        => true,
			"hierarchical"        => true,
			"query_var"           => true,
			"menu_position"       => 6,
			"rewrite"             => array( "slug" => "translator", "with_front" => true ),
			"menu_icon"           => "dashicons-translation",
			"supports"            => array( "title", "editor", "author", "comments" ),
			'taxonomies'          => array( 'category', 'post_tag' ),
		);
		register_post_type( "translator", $args );
	}

	public function translator_post_type_link( $link, $post = 0 ) {
		if ( $post->post_type == 'translator' ) {
			return home_url( 'translator/' . $post->post_name . '/' . $post->ID );
		} else {
			return $link;
		}
	}

	public function translator_change_rewrites_init() {
		add_rewrite_rule(
			'translator/([a-z-]+)/([0-9]+)?$',
			'index.php?post_type=translator&p=$matches[2]',
			'top' );
		add_rewrite_rule(
			'translator/([a-z-]+)/([a-z-]+)/([0-9]+)?$',
			'index.php?post_type=translator&p=$matches[3]&translator_section=$matches[2]',
			'top' );
	}

	public function translator_sections( $query_vars ) {
		$query_vars[] = 'translator_section';

		return $query_vars;
	}

	public function translator_template( $template ) {
		if ( get_query_var( 'translator_section' ) == false || get_query_var( 'translator_section' ) == '' ) {
			return $template;
		}
		/*if ( get_query_var( 'person_section' ) === 'soylemleri-yeni-eski' ) {
			return get_template_directory() . '/page_templates/person_discourses_desc.php';
		} else if ( get_query_var( 'person_section' ) === 'soylemleri-eski-yeni' ) {
			return get_template_directory() . '/page_templates/person_discourses_asc.php';
		} else if ( get_query_var( 'person_section' ) === 'soylemleri-filtrele' ) {
			return get_template_directory() . '/page_templates/person_discourses_filtered.php';
		}*/
	}

	/*PUBLİSHERS*/
	public function publishers() {
		$labels = array(
			"name"               => __( 'Publisher', 'storysel' ),
			"singular_name"      => __( 'publisher', 'storysel' ),
			"menu_name"          => __( 'Publishers', 'storysel' ),
			"all_items"          => __( 'All Publishers', 'storysel' ),
			"add_new"            => __( 'Add New', 'storysel' ),
			"add_new_item"       => __( 'Add New Publisher', 'storysel' ),
			"edit_item"          => __( 'Edit', 'storysel' ),
			"new_item"           => __( 'Add New Publisher', 'storysel' ),
			"view_item"          => __( 'View Publisher', 'storysel' ),
			"search_items"       => __( 'Search in publishers', 'storysel' ),
			"not_found"          => __( 'Not found', 'storysel' ),
			"not_found_in_trash" => __( 'Not found on trash', 'storysel' ),
		);

		$args = array(
			"label"               => __( 'Narrators', 'storysel' ),
			"labels"              => $labels,
			"description"         => "",
			"public"              => true,
			"show_ui"             => true,
			"show_in_rest"        => true,
			"rest_base"           => "publishers",
			"has_archive"         => 'publishers',
			"show_in_menu"        => true,
			"exclude_from_search" => false,
			"capability_type"     => "post",
			"map_meta_cap"        => true,
			"hierarchical"        => true,
			"query_var"           => true,
			"menu_position"       => 6,
			"rewrite"             => array( "slug" => "publisher", "with_front" => true ),
			"menu_icon"           => "dashicons-book",
			"supports"            => array( "title", "editor", "author", "comments" ),
			'taxonomies'          => array( 'category', 'post_tag' ),
		);
		register_post_type( "publisher", $args );
	}

	public function publisher_post_type_link( $link, $post = 0 ) {
		if ( $post->post_type == 'publisher' ) {
			return home_url( 'publisher/' . $post->post_name . '/' . $post->ID );
		} else {
			return $link;
		}
	}

	public function publisher_change_rewrites_init() {
		add_rewrite_rule(
			'publisher/([a-z-]+)/([0-9]+)?$',
			'index.php?post_type=publisher&p=$matches[2]',
			'top' );
		add_rewrite_rule(
			'publisher/([a-z-]+)/([a-z-]+)/([0-9]+)?$',
			'index.php?post_type=publisher&p=$matches[3]&publisher_section=$matches[2]',
			'top' );
	}

	public function publisher_sections( $query_vars ) {
		$query_vars[] = 'publisher_section';

		return $query_vars;
	}

	public function publisher_template( $template ) {
		if ( get_query_var( 'publisher_section' ) == false || get_query_var( 'publisher_section' ) == '' ) {
			return $template;
		}
		/*if ( get_query_var( 'person_section' ) === 'soylemleri-yeni-eski' ) {
			return get_template_directory() . '/page_templates/person_discourses_desc.php';
		} else if ( get_query_var( 'person_section' ) === 'soylemleri-eski-yeni' ) {
			return get_template_directory() . '/page_templates/person_discourses_asc.php';
		} else if ( get_query_var( 'person_section' ) === 'soylemleri-filtrele' ) {
			return get_template_directory() . '/page_templates/person_discourses_filtered.php';
		}*/
	}
}

add_action( 'init', [ 'Custom_Post_Types', 'stories' ] );
add_action( 'init', [ 'Custom_Post_Types', 'story_change_rewrites_init' ] );

add_action( 'init', [ 'Custom_Post_Types', 'authors' ] );
add_action( 'init', [ 'Custom_Post_Types', 'author_change_rewrites_init' ] );

add_action( 'init', [ 'Custom_Post_Types', 'narrators' ] );
add_action( 'init', [ 'Custom_Post_Types', 'narrator_change_rewrites_init' ] );

add_action( 'init', [ 'Custom_Post_Types', 'translators' ] );
add_action( 'init', [ 'Custom_Post_Types', 'translator_change_rewrites_init' ] );

add_action( 'init', [ 'Custom_Post_Types', 'publishers' ] );
add_action( 'init', [ 'Custom_Post_Types', 'publisher_change_rewrites_init' ] );

add_filter( 'post_type_link', [ 'Custom_Post_Types', 'story_post_type_link' ], 1, 3 );
add_filter( 'post_type_link', [ 'Custom_Post_Types', 'author_post_type_link' ], 1, 3 );
add_filter( 'post_type_link', [ 'Custom_Post_Types', 'narrator_post_type_link' ], 1, 3 );
add_filter( 'post_type_link', [ 'Custom_Post_Types', 'translator_post_type_link' ], 1, 3 );
add_filter( 'post_type_link', [ 'Custom_Post_Types', 'publisher_post_type_link' ], 1, 3 );

add_filter( 'query_vars', [ 'Custom_Post_Types', 'author_sections' ] );
add_action( 'template_include', [ 'Custom_Post_Types', 'author_template' ] );

add_filter( 'query_vars', [ 'Custom_Post_Types', 'narrator_sections' ] );
add_action( 'template_include', [ 'Custom_Post_Types', 'narrator_template' ] );

add_filter( 'query_vars', [ 'Custom_Post_Types', 'translator_sections' ] );
add_action( 'template_include', [ 'Custom_Post_Types', 'translator_template' ] );

add_filter( 'query_vars', [ 'Custom_Post_Types', 'publisher_sections' ] );
add_action( 'template_include', [ 'Custom_Post_Types', 'publisher_template' ] );