<?php

namespace irisDashboard\Functions;

function set_email_content_type(){

    return "text/html";
    
}
function locate_template( $template_name, $template_path = '', $default_path = '' ) {
			
    if ( ! $template_path ) {
        $template_path =IRIS_TEMPLATE_PATH;
    }

    if ( ! $default_path ) {
        $default_path = IRIS_TEMPLATE_PATH;
    }

    // Look within passed path within the theme - this is priority.
    $template = \locate_template(
        [
            trailingslashit( $template_path ) . $template_name,
            $template_name
        ]
    );
    
    
    // Get default template/
    if ( ! $template  ) {
        $template = $default_path . $template_name;
    }
        if(file_exists( get_stylesheet_directory() . '/iris-dashboard/'.$template_name)){					
            $template = get_stylesheet_directory() . '/iris-dashboard/'.$template_name;
        }	
    // Return what we found.
    return apply_filters( 'iris_dashboard_locate_template', $template, $template_name, $template_path );
}
    
function get_template( $template_name, $args = array(), $template_path = '', $default_path = '' ) {
    // Extract arguments to make them available in the template file
    if ( ! empty( $args ) && is_array( $args ) ) {
        extract( $args );
    }

    // Locate the template file
    $located = locate_template( $template_name, $template_path, $default_path );
    if ( ! file_exists( $located ) ) {
        return 'Template not found';
    }

    // Allow 3rd party plugin filter template file from their plugin.
    $located = apply_filters( 'iris_dashboard_get_template', $located, $template_name, $args, $template_path, $default_path );

    // Start output buffering
    ob_start();

    // Fire any before-template actions
    do_action( 'iris_dashboard_before_template_part', $template_name, $template_path, $located, $args );

    // Include the template file within the buffer
    include( $located );

    // Fire any after-template actions
    do_action( 'iris_dashboard_after_template_part', $template_name, $template_path, $located, $args );

    // Get the contents of the buffer and clean it
    return ob_get_clean();
}
    