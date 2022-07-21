<?php

class Rest_Fields {
	protected $meta;

	public function __construct() {
		$this->meta = new Meta_Query();
		$this->register_Rest_Fields();
	}

	/**
	 * Get meta values
	 *
	 * @param int $id Post Id
	 * @param string $table Table name
	 */
	public function get_meta_data( int $id, string $table ) {
		return $this->meta->get( $table, "post_id = {$id}" );
	}

	/**
	 * Get and return discourse meta values
	 *
	 * @param array $data Post data
	 */
	public function discourse_rest_fields( $data ) {
		$discourse_meta = $this->get_meta_data( $data['id'], 'discoursemeta' );
		$person         = [
			'title' => get_the_title( $discourse_meta->person_id ),
			'slug'  => get_post_field( 'post_name', $discourse_meta->person_id ),
		];
		$person_meta    = (array) $this->get_meta_data( $discourse_meta->person_id, 'personmeta' );
		$get_category   = get_the_category( $data['id'] )[0];
		$meta_data      = [
			'discourse_meta' => $discourse_meta,
			'person_meta'    => array_merge( $person, $person_meta ),
			'author_meta'    => $this->author_rest_fields( get_post_field( 'post_author', $data['id'] ) ),
			'term_meta'      => [
				'id'       => $get_category->term_id,
				'name'     => $get_category->name,
				'slug'     => $get_category->slug,
				'taxonomy' => $get_category->taxonomy
			],
		];

		return (object) $meta_data;
	}

	/**
	 * Get and return person meta values
	 *
	 * @param array $data Post data
	 */
	public function person_rest_fields( $data ) {
		$person_meta = $this->get_meta_data( $data['id'], 'personmeta' );
		$meta_data   = [
			'person_meta' => $person_meta,
			'author_meta' => $this->author_rest_fields( get_post_field( 'post_author', $data['id'] ) )
		];

		return (object) $meta_data;
	}

	/**
	 * Get and return versus meta values
	 *
	 * @param array $data Post data
	 */
	public function versus_rest_fields( $data ) {
		$versus_meta      = $this->get_meta_data( $data['id'], 'versusmeta' );
		$discourse_1      = [
			'title' => get_the_title( $versus_meta->versus_1 ),
			'slug'  => get_post_field( 'post_name', $versus_meta->versus_1 ),
		];
		$discourse_2      = [
			'title' => get_the_title( $versus_meta->versus_2 ),
			'slug'  => get_post_field( 'post_name', $versus_meta->versus_2 ),
		];
		$discourse_1_meta = (array) $this->get_meta_data( $versus_meta->versus_1, 'discoursemeta' );
		$discourse_2_meta = (array) $this->get_meta_data( $versus_meta->versus_2, 'discoursemeta' );

		$person_1      = [
			'title' => get_the_title( $discourse_1_meta['person_id'] ),
			'slug'  => get_post_field( 'post_name', $discourse_1_meta['person_id'] ),
		];
		$person_1_meta = (array) $this->get_meta_data( $discourse_1_meta['person_id'], 'personmeta' );

		$person_2      = [
			'title' => get_the_title( $discourse_2_meta['person_id'] ),
			'slug'  => get_post_field( 'post_name', $discourse_2_meta['person_id'] ),
		];
		$person_2_meta = (array) $this->get_meta_data( $discourse_2_meta['person_id'], 'personmeta' );

		$versus_1_reactions = $this->meta->count( "versusreactions", "type='v1' AND post_id={$data['id']}" );
		$versus_2_reactions = $this->meta->count( "versusreactions", "type='v2'  AND post_id={$data['id']}" );

		$reaction_data = (object) [
			'v1' => intval( $versus_1_reactions ),
			'v2' => intval( $versus_2_reactions ),
		];

		$meta_data = [
			'versus_meta'      => $versus_meta,
			'discourse_1_meta' => array_merge( $discourse_1, $discourse_1_meta ),
			'person_1_meta'    => array_merge( $person_1, $person_1_meta ),
			'discourse_2_meta' => array_merge( $discourse_2, $discourse_2_meta ),
			'person_2_meta'    => array_merge( $person_2, $person_2_meta ),
			'author_meta'      => $this->author_rest_fields( get_post_field( 'post_author', $data['id'] ) ),
			'reactions'        => $reaction_data
		];

		return (object) $meta_data;
	}

	/**
	 * Get and return post meta values
	 *
	 * @param array $data Post data
	 */
	public function post_rest_fields( $data ) {
		$get_category    = get_the_category( $data['id'] )[0];
		$post_custommeta = $this->get_meta_data( $data['id'], 'post_custommeta' );;
		$meta_data = [
			'post_custommeta' => $post_custommeta,
			'author_meta'     => $this->author_rest_fields( get_post_field( 'post_author', $data['id'] ) ),
			'term_meta'       => [
				'id'       => $get_category->term_id,
				'name'     => $get_category->name,
				'slug'     => $get_category->slug,
				'taxonomy' => $get_category->taxonomy
			],
		];

		return (object) $meta_data;
	}

	/**
	 * Get author values (not registered)
	 *
	 * @param int $user_id User Id
	 */
	public function author_rest_fields( int $user_id ) {
		$get = $this->meta->get( 'users', "ID = {$user_id}" );

		return (object) [
			'id'          => $get->ID,
			'name'        => $get->display_name,
			'url'         => $get->user_url,
			'description' => get_user_meta( $get->ID, 'description', true ),
			'slug'        => $get->user_nicename,
		];
	}

	/**
	 * Register fields into Rest API
	 */
	public function register_Rest_Fields() {
		//Register Discourse API fields
		register_rest_field( 'soylem', 'meta_data', array(
			'get_callback' => function ( $data ) {
				return $this->discourse_rest_fields( $data );
			}
		) );

		//Register Person API fields
		register_rest_field( 'kisi', 'meta_data', array(
			'get_callback' => function ( $data ) {
				return $this->person_rest_fields( $data );
			}
		) );

		//Register Versus API fields
		register_rest_field( 'versus', 'meta_data', array(
			'get_callback' => function ( $data ) {
				return $this->versus_rest_fields( $data );
			}
		) );

		//Register Post API fields
		register_rest_field( 'post', 'meta_data', array(
			'get_callback' => function ( $data ) {
				return $this->post_rest_fields( $data );
			}
		) );
	}
}

new Rest_Fields();
