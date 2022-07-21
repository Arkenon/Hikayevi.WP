<?php

abstract class Rest_Routes {
	public function rest_paging_and_ordering_vars() {
		$page = 1;
		if ( ! empty( $_GET['page'] ) ) {
			$page = filter_input( INPUT_GET, 'page', FILTER_VALIDATE_INT );
			if ( false === $page ) {
				$page = 1;
			}
		}
		$post_parent = 0;
		if ( ! empty( $_GET['post_parent'] ) ) {
			$post_parent = filter_input( INPUT_GET, 'post_parent', FILTER_VALIDATE_INT );
			if ( false === $post_parent ) {
				$post_parent = 0;
			}
		}
		if ( ! empty( $_GET['person_id'] ) ) {
			$person_id = filter_input( INPUT_GET, 'person_id', FILTER_VALIDATE_INT );
		}
		if ( ! empty( $_GET['category_id'] ) ) {
			$category_id = filter_input( INPUT_GET, 'category_id', FILTER_VALIDATE_INT );
		}
		$posts_per_page = 10;
		$offset         = ( $page - 1 ) * $posts_per_page;
		$order          = "DESC";
		if ( ! empty( $_GET['order'] ) ) {
			$order = filter_input( INPUT_GET, 'order', FILTER_SANITIZE_STRING );
			if ( false === $order ) {
				$order = "DESC";
			}
		}

		$filter = "no";
		if ( ! empty( $_GET['filter'] ) ) {
			$filter = filter_input( INPUT_GET, 'filter', FILTER_SANITIZE_STRING );
			if ( false === $filter ) {
				$filter = "no";
			}
		}

		return (object) [
			'page'           => $page,
			'offset'         => $offset,
			'order'          => $order,
			'post_parent'    => $post_parent,
			'posts_per_page' => $posts_per_page,
			'person_id'      => $person_id,
			'category_id'    => $category_id,
			'filter'         => $filter,
		];
	}

	public function count_discourses_by_person_id( $vars ) {
		global $wpdb;
		$discourse_meta = $wpdb->prefix . 'discoursemeta';
		$filter         = $vars->filter == 'ok' ? "AND (date >= '{$_GET['start_date']}' AND date<= '{$_GET['end_date']}')" : "";

		return $wpdb->get_var( "SELECT COUNT(*) FROM $discourse_meta WHERE person_id={$vars->person_id} $filter" );
	}

	public function count_discourses() {
		global $wpdb;
		$discourse_meta = $wpdb->prefix . 'discoursemeta';

		return $wpdb->get_var( "SELECT COUNT(*) FROM $discourse_meta" );
	}

	public function get_discourse_data() {
		global $wpdb;
		$discourse_meta   = $wpdb->prefix . 'discoursemeta';
		$vars             = self::rest_paging_and_ordering_vars();
		$sort_by_person   = ! empty( $vars->person_id ) ? "AND b.person_id={$vars->person_id}" : "";
		$sort_by_category = ! empty( $vars->category_id ) ? "AND c.term_taxonomy_id={$vars->category_id}" : "";
		$join_terms_table = ! empty( $vars->category_id ) ? "LEFT JOIN $wpdb->term_relationships as c ON a.ID = c.object_ID" : "";
		$today            = date( 'Y-m-d' );
		$end_date         = ! empty( $_GET['end_date'] ) ? $_GET['end_date'] : $today;
		$filter           = $vars->filter == 'ok' ? "AND (b.date >= '{$_GET['start_date']}' AND b.date<= '{$end_date}')" : "";
		$post_ids         = $wpdb->get_results(
			"SELECT a.ID FROM $wpdb->posts as a 
                    INNER JOIN $discourse_meta as b ON  (a.ID=b.post_id)
                    $join_terms_table
                    WHERE a.post_status = 'publish' AND a.post_type = 'soylem' AND a.post_parent=$vars->post_parent $sort_by_person $filter $sort_by_category
                    ORDER BY b.date $vars->order LIMIT $vars->offset,$vars->posts_per_page"
		);

		return $post_ids;
	}

	public function set_discourse_data() {
		$meta     = new Rest_Fields();
		$vars     = self::rest_paging_and_ordering_vars();
		$post_ids = self::get_discourse_data();
		if ( ! empty( $post_ids ) ) {
			foreach ( $post_ids as $item ) {
				$post   = get_post( intval( $item->ID ) );
				$list[] = [
					'discourse' => $post,
					'meta_data' => $meta->discourse_rest_fields( [ 'id' => $item->ID ] ),
				];
			}
			$total_count = ! empty( $vars->person_id ) ? intval( self::count_discourses_by_person_id( $vars ) ) : intval( self::count_discourses() );
			$total_page  = $total_count / $vars->posts_per_page;

			return (object) [
				'status'       => 200,
				'total_count'  => $total_count,
				'total_page'   => round($total_page),
				'per_page'     => $vars->posts_per_page,
				'current_page' => $vars->page,
				'next_page'    => $vars->page + 1,
				'has_next'     => $vars->page >= 1 && $vars->page <= $total_page ? true : false,
				'data'         => $list
			];
		} else {
			return new WP_REST_Response(
				array(
					'status' => 204
				)
			);
		}
	}

	public function delete_versus_vote( string $type, int $post_id, int $uid, string $uip, int $count ) {
		$meta         = new Meta_Query();
		$get_reaction = $meta->get( "versusreactions", "type='{$type}' AND post_id={$post_id} AND (user_id={$uid} OR user_ip='{$uip}')" );
		$meta->delete(
			"versusreactions",
			[ 'id' => $get_reaction->id ],
			[ '%d' ]
		);
		$result = [
			'status' => 'ok',
			'type'   => $type,
			'total'  => $count - 1
		];
		echo json_encode( $result );
	}

	public function insert_versus_vote( string $type, int $post_id, int $uid, string $uip, int $count ) {
		$meta = new Meta_Query();
		$meta->insert(
			"versusreactions",
			[ 'post_id' => $post_id, 'user_id' => $uid, 'user_ip' => $uip, 'type' => $type ],
			[ '%d', '%d', '%s', '%s' ]
		);
		$result = [
			'status' => 'ok',
			'type'   => $type,
			'total'  => $count + 1
		];
		echo json_encode( $result );
	}

	public function versus_vote_error() {
		$result = [
			'status'  => 'error',
			'message' => 'Zaten oy kullanmışsınız.'
		];
		echo json_encode( $result );
	}

	public function vote_versus() {
		$post_id            = $_GET['post_id'];
		$type               = $_GET['type'];
		$count              = $_GET['count'];
		$uid                = $_GET['user_id'];
		$uip                = $_GET['user_ip'];
		$meta               = new Meta_Query();
		$count_reactions_v1 = $meta->count( "versusreactions", "type='v1' AND post_id={$post_id} AND (user_id={$uid} OR user_ip='{$uip}')" );
		$count_reactions_v2 = $meta->count( "versusreactions", "type='v2' AND post_id={$post_id} AND (user_id={$uid} OR user_ip='{$uip}')" );
		if ( $type == 'v1' && intval( $count_reactions_v2 ) > 0 ) {
			self::versus_vote_error();
		} else if ( $type == 'v1' && intval( $count_reactions_v1 ) <= 0 ) {
			self::insert_versus_vote( $type, $post_id, $uid, $uip, $count );
		} else if ( $type == 'v1' && intval( $count_reactions_v1 ) > 0 ) {
			self::delete_versus_vote( $type, $post_id, $uid, $uip, $count );
		}

		if ( $type == 'v2' && intval( $count_reactions_v1 ) > 0 ) {
			self::versus_vote_error();
		} else if ( $type == 'v2' && intval( $count_reactions_v2 ) <= 0 ) {
			self::insert_versus_vote( $type, $post_id, $uid, $uip, $count );
		} else if ( $type == 'v2' && intval( $count_reactions_v2 ) > 0 ) {
			self::delete_versus_vote( $type, $post_id, $uid, $uip, $count );
		}

	}
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'wp/v2/', 'get-discourses', array(
			'methods'  => 'GET',
			'callback' => [ 'Rest_Routes', 'set_discourse_data' ],
		)
	);
	register_rest_route( 'wp/v2/', 'vote-versus', array(
			'methods'  => 'GET',
			'callback' => [ 'Rest_Routes', 'vote_versus' ],
		)
	);
} );