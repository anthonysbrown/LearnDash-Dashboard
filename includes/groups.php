<?php

namespace irisDashboard\Groups;
use irisDashboard\Modules;
use irisDashboard\Users;
function get_group_children($post_id){

  $user = wp_get_current_user();
    //delete  FROM `wp_options`  where option_name like '%iris_dashboard_groups%'
   # $transient = get_transient('iris_dashboard_group_'.$post_id.'');
    // check if there's transient data available
    #if ( false !== $transient ) {
   # return  $transient ;
   # }

    $posts = get_posts(['post_parent'=>$post_id,'posts_per_page'=> '-1', 'post_type'=>'groups', 'orderby'=> 'title', 'order' => 'ASC']);
    
    foreach($posts as $id => $post){
      if(Users\has_access_to_group($user->ID,$post->ID)){
      $posts[$id]->modules = Modules\get_group_modules($post->ID);
      }

}  
  $posts = array_values($posts);
  set_transient( 'iris_dashboard_group_'.$post_id.'', $posts,HOUR_IN_SECONDS );
    return  $posts;
        

}


function get_group_users(){
   
  #  $group_users     = LearndashFunctionOverrides::learndash_get_groups_users( $group_id );


}

function get_group_leaders(){
  #  $group_leaders   = LearndashFunctionOverrides::learndash_get_groups_administrators( $group_id );


}

function get_owned_sub_groups(){

  global $wpdb;
  $user = wp_get_current_user();
  $user_id = $user->ID;

 $group_ids = $wpdb->get_col( $wpdb->prepare( "SELECT meta_value FROM $wpdb->usermeta WHERE meta_key LIKE %s AND user_id = %d", 'learndash_group_leaders_%%', $user_id ) );
 $owned_groups = [];
 if($group_ids){

    foreach( $group_ids as $group_id){

      $owned_groups[] = [
        'ID'=>$group_id,
        'title'=>get_the_title($group_id)
      ];

    }
 }
 return $owned_groups;
}
function get_groups($parents_only = false){

  $user = wp_get_current_user();

   $posts  = get_posts( [ 'post_type' => 'groups' ,'post_parent'=>0,'posts_per_page'=> '-1', 'orderby'=> 'title', 'order' => 'ASC'] );
  
   if($parents_only == false){
   foreach($posts as $id => $post){
    if(Users\has_access_to_group($user->ID,$post->ID)){
            $posts[$id]->children = get_group_children($post->ID);
            $posts[$id]->modules = Modules\get_group_modules($post->ID);
      }else{

        unset($posts[ $id]);
      }

   }
    }
    $posts = array_values($posts);
   return $posts;
}