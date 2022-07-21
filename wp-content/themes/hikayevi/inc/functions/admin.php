<?php
/*Disable Heartbeat API*/
add_action('init', 'stop_heartbeat', 1);
function stop_heartbeat()
{
    wp_deregister_script('heartbeat');
}

/*Disable Gutenberg for Custom Post Types*/
add_filter('use_block_editor_for_post_type', 'disable_gutenberg', 10, 2);
function disable_gutenberg($current_status, $post_type)
{
    if ($post_type !== 'post') return false;
    return $current_status;
}

/*Select2 Ajax Search Action - Admin*/
add_action('wp_ajax_nssearchposts', 'ns_search_posts_ajax_callback');
function ns_search_posts_ajax_callback()
{
    $return = array();
    $search_results = new WP_Query(array(
        's' => $_GET['q'],
        'post_type' => $_GET['post_type'],
        'post_status' => 'publish',
        'ignore_sticky_posts' => 1,
        'posts_per_page' => 10
    ));
    if ($search_results->have_posts()) :
        while ($search_results->have_posts()) : $search_results->the_post();
            $title = (mb_strlen($search_results->post->post_title) > 50) ? mb_substr($search_results->post->post_title, 0, 49) . '...' : $search_results->post->post_title;
            $return[] = array($search_results->post->ID, $title);
        endwhile;
    endif;
    echo json_encode($return);
    die;
}
