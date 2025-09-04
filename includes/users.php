<?php

namespace irisDashboard\Users;

use GlobIterator;
use irisDashboard\Modules;

function get_ld_transient( $transient ) {

    return get_transient( $transient );
}
function set_ld_transient( $transient, $data ) {

    set_transient( $transient, $data, MINUTE_IN_SECONDS );
}


function get_user_groups($user_id){
    

   $groups =  learndash_get_users_group_ids( $user_id );
    $user_groups = [];
   foreach($groups as $group_id){

    $user_groups[] = get_the_title($group_id);

   }

   return  $user_groups;

}
function get_all_users_of_all_groups() {
    $group_leader_groups = learndash_get_administrators_group_ids( get_current_user_id(), true );
    if ( empty( $group_leader_groups ) ) {
        return array();
    }
    $all_users         = array();
    $group_association = array();
    foreach ( $group_leader_groups as $group_id ) {
        $group_u =  learndash_get_groups_users( absint( $group_id ), true );
        $group_users =  $group_u['users'];
        if ( empty( $group_users ) ) {
            $group_association[ $group_id ] = array();
            continue;
        }
        foreach ( $group_users as $u ) {
            $group_association[ $u->ID ]['groups'][ $group_id ] = get_the_title( $group_id );
        }
        $all_users = array_merge( $group_users, $all_users );
    }
 
  
   
    return $all_users;
    # $group_association = $group_association;
    #$group_user_ids    = array_unique( array_column( $all_users, 'ID' ), SORT_NUMERIC );
}


function learndash_get_administrators_group_ids( $user_id = 0 ) {

    // Get current user id if not set.
    if ( empty( $user_id ) ) {
        $user_id = get_current_user_id();
        // Bail if the current user is not able to be determined.
        if ( empty( $user_id ) ) {
            return array();
        }
    }

    // Return all groups if admin user.
    if ( learndash_is_admin_user( $user_id ) ) {
        $group_ids = get_posts(
            array(
                'post_type'      => learndash_get_post_type_slug( 'group' ),
                'posts_per_page' => 99999,
                'fields'         => 'ids',
            )
        );

        return ! empty( $group_ids ) ? $group_ids : array();
    }

    // Query for group IDs by leaders meta key.
    global $wpdb;
    $group_ids = $wpdb->get_col( $wpdb->prepare( "SELECT meta_value FROM $wpdb->usermeta WHERE meta_key LIKE %s AND user_id = %d", 'learndash_group_leaders_%%', $user_id ) );
    $group_ids = ! empty( $group_ids ) ? array_unique( $group_ids, SORT_NUMERIC ) : array();

    // If hierarchical groups are enabled, get all child groups.
    if ( learndash_is_groups_hierarchical_enabled() ) {
        $all_children = get_all_learndash_group_child_posts_ids();
        if ( ! empty( $all_children ) ) {
            foreach ( $group_ids as $group_id ) {
                $children_ids = learndash_get_group_children_ids( $group_id, $all_children );
                if ( ! empty( $children_ids ) ) {
                    $group_ids = array_merge( $group_ids, $children_ids );
                }
            }
            $group_ids = array_unique( $group_ids, SORT_NUMERIC );
        }
    }

    return $group_ids;
}

function learndash_get_group_children_ids( $group_id, $all_children = null ) {

    $group_id = absint( $group_id );
    if ( empty( $group_id ) ) {
        return array();
    }

    if ( is_null( $all_children ) ) {
        $all_children = get_all_learndash_group_child_posts_ids();
    }

    if ( empty( $all_children ) ) {
        return array();
    }

    $children = array();
    foreach ( $all_children as $child ) {
        if ( $child->post_parent === $group_id ) {
            $children[] = $child->ID;
            $children2  = learndash_get_group_children_ids( $child->ID, $all_children );
            if ( ! empty( $children2 ) ) {
                $children = array_merge( $children, $children2 );
            }
        }
    }

    return ! empty( $children ) ? array_unique( $children, SORT_NUMERIC ) : array();
}
function get_all_learndash_group_child_posts_ids() {

    static $all_children = null;
    if ( is_null( $all_children ) ) {
        $children_query = new \WP_Query(
            array(
                'post_type'           => 'groups',
                'post_parent__not_in' => array( 0 ), // Only retrieve child posts
                'posts_per_page'      => 99999,
                'fields'              => 'id=>parent', // Retrieve only ID and post_parent
            )
        );
        $all_children   = $children_query->have_posts() ? $children_query->posts : array();
        wp_reset_postdata();
    }

    return $all_children;
}

function get_user_quiz_score($user_id, $quiz_id, $course_id) {
    // Get all attempts the user made for the quiz
    $quiz_attempts = learndash_get_user_quiz_attempts($user_id, $quiz_id);
    print_r($quiz_attempts);
    // Check if the user has any quiz attempts
    if (!empty($quiz_attempts)) {
        // Get the last (most recent) attempt
        $last_attempt = end($quiz_attempts);
        
        // Return the user's score from the last attempt
        return $last_attempt->score;  // User's points for the quiz
    }
    
    // If no quiz attempts found, return 0
    return 0;
}



function get_highest_test_score($user_id,$quiz){

    $attempts = learndash_get_user_quiz_attempts($user_id,  $quiz);
    $activity_object = [];
    if($attempts){
       
 
        foreach($attempts as $activity){              
           
            $activity_object[] = learndash_get_activity_meta_fields(  $activity->activity_id );
            
        }
    
    }

    $highest_percentage = $activity_object[0]; // Initialize with the first item

    foreach ($activity_object as $activity) {
        if (isset($activity['percentage']) && $activity['percentage'] > $highest_percentage['percentage']) {
            $highest_percentage = $activity; // Update the entire activity item
        }
    }

    return $highest_percentage;

}
function get_course_quiz_stats($user_id, $course_id) {

    // Check if LearnDash is active
    if (!function_exists('learndash_get_course_lessons_list')) {
        return false;
    }
   $quizzes=  [];

    // Get all quizzes in the course
   
    $global_quizzes = learndash_course_get_steps_by_type($course_id, 'sfwd-quiz');

    foreach($global_quizzes as $quiz){
       $title =  get_the_title($quiz );
      
        if (strpos($title,'Posttest') !== false){
            // $quizzes[$quiz]['title'] = $title;
            // $quizzes[$quiz]['activity'] = get_highest_test_score($user_id,$quiz);
            $quizzes['title'] = $title;
            $quizzes['activity'] = get_highest_test_score($user_id, $quiz);
            break;
        }
    }
    

    return  $quizzes;
}
function get_course_score_percentage($user_id, $course_id) {
   

    // Check if LearnDash is active
    if (!function_exists('learndash_get_course_lessons_list')) {
        return false;
    }
    $total_quizzes  = 0;
    $total_score = 0;
    // Get all quizzes in the course
   

    $global_quizzes = learndash_course_get_steps_by_type($course_id, 'sfwd-quiz');

    foreach($global_quizzes as $quiz){

        $attempts = learndash_get_user_quiz_attempts($user_id,  $quiz);
        
        if( $attempts ){
            $attempts = array_slice($attempts, -1, 1, true);
           
            foreach($attempts as $activity){
                $activity = learndash_get_activity_meta_fields(  $activity->activity_id );
           
                $total_quizzes +=   $activity['count'];
                $total_score +=   $activity['score'];
            }
        
        }
    }
   

    if ($total_quizzes === 0) {
        return 0;
    }

    // Calculate the average score
    $average_score = $total_score / $total_quizzes;

    return round($average_score, 2) * 100; // Round to two decimal places
}

function has_access_to_group($user_id,$group_id){

    if ( current_user_can( 'manage_options' ) ) {
        return true;
    }
    $has_access = get_user_meta($user_id, 'learndash_group_leaders_'. $group_id.'', true);

    if($has_access == $group_id){

        return true;
    }

    return false;
}

// Function to get a user's specific questions and answers for a quiz


// Function to get all options for a question_id
function get_question_options($question_id) {

    if (!class_exists('WpProQuiz_Model_QuestionMapper')) {
        include_once ABSPATH . 'wp-content/plugins/sfwd-lms/includes/lib/wp-pro-quiz/model/WpProQuiz_Model_QuestionMapper.php';
    }
    // Create an instance of the question mapper
    $questionMapper = new \WpProQuiz_Model_QuestionMapper();

    // Fetch the question data
    $question = $questionMapper->fetch($question_id);

    // Initialize an array to hold the options
    $options = [];

    // Loop through the answers and extract the options
    foreach ($question->getAnswers() as $answer) {
        $options[] = [
            'answer' => $answer->getAnswer(),
            'is_correct' => $answer->isCorrect()
        ];
    }

    return $options;
}


function get_user_quiz_questions_and_answers($quiz_id, $user_id,$ref_id) {
  
    global $wpdb;
   
  
  
   $answers  = $wpdb->get_results($wpdb->prepare("SELECT *  FROM " . $wpdb->prefix . "learndash_pro_quiz_statistic where statistic_ref_id = %d", $ref_id), ARRAY_A);
 

   if (!class_exists('WpProQuiz_Model_QuestionMapper')) {
    include_once ABSPATH . 'wp-content/plugins/sfwd-lms/includes/lib/wp-pro-quiz/model/WpProQuiz_Model_QuestionMapper.php';
}
// Create an instance of the question mapper
$questionMapper = new \WpProQuiz_Model_QuestionMapper();
   $question_ids   = learndash_get_quiz_questions( $quiz_id );
    $quiz_answers = [];
   if ( ! empty( $question_ids ) ) {
    foreach ( $question_ids as $question_id ) {
        $quiz_answers[$question_id] = $questionMapper->fetch( $question_id )->getAnswerData();
      

    }
}

    $quiz_results = [];
    foreach( $answers as $key=>$answer){

        $quiz_results[ $key] = ['title'=>get_the_title($answer['question_post_id']),
                            'question_id'=>$answer['question_id'],
                            'question_post_id'=>$answer['question_post_id'],                              
                            'question_time'=>$answer['question_time'],
                            'answer_data'=>json_decode($answer['answer_data'])
            ];

        
          
            $answer_data = json_decode($answer['answer_data']);
            $answer_key = 0;
            foreach($answer_data as $k=>$data){
                if($data == 1){

                    $answer_key = $k;

                }
            }

            $correct_answer = '';
            foreach($quiz_answers[$answer['question_id']] as $k=>$data){
                if($data->isCorrect()){

                    $correct_answer = $data->getAnswer();

                }
            }
            $quiz_results[ $key]['correct_answer'] = $correct_answer;
            $quiz_results[ $key]['answer'] = $quiz_answers[$answer['question_id']][$answer_key]->getAnswer();

            if($answer['correct_count'] == 1){
                $quiz_results[ $key]['correct'] = 1;
            }else{
                $quiz_results[ $key]['correct'] = 0;
            }
            

                         


    }
    
    return $quiz_results;
}
function learndash_get_groups_users( $group_id = 0, $bypass_transient = false, $args = array() ) {
    $group_id = absint( $group_id );
    // Bail early if group id is not set
    if ( 0 === $group_id || empty( $group_id ) || is_null( $group_id ) ) {
        return array();
    }
    //delete  FROM `wp_options`  where option_name like '%iris_dashboard_group_users%'
    $transient = get_transient('iris_dashboard_group_users_'.$group_id.'');
    // check if there's transient data available
    $transient = false;
   if ( false !== $transient ) {
      return  $transient ;
   }
    $user_query_args = array(
        'fields'     => array( 'ID', 'user_email', 'display_name' ),
        'orderby'    => 'display_name',
        'order'      => 'ASC',
        'posts_per_page'=>-1,
        'meta_query' => array(
            array(
                'key'     => 'learndash_group_users_' . intval( $group_id ),
                'compare' => 'EXISTS',
            ),
        ),
    );


/*

    $args = array(
        'meta_query' => array(
            'relation' => 'OR',
                array(
                    'key'     => 'country',
                    'value'   => 'Israel',
                     'compare' => '='
                ),
                array(
                    'key'     => 'age',
                    'value'   => array( 20, 30 ),
                    'type'    => 'numeric',
                    'compare' => 'BETWEEN'
                )
        )
     );

     if ( ! empty( $args ) && isset( $args['first_name'] ) && ! empty( $args['search'] ) ) {

     }

     */

     
    $offset= 0;
    $number  = 9999999;

    if ( ! empty( $args ) && isset( $args['offset'] ) && ! empty( $args['offset'] ) ) {
        $user_query_args['offset']         = $args['offset'] ;
       
    }else{

        $user_query_args['offset']  = 0;
    }
    if ( ! empty( $args ) && isset( $args['number'] ) && ! empty( $args['number'] ) ) {
        $user_query_args['number']         = $args['number'] ;
       
    }else{

        $user_query_args['number']   = 999999999;
    }
    if ( ! empty( $args ) && isset( $args['page'] ) && ! empty( $args['page'] ) ) {
        $page   = $args['page'] ;
       
    }else{

       $page = 1;
    }
    if ( ! empty( $args ) && isset( $args['search'] ) && ! empty( $args['search'] ) ) {
        $user_query_args['search']         = '*' . $args['search'] . '*';
        $user_query_args['search_columns'] = array( 'ID', 'user_email', 'user_login', 'user_nicename' );
    }

    if ( ! empty( $args ) && isset( $args['orderby'] ) && ! empty( $args['orderby'] ) ) {
        $user_query_args['orderby'] = $args['orderby'];
    }

    if ( ! empty( $args ) && isset( $args['order'] ) && ! empty( $args['order'] ) ) {
        $user_query_args['order'] = $args['order'];
    }

    $user_query = new \WP_User_Query( $user_query_args );
 


     if ( ! empty( $user_query->get_results() ) ) {
        $results = $user_query->get_results();
    } else {
        $results = array();
    }
    $search = [];
    $search['total_users'] =  $user_query->total_users();
    $search['search'] = $user_query_args;
    
    foreach($results as $k=>$user){

        $modules =  Modules\get_user_modules($user->ID);
        if($modules ){

                foreach($modules as $i =>$module){

                    $modules[$i] = ['ID'=>$module, 
                                    'title'=>get_the_title($module),
                                    'status'=>learndash_course_status( $module, $user->ID ),
                                    'quiz'=>get_course_quiz_stats(  $user->ID,$module ),
                                    //'score_percent'=> get_course_score_percentage( $user->ID,$module ),
                                    'course_completed_date'=>get_user_meta($user->ID,'course_completed_'.$module.'',true),
                                    //'progress'=> learndash_user_get_course_progress( $user->ID,$module ),
                                    'time_spent'=> learndash_get_user_course_attempts_time_spent( $user->ID,$module ),

                                    'settings'=> ['ID'=>$module,'fast_finishers'=> get_field('fast_finishers',$module)]                          
                                ];
                }
        }
        $results[$k]->first_name = get_user_meta($user->ID,'first_name',true);
        $results[$k]->last_name = get_user_meta($user->ID,'last_name',true);

        
        $results[$k]->modules =  $modules ;
        $results[$k]->total_points= learndash_get_user_course_points( $user->ID );
        $results[$k]->stats = learndash_get_user_stats($user->ID);
      
    }



    $total_users = $search['total_users'];  
    $total_pages=ceil($total_users/ $user_query_args['number']);
   

    $pagination = paginate_links(array(  
          'base' => '#%#%',  
          'format' => '?paged=%#%',  
          'current' => $page,  
          'total' => $total_pages,  
          'prev_text' => 'Previous',  
          'next_text' => 'Next',
          'type'     => 'list',
        )); 
   
    $object = ['users'=>$results, 'search'=>$search,'pagination'=>$pagination];
    
    set_transient( 'iris_dashboard_group_users_'.$group_id.'',$object,HOUR_IN_SECONDS );
    return  $object;
}




function get_user_profile($user_id){

    $user = get_user_by('ID', $user_id);
    $obj =  new \stdClass(); 
    $modules =  Modules\get_user_modules($user_id);
    if($modules ){

        foreach($modules as $i =>$module){

            $modules[$i] = ['ID'=>$module, 
                            'title'=>get_the_title($module),
                            'status'=>learndash_course_status( $module, $user_id ),
                            'quizzes'=>get_course_quiz_stats(  $user_id,$module ),
                            'score_percent'=> get_course_score_percentage( $user_id,$module ),
                            'course_completed_date'=>get_user_meta($user_id,'course_completed_'.$module.'',true),
                            'progress'=> learndash_user_get_course_progress( $user_id,$module ),
                            'time_spent'=> learndash_get_user_course_attempts_time_spent( $user_id,$module ),
                            'settings'=> ['ID'=>$module,'fast_finishers'=> get_field('fast_finishers',$module)]                          
                        ];
        }
    }
    $obj->first_name = get_user_meta($user_id,'first_name',true);
    $obj->last_name = get_user_meta($user_id,'last_name',true);
    $obj->bio = get_user_meta($user_id,'description',true);
    $obj->avatar = get_avatar_url($user_id);
    $obj->email = $user->user_email;
    $obj->user = $user;
    $obj->modules =  $modules ;
    $obj->total_points= learndash_get_user_course_points( $user_id );
    $obj->stats = learndash_get_user_stats($user_id);
    return $obj;



}