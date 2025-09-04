<?php
use irisDashboard\Functions;

if(count($groups) >0 || count($owned_groups)>0){
?>




<div class="row">
<div class="col-sm-3">

<?php
echo Functions\get_template('includes/filters.php', $args);;
?> 

</div>
  <div class="col-sm-9">
 

  <?php
echo Functions\get_template('includes/top-nav.php', $args);;
?> 
<div class="py-3 id-school-heading">
  <h2></h2>
  <div class="user-progress">
    <div class="module-status not-started">
      <i></i> Not Started
    </div>
    <div class="module-status in-progress">
      <i></i> In Progress
    </div>
    <div class="module-status completed">
      <i></i> Completed
    </div>
  </div>
</div>






<table class="table table-striped id-table" id="iris-dashboard-table" class="id-load-groups" >
  <tbody class="iris-dashboard-group-users"></tbody>
</table>





<table class="table table-striped id-table" id="iris-dashboard-modules-table" class="id-load-modules" style="display:none" >
  <thead>
    <tr>
   
      <th scope="col">Module</th>
 
    </tr>
  </thead>
  <tbody class="iris-dashboard-group-modules">
    

  </tbody>
</table>


<div class="row">
  <div id="group_pagination" class="justify-content-end"></div>

</div>
</div>
</div>


<script type="text/javascript">
  jQuery(function($) {
   irisDashboardLoadUsers($("#iris-dashboard-sub-group-dropdown option:first-child").val());
  });
</script>

<?php }else{ ?>

  <div class="alert alert-warning" role="alert">
 You do not have access to this service, if you feel like this is an error please contact IRIS.
</div>
<?php } ?>


<div class="modal fade"  id="id-modal" style="display:none">
<div class="modal-dialog modal-dialog  modal-xl">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h1 class="modal-title fs-5"></h1>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
      <div class="modal-body"><div class="id-modal-content id-generic-modal"></div></div>
      <div class="modal-footer"> <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>
</div>

<?php
echo Functions\get_template('includes/email.php', $args);
echo Functions\get_template('includes/results-by-teachers.hbs', $args);
