<?php

abstract class Custom_Fields {
	public function add() {
		add_meta_box(
			'story_meta_boxes',
			'Story Info',
			[ self::class, 'stories_html' ],
			'story'
		);

		add_meta_box(
			'author_meta_boxes',
			'Author Info',
			[ self::class, 'authors_html' ],
			'author'
		);

		add_meta_box(
			'narrator_meta_boxes',
			'Narrator Info',
			[ self::class, 'narrators_html' ],
			'narrator'
		);

	}

	public function save( int $post_id ) {
		$meta = new Meta_Query();
	}

	public function delete( int $post_id ) {
		$meta = new Meta_Query();
	}

	public function stories_html( $post ) {
		$meta        = new Meta_Query();
		$html        = '<label style="font-weight: bold;" for="versus_1">Meta Boxes...</label><br><br>';
		echo $html;
	}

	public function authors_html( $post ) {
		$meta        = new Meta_Query();
		$html        = '<label style="font-weight: bold;" for="versus_1">Meta Boxes...</label><br><br>';
		echo $html;
	}

	public function narrators_html( $post ) {
		$meta        = new Meta_Query();
		$html        = '<label style="font-weight: bold;" for="versus_1">Meta Boxes...</label><br><br>';
		echo $html;
	}
}

add_action( 'add_meta_boxes', [ 'Custom_Fields', 'add' ] );
add_action( 'save_post', [ 'Custom_Fields', 'save' ] );
add_action( 'delete_post', [ 'Custom_Fields', 'delete' ] );