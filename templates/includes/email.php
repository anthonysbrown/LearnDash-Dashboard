<div class="modal"  id="email-modal" style="display:none">
<div class="modal-dialog modal-dialog-centered">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h1 class="modal-title fs-5">Email Users</h1>
      
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
   
      <div class="modal-body"><div class="id-modal-content">

      <div class="email-modal-message"></div>
      <form class="id-email-form">
        <?php wp_nonce_field( 'ajax-nonce-send-email' ); ?>
        <input type="hidden" name="action" value="iris_send_email_form">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email addresses</label>
    <div><textarea value="" name="emails" data-role="tagsinput" id="email-users-field" ></textarea></div>
 
  </div>
  <div class="mb-3">
    <label for="email-subject" class="form-label"></label>Subject</label>
    <input type="text" class="form-control" id="email-subject" aria-describedby="subjectHelp" name="subject">

  </div>
  <div class="mb-3">
  <?php
        $content = '';
        $editor_id = 'email-content';
        $settings =   array(
            'wpautop' => true,
            'media_buttons' =>false,
            'textarea_name' => $editor_id, 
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



     
      </div></div>
   
    </div>
  </div>
</div>
</div>
