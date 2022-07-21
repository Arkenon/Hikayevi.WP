<?php

class Meta_Query {
	/*
    * @return int number of rows
    */
	public function count( string $table, string $where ) {
		global $wpdb;
		$table = $wpdb->prefix . $table;

		return $wpdb->get_var( "SELECT COUNT(*) FROM {$table} WHERE {$where}" );
	}

	/*
	* @return array|object|null|void Database query result in format specified by $output or null on failure.
	*/
	public function get( string $table, string $where ) {
		global $wpdb;
		$table = $wpdb->prefix . $table;

		return $wpdb->get_row( "SELECT * FROM {$table} WHERE {$where}", OBJECT );
	}

	/*
	* @return array|object|null Database query results.
	*/
	public function get_list( string $table, string $where ) {
		global $wpdb;
		$table = $wpdb->prefix . $table;

		return $wpdb->get_results( "SELECT * FROM {$table} WHERE {$where}", OBJECT );
	}

	/*
	* @return int|false The number of rows inserted, or false on error.
	*/
	public function insert( string $table, array $data, array $format ) {
		global $wpdb;

		return $wpdb->insert( $wpdb->prefix . $table, $data, $format );
	}

	/*
	* @return int|false The number of rows updated, or false on error.
	*/
	public function update( string $table, array $data, array $where, array $format, array $where_format ) {
		global $wpdb;

		return $wpdb->update( $wpdb->prefix . $table, $data, $where, $format, $where_format );
	}

	/*
	* @return int|false The number of rows deleted, or false on error.
	*/
	public function delete( string $table, array $where, array $where_format ) {
		global $wpdb;

		return $wpdb->delete( $wpdb->prefix . $table, $where, $where_format );
	}
}