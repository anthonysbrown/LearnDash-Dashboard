<?php
/**
 * Plugin Name:         Iris Dashboard
 * Description:         New dashboard for Iris+
 * Author:              Anthony Brown
 * Text Domain:         iris-dashboard
 * Domain Path:         /languages
 * Version:             1.0.0
 * Requires PHP:        8.1
 */

 namespace irisDashboard;


define('IRIS_TEMPLATE_PATH', __DIR__ . '/templates/' );


if( ! defined( 'ABSPATH' ) ) {
    return;
}
	function create_blocks() {
		register_block_type( __DIR__ . '/blocks/dashboard/iris-dashboard/build' ,array(
			'render_callback'=>'\irisDashboard\iris_dashboard'
		) );
	}
	
	function auth(){
		global $post;

		if(!is_user_logged_in() && !is_admin()){
			$post = get_post(); 

		if ( has_blocks( $post->post_content ) ) {
			$blocks = parse_blocks( $post->post_content );
			if ( $blocks[0]['blockName'] === 'create-block/iris-dashboard' ) {
				wp_redirect( wp_login_url().'?redirect_to='.get_permalink($post->ID).'' );
				
			}
		}
			
		
		}

	}
	function iris_dashboard(){
	
		
			return \irisDashboard\UserDashboard\view();
		

	}
	function scripts(){

		global $post;
		
		if(has_block('create-block/iris-dashboard', $post)) {
		wp_enqueue_script('jquery');
		wp_enqueue_script('select2');
		wp_enqueue_script('canvas',plugins_url( 'dist/canvas/canvasjs.min.js', __FILE__ ));
		wp_enqueue_script('moment',plugins_url( 'dist/moment/moment.js', __FILE__ ));
		wp_enqueue_script('moment-duration',plugins_url( 'dist/moment/moment-duration-format.js', __FILE__ ));	
		wp_enqueue_script('handlebars',plugins_url( 'dist/handlebars/handlebars.min.js', __FILE__ ));
		wp_enqueue_script('iris-dashboard',plugins_url( 'src/js/scripts.js', __FILE__ ), ['jquery','moment','moment-duration','canvas','handlebars']);

		wp_localize_script( 'iris-dashboard', 'iris',
		array( 
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			
		)
	);
		#save in case we use a theme without bootstrap, iris currently using bootstrap
		wp_enqueue_script('bootstrap',plugins_url( 'dist/bootstrap/js/bootstrap.bundle.min.js', __FILE__ ));
		wp_enqueue_style('bootstrap',plugins_url( 'dist/bootstrap/css/bootstrap.min.css', __FILE__ ));
		
		wp_enqueue_style('bootstrap-icons',plugins_url( 'dist/font/bootstrap-icons.min.css', __FILE__ ));
		// wp_enqueue_style('bootstrap',plugins_url( 'dist/css/bootstrap-theme.min.css', __FILE__ ));

		wp_enqueue_style('iris-dashboard',plugins_url( 'dist/css/style.css', __FILE__ ));

		wp_enqueue_script('bootstrap-tagsinput',plugins_url( 'dist/bootstrap-tagsinput/bootstrap-tagsinput.min.js', __FILE__ ));
		wp_enqueue_style('bootstrap-tagsinput-css',plugins_url( 'dist/bootstrap-tagsinput/bootstrap-tagsinput.css', __FILE__ ));
		wp_enqueue_script( 'tinymce_js', includes_url( 'js/tinymce/' ) . 'wp-tinymce.php', array( 'jquery' ), false, true );	
	
	}		


	}
	function load(){
	require 'vendor/autoload.php';
	include_once 'includes/functions.php';
	include_once 'includes/userdashboard.php';	
	include_once 'includes/users.php';
	include_once 'includes/groups.php';
	include_once 'includes/modules.php';
	include_once 'includes/export.php';
	include_once 'includes/email.php';
	include_once 'includes/dashboardajax.php';
	add_action('template_redirect','irisDashboard\auth');
	 add_action( 'init', 'irisDashboard\create_blocks' );
	 add_action('wp_enqueue_scripts','irisDashboard\scripts');
	}



add_action('plugins_loaded', '\irisDashboard\load',9999);