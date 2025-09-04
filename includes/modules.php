<?php 

namespace irisDashboard\Modules;


//$group_functions = new uncanny_learndash_groups\LearndashFunctionOverrides;


function get_group_modules($group_id){

//Load_Groups::get_instance();
   
$learn_dash_labels     = new \LearnDash_Custom_Label();
$course_label_singular = $learn_dash_labels::get_label( 'course' );
$course_label_plural   = $learn_dash_labels::get_label( 'courses' );

// For group hierarchy support
$is_hierarchy_setting_enabled = false;
if ( function_exists( 'learndash_is_groups_hierarchical_enabled' ) && learndash_is_groups_hierarchical_enabled() && 'yes' === get_option( 'ld_hierarchy_settings_child_groups', 'no' ) ) {
    if ( ulgm_filter_has_var( 'show-children' ) ) {
        $is_hierarchy_setting_enabled     = true;
        $learndash_group_enrolled_courses = \uncanny_learndash_groups\LearndashFunctionOverrides::learndash_group_enrolled_courses( $group_id, true );
    }
}

if ( $is_hierarchy_setting_enabled ) {
    $post_vars = array(
        'post_type'      => 'sfwd-courses',
        'post__in'       => $learndash_group_enrolled_courses,
        'orderby'        => 'post_title',
        'order'          => 'ASC',
        'posts_per_page' => 99999,
        'nopaging'       => true,
    );
} else {
    $post_vars = array(
        'post_type'      => 'sfwd-courses',
        'meta_key'       => 'learndash_group_enrolled_' . $group_id,
        'orderby'        => 'post_title',
        'order'          => 'ASC',
        'posts_per_page' => 99999,
        'nopaging'       => true,
    );
}

// Sort by group courses order settings.
$ld_group_courses_order = learndash_get_group_courses_order( $group_id );
if ( is_array( $ld_group_courses_order ) ) {
    $post_vars['orderby'] = ! empty( $ld_group_courses_order['orderby'] ) ? $ld_group_courses_order['orderby'] : $post_vars['orderby'];
    $post_vars['order']   = ! empty( $ld_group_courses_order['order'] ) ? $ld_group_courses_order['order'] : $post_vars['order'];
}

$post_vars = apply_filters( 'ulgm_group_courses_list_get_posts_vars', $post_vars, $group_id );

$courses = array();

$the_query = new \WP_Query( $post_vars );

// The Loop
if ( $the_query->have_posts() ) {
    while ( $the_query->have_posts() ) {
        $the_query->the_post();
        $courses[] = array(
            'link'  => get_the_permalink(),
            'title' => get_the_title(),
            'id' => get_the_id(),
        );
    }
}

// Reset Query
wp_reset_postdata();

$courses           = apply_filters( 'ulgm_group_courses_list_courses', $courses, $post_vars, $group_id );
$number_of_courses = count( $courses );
   
return $courses;
}

function get_user_modules($user_id){

    $courses =  \uncanny_learndash_groups\LearndashFunctionOverrides:: learndash_user_get_enrolled_courses( $user_id );
    return $courses;
	

}