<?php
    namespace irisDashboard\Email;

    use IrisDashboard\Functions;

    function email_users($request){

        global $current_user;
  
        if($request['emails'] == ''){

            $error = new \WP_Error( '001', 'No emails were added to the form.', 'Add emails to the form to send.' );
            wp_send_json_error( $error );
            die();

        }
        if($request['subject'] == '' || $request['email-content'] == ''){

            $error = new \WP_Error( '002', 'Add subject and content', 'Add subject and content to send email.' );
            wp_send_json_error( $error );
            die();

        }

        $emails = explode(',',$request['emails']);
        
        add_filter('wp_mail_content_type', 'irisDashboard\Functions\set_email_content_type');
       
        $to = 'noreply@local.irisplus.org';
        $subject = sanitize_text_field($request['subject']);
        $message = wpautop($request['email-content']);
        $headers = [];
        foreach( $emails as $email){

            $headers[] = 'Bcc: '.$email;

        }
        $headers[] ='Reply-To: '.$current_user->user_email;
        wp_mail($to, $subject, $message, apply_filters('sp_cdm/mail/headers', $headers, wp_get_current_user() , $to, $subject, $message) );
        remove_filter('wp_mail_content_type', 'irisDashboard\Functions\set_email_content_type');
        $data = [];
        $data['request'] = $request;
        $data['message'] = 'Email sent!';
        wp_send_json_success( array('data' => $data ) , 200);  //Return as array.

    }