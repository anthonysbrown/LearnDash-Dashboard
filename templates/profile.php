<div class="container mt-5">
                <div class="row justify-content-center">
                <h3 class="text-center"><?php echo $args['profile']->first_name; ?> <?php echo $args['profile']->last_name; ?></h3>
                  <div class="col-md-4 text-center">
                    <!-- Profile Picture -->
                
                    <?php 

                    $modules = $args['profile']->modules;
                 
                    foreach($modules as $module){
                        $module_id = $module['ID'];
                        $module_title = $module['title'];
                        $module_status = $module['status'];
                        $module_status_class = 'badge-danger';
                        $module_status_text = 'Not Started';
            
                        if($module_status == 'In Progress'){
                            $module_status_class = 'badge-warning';
                            $completed_lessons = array_sum($module['progress']['lessons']);
                            $total_lessons = count($module['progress']['lessons']);
                            $completion_percentage = ($completed_lessons / $total_lessons) * 100;
                            $module_status_text = 'In Progress <div class="progress" role="progressbar" aria-label="Warning example" aria-valuenow="'.round($completion_percentage).'" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar bg-warning text-dark" style="width:'.round($completion_percentage).'%">' . round($completion_percentage) . '%</div>
</div>';
                        } elseif($module_status == 'Completed'){
                            $module_status_class = 'badge-success';
                            $score = 0;
                       
                            $activity = $module['quizzes']['activity'];
                                
                            $score = $activity['percentage'];
                           
                            $module_status_text = 'Completed <div class="progress" role="progressbar" aria-valuenow="'.$score.'" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar bg-success text-light" style="width:'.$score.'%;">Score '.$score.'%</div></div>';
                        } elseif($module_status == 'Not Started'){
                            $module_status_class = 'badge-info';
                            $module_status_text = 'Not Started <div class="progress" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar bg-info text-dark" style="width:0%;">0%</div></div>';
                        }

                     
                      ?>

<div class="card m-2">
                        <div class="card-body">
                          <h5 class="card-title"><?php echo $module_title; ?></h5>      
                            <div ><?php echo $module_status_text;  ?></div>
                          </div></div>
                      
                          <?php 
                    }
                    ?>
                                    
                </div>
            
                  <div class="col-md-6">
                    <div class="card m-2">
                      <div class="card-body">
                        <h5 class="card-title">Email <?php echo $args['profile']->first_name; ?></h5>
                        <div class="email-modal-message"></div>
                        <form class="id-individual-email-form">
        <?php wp_nonce_field( 'ajax-nonce-send-email' ); ?>
        <input type="hidden" name="action" value="iris_send_email_form">
  <div class="mb-3">
  
    <div><input type="hidden" value="<?php echo $args['profile']->email; ?>" name="emails" data-role="tagsinput" id="email-users-field" ></in></div>
 
  </div>
  <div class="mb-3">
    <label for="email-subject" class="form-label"></label>Subject</label>
    <input type="text" class="form-control" id="email-subject" aria-describedby="subjectHelp" name="subject">

  </div>
  <div class="mb-3">
  <?php
        $content = '';
        $editor_id = 'email-content-single';
        $settings =   array(
            'wpautop' => true,
            'media_buttons' =>false,
            'textarea_name' => 'email-content',
            'textarea_rows' =>get_option('default_post_edit_rows', 10), 
            'tabindex' => '',
            'editor_css' => '', 
            'editor_class' => '',
            'teeny' => true,
            'dfw' => true,
            'tinymce' => true,
            'quicktags' => false 
            );
        wp_editor( $content, $editor_id, $settings); ?>
 
  </div><div class="d-grid gap-2 d-md-flex justify-content-md-end">


  <button type="submit" class="btn btn-primary email-form-submit">Submit</button></div>
</form>




                      </div>
                    </div>
                  </div>
                </div>
              </div>