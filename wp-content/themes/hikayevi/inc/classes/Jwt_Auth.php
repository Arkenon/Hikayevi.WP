<?php

abstract class Jwt_Auth {

	/*Filters Expire Date Of JWT Auth Plugin*/
	public function ns_auth_expire() {
		return time() + ( DAY_IN_SECONDS * 365 );
	}

	/*Add custom data into JWT response*/
	public function ns_user_info( $token, $user ) {
		$token['user_roles'] = implode( ',', $user->roles );
		$token['user_id']    = intval( $user->data->ID );

		return $token;
	}
}

add_filter( 'jwt_auth_expire', [ 'Jwt_Auth', 'ns_auth_expire' ] );
add_filter( 'jwt_auth_token_before_dispatch', [ 'Jwt_Auth', 'ns_user_info' ], 10, 2 );
add_filter( 'rest_allow_anonymous_comments', '__return_true' );