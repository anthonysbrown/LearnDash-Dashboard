<?php

namespace irisDashboard\DashboardAjax;

use irisDashboard\Groups;
use irisDashboard\Users;
use irisDashboard\Modules;
use irisDashboard\Email;
use irisDashboard\Export;
use irisDashboard\Functions;
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
function get_groups(){

    $groups = Groups\get_groups();
    

}


function send_email_form(){
    check_ajax_referer('ajax-nonce-send-email', 'nonce');

    Email\email_users($_REQUEST);
   
    die();

}

function get_group_users(){
  
    $group_id = intval($_REQUEST['group_id']);
    $data = [];
    $group_users = Users\learndash_get_groups_users( $group_id );
    $individualized_modules = get_post_meta($group_id ,'individualized_modules',true);
    if($individualized_modules == ''){
        $individualized_modules = 0;
    }
    $data['individualized_modules'] = $individualized_modules;
    $data['users'] = $group_users['users'];
    $data['search'] = $group_users['search'];
    
    $data['pagination'] = $group_users['pagination'];
    $data['group_modules'] = Modules\get_group_modules($group_id);
    echo json_encode($data);
    die();

}
function get_group_children(){

    check_ajax_referer('ajax-nonce', 'nonce');
    $post_id = intval($_REQUEST['post_id']);

    if( $post_id == 0){
        $groups = Groups\get_groups();
    }else{
        $groups = Groups\get_group_children($post_id);
    }   

    echo json_encode($groups);
  
    die();
}

function modules(){

    
}

function export(){

  
    Export\data_to_csv($_POST);

    die();
}

function get_user_answers(){

   echo json_encode(Users\get_user_quiz_questions_and_answers($_POST['quiz_id'], $_POST['user_id'], $_POST['ref_id']));
   die();

}



function common_incorrect_answers() {
    if (!isset($_POST['quiz_id'])) {
        wp_send_json_error('Missing parameters');
        return;
    }

    $module_id = intval($_POST['quiz_id']);
    global $wpdb;
   
    $global_quizzes = learndash_course_get_steps_by_type($module_id, 'sfwd-quiz');

    $quiz_id = 0;
    foreach($global_quizzes as $quiz){
        $title =  get_the_title($quiz );
       
             if(strpos($title,'Posttest') !== false){
             
               $quiz_id = $quiz;
             
         
             }
         }
      
  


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

     
    $formatted_results = [];
foreach($quiz_answers as $question_id => $answers){

         // Query to get the most common incorrect answers
         $query = $wpdb->prepare("
         SELECT question_id, answer_data,question_post_id, COUNT(*) as count
         FROM {$wpdb->prefix}learndash_pro_quiz_statistic
         WHERE question_id = %d AND correct_count = 0
         GROUP BY question_id, answer_data
         ORDER BY count DESC
         LIMIT 3
     ",  $question_id );
 
    

     $results = $wpdb->get_results($query);
    

     foreach($results as $common){

            
           

            $answer_data = json_decode($common->answer_data);
            $answer_key = 0;
            foreach($answer_data as $k=>$data){
                if($data == 1){

                    $answer_key = $k;

                }
            }

            $correct_answer = '';
            foreach($quiz_answers[$question_id] as $k=>$data){
                if($data->isCorrect()){

                    $correct_answer = $data->getAnswer();

                }
            }
           

            $formatted_results[$question_id][] = [
                'answer' => $common->answer_data,
                'count' => $common->count,
                'correct_answer' => $correct_answer,
                'given_answer' => $quiz_answers[$question_id][$answer_key]->getAnswer(),
                'question_title' => get_the_title($common->question_post_id),
            ];

     }

 

}




    wp_send_json_success($formatted_results);
}

function get_user_profile(){

  $args = [];
  $args['profile']=   Users\get_user_profile(intval($_POST['user_id']));
  $args['module_data'] = Modules\get_user_modules(intval($_POST['user_id']));
  
  $template = Functions\get_template('profile.php', $args);
   
echo $template;
die();

}

add_action('wp_ajax_iris_get_user_profile', 'irisDashboard\DashboardAjax\get_user_profile');
add_action('wp_ajax_iris_get_common_incorrect_answers', 'irisDashboard\DashboardAjax\common_incorrect_answers');


add_action('wp_ajax_iris_get_user_answers', 'irisDashboard\DashboardAjax\get_user_answers');
add_action('wp_ajax_iris_send_email_form', 'irisDashboard\DashboardAjax\send_email_form');
add_action('wp_ajax_iris_dashboard_get_sub_groups', 'irisDashboard\DashboardAjax\get_group_children');
add_action('wp_ajax_iris_dashboard_get_group_users', 'irisDashboard\DashboardAjax\get_group_users');
add_action('wp_ajax_iris_dashboard_export', 'irisDashboard\DashboardAjax\export' , 9999);


