<?php

class Db_Delta {

	private bool $update_schema = false;
	private string $charset_collate;

	public function __construct() {
		global $wpdb;
		$this->charset_collate = $wpdb->get_charset_collate();
		$this->db_init();
	}

	public function db_init() {
		if ( $this->update_schema ) {
			$this->storysel_custom_tables();
		}
	}

	public function db_install( $sql ) {
		require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
		dbDelta( $sql );
	}

	public function storysel_custom_tables() {
		global $wpdb;

		/*Story Meta Table*/
		$table_name = $wpdb->prefix . 'story_meta';
		$story_meta = "CREATE TABLE $table_name (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			post_id bigint(20) NOT NULL,
			isbn tinytext NOT NULL,
			page_count int(11) NOT NULL,
			sell_count int(11) NOT NULL,
			chapter_count int(11) NOT NULL,
			word_count int(11) NOT NULL,
			PRIMARY KEY  (id)
		) $this->charset_collate;";
		$this->db_install( $story_meta );

		/*Story Creators Table*/
		$table_name = $wpdb->prefix . 'story_creators';
		$story_meta = "CREATE TABLE $table_name (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			post_id bigint(20) NOT NULL,
			creator_type varchar(20) DEFAULT '' NOT NULL,
			creator_id bigint(20) NOT NULL,
			PRIMARY KEY  (id)
		) $this->charset_collate;";
		$this->db_install( $story_meta );

		/*Story Chapters Table*/
		$table_name = $wpdb->prefix . 'story_chapters';
		$story_meta = "CREATE TABLE $table_name (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			post_id bigint(20) NOT NULL,
			chapter_title varchar(20) DEFAULT '' NOT NULL,
			chapter_description varchar(20) DEFAULT '' NOT NULL,
			chapter_number int(11) NOT NULL,
			PRIMARY KEY  (id)
		) $this->charset_collate;";
		$this->db_install( $story_meta );

		/*Story Pages Table*/
		$table_name = $wpdb->prefix . 'story_pages';
		$story_meta = "CREATE TABLE $table_name (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			post_id bigint(20) NOT NULL,
			page_number int(11) NOT NULL,
			page_content longtext DEFAULT '' NOT NULL,
			has_chapter boolean NOT NULL,
			chapter_id bigint(20) NOT NULL,
			PRIMARY KEY  (id)
		) $this->charset_collate;";
		$this->db_install( $story_meta );
	}

}

new Db_Delta();


/*
 CREATE TABLE `xtrsel_posts` (
`ID` bigint(20) UNSIGNED NOT NULL,
  `post_author` bigint(20) UNSIGNED NOT NULL DEFAULT '0',
  `post_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_date_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_content` longtext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `post_title` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `post_excerpt` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `post_status` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'publish',
  `comment_status` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'open',
  `ping_status` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'open',
  `post_password` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `post_name` varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `to_ping` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `pinged` text COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `post_modified` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_modified_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_content_filtered` longtext COLLATE utf8mb4_unicode_520_ci NOT NULL,
  `post_parent` bigint(20) UNSIGNED NOT NULL DEFAULT '0',
  `guid` varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `menu_order` int(11) NOT NULL DEFAULT '0',
  `post_type` varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT 'post',
  `post_mime_type` varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL DEFAULT '',
  `comment_count` bigint(20) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci;
*/