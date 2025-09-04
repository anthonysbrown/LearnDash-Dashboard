jQuery(function($) {

    
    $("#iris-dashboard-sub-group-dropdown").change(function() {   
        jQuery('.id-school-heading h2').text('');
        irisDashboardLoadUsers($(this).val())
    });

    function applyModuleStatus(){



    }

 
    function applyNameFilter() {
        let searchTerm = $(".id-search-name").val().toLowerCase();
       
        // Apply name filter (separate from other filters)
        $("#iris-dashboard-table .id-data-row").each(function() {
            let dataItem = $(this);
            let name = dataItem.attr('data-name').toLowerCase();

            if (searchTerm && !name.includes(searchTerm)) {
                dataItem.hide(); // Hide if name doesn't match
                dataItem.attr('data-visible',0);
            } else {
                dataItem.attr('data-visible',1);
                dataItem.show(); // Show if name matches or search is empty
            }
        });
    }

    function applyStatusAndModuleFilters() {
        let checkedStatuses = $(".id-filter-status:checked").map(function() {
            return $(this).val();
        }).get();

        let selectedModuleFilters = $('.id-filter-module:checked').map(function() {
            return $(this).val();
        }).get();

        // Apply status filter (independent of name search)
        if (checkedStatuses.length > 0) {
            $("#iris-dashboard-table .id-data-row").each(function() {
                let dataItem = $(this);
                let showItem = false;

                // Check if any of the statuses match the row's data attributes
                $.each(checkedStatuses, function(index, filter) {
                    if (dataItem.attr(filter) > 0) {
                        showItem = true;
                    }
                });

                // Show/hide based on status match
                if (showItem) {
                    dataItem.show();
                    
                } else {
                    dataItem.hide();
                }
            });
        } else {
            // If no status filter is selected, show all rows (for this filter)
            $("#iris-dashboard-table .id-data-row").show();
            $("#iris-dashboard-table .id-data-row").attr('data-visible',1);
        }

        // Apply module filters for modules within visible rows
        $(".id-dashboard-module-item").each(function() {
            const moduleItem = $(this);
            const moduleId = moduleItem.attr('data-module-id');
            const moduleStatus = 'data-' + moduleItem.attr('data-module-status').replace(/\s+/g, '-').toLowerCase();

            const isModuleMatch = selectedModuleFilters.length === 0 || selectedModuleFilters.includes(moduleId);
            const isStatusMatch = checkedStatuses.length === 0 || checkedStatuses.includes(moduleStatus);

            if (isModuleMatch && isStatusMatch) {
                moduleItem.show();
                moduleItem.addClass('show-module-item');
                moduleItem.removeClass('hidden-module-item');
            } else {
                moduleItem.hide();
                moduleItem.addClass('hidden-module-item');
                moduleItem.removeClass('show-module-item');
            }
        });

        $(".id-dashboard-module-list-item").each(function() {
            const moduleItem = $(this);
          


            //const moduleId = moduleItem.attr('data-module-id');
            const moduleStatus = 'data-' + moduleItem.attr('data-module-status').replace(/\s+/g, '-').toLowerCase();

            //const isModuleMatch = selectedModuleFilters.length === 0 || selectedModuleFilters.includes(moduleId);
            const isStatusMatch = checkedStatuses.length === 0 || checkedStatuses.includes(moduleStatus);

            if ( isStatusMatch) {
                moduleItem.show();
                moduleItem.addClass('show-module-item');
                moduleItem.removeClass('hidden-module-item');
            } else {
                moduleItem.hide();
                moduleItem.addClass('hidden-module-item');
                moduleItem.removeClass('show-module-item');
            }
        });
        $(".module-table-list-item").each(function() {
            const moduleItem = $(this);
       


            const moduleId = moduleItem.attr('data-module-id');
            
            const isModuleMatch = selectedModuleFilters.length === 0 || selectedModuleFilters.includes(moduleId);
           
            if ( isModuleMatch) {
                moduleItem.show();
                moduleItem.addClass('show-module-item');
                moduleItem.removeClass('hidden-module-item');
            } else {
                moduleItem.hide();
                moduleItem.addClass('hidden-module-item');
                moduleItem.removeClass('show-module-item');
            }
        });
        

        // Handle visibility of parent items based on module visibility
        $(".user-modules-item ol").each(function() {
            const allModules = $(this);
            let hasVisibleModules = false;

            allModules.find("li").each(function() {
                const moduleItem = $(this);
                if (moduleItem.hasClass('show-module-item')) {
                    hasVisibleModules = true;
                }
            });

            if (hasVisibleModules) {
                allModules.closest('tr').prev().show().attr('data-visible',1);
                allModules.closest('tr').show().attr('data-visible',1);
            } else {
                allModules.closest('tr').prev().hide().attr('data-visible',0);
                allModules.closest('tr').hide().attr('data-visible',0);
            }
        });

        $('a.expand-group-data:first-child').click();
    }

    // Trigger name search filter when the input changes
    $(".id-search-name").on('keyup', function() {
        applyNameFilter();
    });

    //table type

    $('.id-sort-by').on('click',function(){

        const type = $(this).attr('data-type');

        if(type == 'teacher'){
        $("#iris-dashboard-table").show();
        $("#iris-dashboard-modules-table").hide();
        } else if(type == 'module'){
        
        $("#iris-dashboard-table").hide();
        $("#iris-dashboard-modules-table").show();
            
        }
        $(".dropdown-toggle").dropdown('toggle');
        return false;

    });
    // Trigger status and module filters when any checkbox is clicked
    $(".id-filter-status").on('click', function() {
        applyStatusAndModuleFilters();
    });

    $(document).on('click', '.id-filter-module', function() {
        applyStatusAndModuleFilters();
    });

    
    $(document).on("click", ".id-quiz-overall-stats", function() {
        const moduleId = $(this).attr('data-id');
    
        $.ajax({
            type: "POST",
            url: iris.ajaxurl,
            data: {
                'action': 'iris_get_common_incorrect_answers',
                'quiz_id': moduleId
            },
            cache: false,
            success: function(response) {
                $('#id-modal').modal('show');
                $(".id-generic-modal").html(`
                    <div class="container text-left">
                        <h2 class="text-center">Most Common Incorrect Answers</h2>
                        <ul class="list-group id-incorrect-answers-display"></ul>
                    </div>
                `);
    
                if (response.success) {
                    $.each(response.data, function(questionId, answers) {
                        let questionHtml = `<li class="list-group-item">
                            <h4>${answers[0].question_title}</h4>
                            <ul class="list-group">`;
    
                        $.each(answers, function(j, answer) {
                            questionHtml += `<li class="list-group-item list-group-item-info">
                                <strong style="color:green">Correct Answer:</strong> ${answer.correct_answer}<br>
                                <strong style="color:red">Given Answer:</strong> ${answer.given_answer}<br>                                
                                <strong>Total amount of answers:</strong> ${answer.count}
                            </li>`;
                        });
    
                        questionHtml += `</ul></li>`;
                        $(".id-incorrect-answers-display").append(questionHtml);
                    });
                } else {
                    console.log('Error:', response.data);
                }
            }
        });
    
        return false;
    });

    $(document).on("click", ".id-test-results", function(){

        $(".id-test-results-display").empty();

        $.ajax({
            type: "POST",
            url: iris.ajaxurl,
            data: {
                'action': 'iris_get_user_answers', 
                'ref_id': $(this).attr('data-ref-id'),
                'quiz_id': $(this).attr('data-id'), 
                'user_id': $(this).attr('data-user-id')
            },
            cache: false,			
            success: function(msg){

                $('#id-modal').modal('show');
                $(".id-generic-modal").html(`<div class="container text-left  ">
                    <h2 class="text-center">Test Results</h2>
                    <ul class="list-group id-test-results-display">
                    </ul>
                      </div>`);
                console.log((msg));
                
                const response = $.parseJSON(msg);
                $.each(response, function(i, item) {
                    let correct = 'list-group-item-success'
                    let correct_icon = '<i class="bi bi-check-circle-fill"></i>';
                    let correct_answer ='';
                    if(item.correct == 0){

                        correct = 'list-group-item-danger';
                        correct_icon = '<i class="bi bi-x-circle-fill"></i>';
                       correct_answer = '<br><b>Correct Answer:</b> '+item.correct_answer;
                    }
                 $(".id-test-results-display").append('<li class="list-group-item '+correct +'">'+correct_icon +' '+item.title+'<br><b>Answer:</b> '+item.answer+' '+correct_answer+'</li>');

                });

             
                
            }

          });

      

            return false;

    });

    $(".id-insights").on('click', function() {

        $('#id-modal').modal('show');
        $(".id-generic-modal").html(`<div class="container text-center">
  <div class="row">
    <div class="col-6">
     <h3>School Percentages</h3>
     <div id="id-percentage-done" style="height: 370px; width: 100%;"></div>
    </div>
    <div class="col-6">
     <h3>Time Spent vs Score</h3>
     <div id="id-modules-time-spent" style="; width: 100%;"></div>
    </div>
   
  </div>
  <div class="row">
<div class="col-12" style="margin-top:20px">
 <h3>Module Rankings</h3>
 <div id="id-modules-done" style="; width: 100%;"></div>
</div>
 <div class="col-12" style="margin-top:20px" class="p-3 ">
 <h3>Common incorrect questions</h3>
           
            <select id="id-common-incorrect-select">
             
            </select>
        </div>
        <div id="id-common-incorrect-display" class="p-3 text-left" style="text-align:left">
            <!-- Common incorrect answers will be displayed here -->
        </div>
  </div>
</div>`);

$( ".id-available-modules" ).each(function( index ) {
    $( "#id-common-incorrect-select" ).append('<option value="'+$(this).attr('data-id')+'">'+$(this).text()+'</option>');
  });

  irisLoadCommonIncorrectAnswers( $('#id-common-incorrect-select').val()); 

// Collect the elements with the data-module-status attribute
const moduleElements = document.querySelectorAll('[data-module-status]');

// Count the occurrences of each status
const statusCounts = Array.from(moduleElements).reduce((counts, element) => {
    const status = element.getAttribute('data-module-status');
    counts[status] = (counts[status] || 0) + 1;
    return counts;
}, {});

// Calculate the total number of modules
const totalModules = moduleElements.length;


const notStartedPercentage = Math.round((statusCounts["Not Started"] / totalModules) * 100) || 0;
const inProgressPercentage = Math.round((statusCounts["In Progress"] / totalModules) * 100) || 0;
const completedPercentage = Math.round((statusCounts["Completed"] / totalModules) * 100) || 0;

// Update the dataPoints array with the calculated percentages
const dataPoints = [
    { y: notStartedPercentage, label: "Not Started" },
    { y: inProgressPercentage, label: "In Progress" },
    { y: completedPercentage, label: "Completed" },
];

// Create the chart
var chart = new CanvasJS.Chart("id-percentage-done", {
    theme: "light2", // "light1", "light2", "dark1", "dark2"
    exportEnabled:false,
    animationEnabled: true,
    data: [{
        type: "pie",
        startAngle: 25,
        toolTipContent: "<b>{label}</b>: {y}%",
        showInLegend: "true",
        legendText: "{label}",
        indexLabelFontSize: 16,
        indexLabel: "{label} - {y}%",
        dataPoints: dataPoints
    }]
});
chart.render();





// Collect the elements with the group-module-item class
const moduleStatusElements = document.querySelectorAll('.group-module-item');

// Count the occurrences of each status for each module
const moduleStatusCounts = Array.from(moduleStatusElements).reduce((counts, element) => {
    const moduleId = element.getAttribute('data-module-id');
    const status = element.getAttribute('data-module-status');
    if (!counts[moduleId]) {
        counts[moduleId] = { "Not Started": 0, "In Progress": 0, "Completed": 0, total: 0 };
    }
    counts[moduleId][status] = (counts[moduleId][status] || 0) + 1;
    counts[moduleId].total += 1;
    return counts;
}, {});

// Log the counts to debug
console.log('Module Status Counts:', moduleStatusCounts);

// Calculate the percentages for each module
const modulePercentages = {};
for (const moduleId in moduleStatusCounts) {
    const counts = moduleStatusCounts[moduleId];
    modulePercentages[moduleId] = {
        notStarted: Math.round((counts["Not Started"] / counts.total) * 100) || 0,
        inProgress: Math.round((counts["In Progress"] / counts.total) * 100) || 0,
        completed: Math.round((counts["Completed"] / counts.total) * 100) || 0
    };
}

// Log the percentages to debug
console.log('Module Percentages:', modulePercentages);

// Update the progress bars with the calculated percentages
$(".id-available-modules").each(function() {
    const moduleId = $(this).attr('data-id');
    const moduleName = $(this).text();
    const percentages = modulePercentages[moduleId] || { notStarted: 0, inProgress: 0, completed: 0 };
    let bg = 'bg-warning';
    if(percentages.completed > 30){

        bg = 'bg-info';
    }
    if(percentages.completed > 60){
        bg = 'bg-success';
    }
    $("#id-modules-done").append(`
        <div class="p-3">
            <div class="progress" role="progressbar" aria-label="Example with label" aria-valuenow="${percentages.completed}" aria-valuemin="0" aria-valuemax="100" style="height: 40px">
                <div class="progress-bar overflow-visible text-dark p-1 ${bg} " style="width: ${percentages.completed}%">
                  <strong>  ${moduleName} - ${percentages.completed}%</strong>
                </div>
            </div>
        </div>
    `);
});


// Collect the elements with the group-module-item class
const moduleTimeElements = document.querySelectorAll('.group-module-item');

// Filter the elements to include only those with a status of "Completed"
const completedModules = Array.from(moduleTimeElements).filter(element => {
    return element.getAttribute('data-module-status') === 'Completed';
});

// Extract the time spent and score for each completed module
const dataTimePoints = completedModules.map(element => {
    const timeSpent = parseFloat(element.getAttribute('data-time-spent'));
    const score = parseFloat(element.getAttribute('data-score'));
    return { x: timeSpent, y: score };
});

// Log the data points to debug
console.log('Data Points:', dataTimePoints);

// Create the chart
var chart = new CanvasJS.Chart("id-modules-time-spent", {
    theme: "light2", // "light1", "light2", "dark1", "dark2"
    exportEnabled: false,
    animationEnabled: true,
    zoomEnabled: true,
   
    axisX: {
        title: "Time Spent (minutes)",
        maximum: 80
        
    },
    axisY: {
        title: "Score (%)",
        maximum: 100
    },
    data: [{
        type: "scatter",
        toolTipContent: "<b>Time Spent:</b> {x} minutes<br/><b>Score:</b> {y}%",
        dataPoints: dataTimePoints
    }]
});
chart.render();



    $(".canvasjs-chart-credit").hide();
        return false;

    });

    $(".id-expand-all").on('click', function() {
        
        const clickedItem = $(this);
       
       
            
            $(".id-data-row").each(function() {
                const row = $(this);
                if($(this).attr('data-visible') == 1){

                    if(clickedItem.attr('data-action') == 'show'){

                        row.next().show();
                        $('.user-modules-item', row.next()).show();
                    }else{

                        row.next().hide();
                        $('.user-modules-item', row.next()).hide();
                    }
                        
                }
            })
            if(clickedItem.attr('data-action') == 'show'){

            clickedItem.attr('data-action', 'collapse');
            clickedItem.html('<i class="bi bi-chevron-bar-contract"></i> Collapse All');
            }else{
                clickedItem.attr('data-action', 'show');
                clickedItem.html('<i class="bi bi-chevron-bar-expand"></i> Expand All');
                
                
            }
            return false;

    });


    

    $(document).on('click','.expand-group-data',function(){      
       
        if($(this).hasClass('expanded')){
           
            $(this).removeClass('expanded');
            $('span',this).removeClass('dashicons-arrow-up-alt2');
            $('span',this).addClass('dashicons-arrow-down-alt2');            
            $('.user-modules-'+ $(this).attr('data-id')).parent().parent().hide();
            $('.user-modules-'+ $(this).attr('data-id')).slideUp('fast');          
           
        }else{

            $(this).addClass('expanded');
            $('span',this).removeClass('dashicons-arrow-down-alt2');
            $('span',this).addClass('dashicons-arrow-up-alt2');
            $('.user-modules-'+ $(this).attr('data-id')).parent().parent().show();
            $('.user-modules-'+ $(this).attr('data-id')).slideDown('fast');
        }
        return false;
    });
  


    //chained selects for groups
    $("#iris-dashboard-group-dropdown").change(function() {         
		var obj = this;   
                  
		$('#iris-dashboard-sub-group-dropdown').empty();
        $('#iris-dashboard-sub-group-dropdown').attr('disabled','disabled');
         $('#iris-dashboard-sub-group-dropdown').append('<option value="'+ obj.value+'">All '+$('option:selected',obj).attr('data-title')+'</option>');
     
         $.post(iris.ajaxurl, {      
			_ajax_nonce: $(obj).attr('data-nonce'), 
			action: "iris_dashboard_get_sub_groups",
            title:  $('option:selected',obj).attr('data-title'),
			post_id: obj.value              
			}, function(data) {            
				
                    const response = $.parseJSON(data);

                  
                    $.each(response, function(i, item) {
                       
                       $('#iris-dashboard-sub-group-dropdown').append('<option value="'+item.ID+'">'+item.post_title+'</option>');
                      
                     
                      
                       if(obj.value == ''){
                           ;
                        if(item.children){

                            $.each(item.children, function(j, child) {
                              $('#iris-dashboard-sub-group-dropdown').append('<option value="'+child.ID+'">— '+child.post_title+'</option>');
                       
                            });

                        }

                       }
                  
                    });
                    $('#iris-dashboard-sub-group-dropdown').attr('disabled',false);
                    irisDashboardLoadUsers(obj.value)

			}
		);
	} );

    //Load users on dashboard

    $(".id-dashboard-email").on('click', function() {
      
        $('#email-modal').modal('show');
        $('.email-modal-message').empty();
       let emails = [];
       $('#email-users-field').tagsinput('removeAll');
        $("#iris-dashboard-table .id-data-row").each(function() {

            if($(this).css('display') != 'none'){

                emails.push($(this).attr('data-email'));
                $('#email-users-field').tagsinput('add',$(this).attr('data-email'));
            }
               

        });
       

   

         return false;
    });
    $(document).on('submit','.id-email-form,.id-individual-email-form',function(){         
        
        const form = $(this);
        $('.email-form-submit').prop('disabled', true);
        $.ajax({
            type: "POST",
            url: iris.ajaxurl,
            data: form.serialize(),
            cache: false,			
            success: function(msg){
                $('.email-form-submit').prop('disabled', false);
                if(msg.success == false){

                    $('.email-modal-message').html('<div class="alert alert-danger" role="alert">'+msg.data[0].message+'</div>');
                    
                }else{

                    $('.email-modal-message').html('<div class="alert alert-success" role="alert">'+msg.data.data.message+'</div>');
                    var ed = tinymce.get('email-content');
                    ed.setContent('');
                    $('#email-subject').val('');
                    $("#email-modal").animate({ scrollTop: 0 }, "slow");
                    
                }
            }

          });


    

   

         return false;
    });   
    $(document).on('click','.id-view-profile',function(){      
        
        $('#id-modal').modal('show');
        $('#id-modal .modal-footer').empty();
        $("#id-modal .modal-title").text('User Profile');
        $('.id-generic-modal').html('<div class="iris-dashboard-loader"></div>');
        
        $.post(iris.ajaxurl, {      
			
			action: "iris_get_user_profile",
            user_id: $(this).attr('data-id')
          
			}, function(obj) { 

               console.log(obj);

               $('.id-generic-modal').html(obj);
               
            });


            
     
        return false;
    });

    $(document).on('change','#id-common-incorrect-select',function(){      
   
       
        irisLoadCommonIncorrectAnswers( $(this).val()); 

    });
    $('#id-individualized-modules').on('click',function(){
        let individualized_modules = jQuery('#id-individualized-modules').is(':checked');

        if(individualized_modules){

            $(".user-module-item").show();

        }else{
            $(".user-module-item").hide();
            
        }

    });
    
    $('.id-dashboard-export').on('click',function(){
       
        $('#id-modal').modal('show');
        $('#id-modal .modal-footer').empty();
        $("#id-modal .modal-title").text('Export');
        $('.id-generic-modal').text('Please wait, generating excel spreadsheet...');
        
        const statusArray = $(".id-filter-status:checked").map(function() {
            return $(this).val();
        }).get(); 
        const moduleArray = $(".id-filter-module:checked").map(function() {
            return $(this).val();
        }).get(); 
        
        $.post(iris.ajaxurl, {      
			
			action: "iris_dashboard_export",
            group_id:$("#iris-dashboard-sub-group-dropdown option:selected").val(),
            group_name: $("#iris-dashboard-sub-group-dropdown option:selected").text(),
            status: statusArray,
            modules: moduleArray,
           
            name: $(".id-search-name").val()
                     
			}, function(obj) { 

                $('.id-generic-modal').html('<div class="justify-content-center">Your document is ready please click below to download</div>');
                $('#id-modal .modal-footer').html('<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><a class="btn btn-primary" href="'+obj.data.file_url+'"><i class="bi bi-filetype-xlsx"></i> Download File</a>');
               
               
            });

        return false;
    });

});

function irisLoadCommonIncorrectAnswers(moduleId) {

    jQuery("#id-common-incorrect-display").html('<div id="iris-dashboard-table-loader" class="iris-dashboard-loader" ></div>');
    jQuery.ajax({
         type: "POST",
         url: iris.ajaxurl,
         data: {
             'action': 'iris_get_common_incorrect_answers',
             'quiz_id': moduleId
         },
         cache: false,
         success: function(response) {
             jQuery("#id-common-incorrect-display").empty();
             if (response.success) {
                 jQuery.each(response.data, function(questionId, answers) {
                     let questionHtml = `<li class="list-group-item">
                         <h4>${answers[0].question_title}</h4>
                         <ul class="list-group">`;
 
                     jQuery.each(answers, function(j, answer) {
                         questionHtml += `<li class="list-group-item list-group-item-info">
                             <strong style="color:green">Correct Answer:</strong> ${answer.correct_answer}<br>
                             <strong style="color:red">Given Answer:</strong> ${answer.given_answer}<br>                                
                             <strong>Total amount of answers:</strong> ${answer.count}
                         </li>`;
                     });
 
                     questionHtml += `</ul></li>`;
                     jQuery("#id-common-incorrect-display").append(questionHtml);
                 });
             } else {
                 console.log('Error:', response.data);
             }
         }
     });
 
 }
function irisDashboardLoader(){

    if (jQuery("#iris-dashboard-table-loader")[0]){
        jQuery("#iris-dashboard-table-loader").remove();
    } else {
        jQuery('#iris-dashboard-modules-table').after('<div id="iris-dashboard-table-loader" class="iris-dashboard-loader" ></div>');
    }

    
}
function resetFilterForm(){

    jQuery('.id-filter-status').prop('checked',false); 
    jQuery('.id-filter-module').prop('checked',false); 

}




function irisDashboardLoadUserModules(response){


    let modules ='';

    let group_modules_ids = response.group_modules.map(item => item.id); // Extract group module IDs for quick lookup
    console.log(group_modules_ids);
    jQuery.each(response.group_modules, function(i, item) {         

    



        let user_modules = '';
        jQuery.each(response.users, function(u, user) {   
        
           let module_status = '';
           let highest_quiz_score = '';
           
            //jQuery.each(user.data.modules, function(k, module) {
            jQuery.each(user.modules, function(k, module) {
               
                module_status = module.status;
                            
               // Initialize highest score to track the best quiz score
               let max_score = 0;

               jQuery.each(module.quizzes, function(j, quiz) {
                   if (module.status == 'Completed') {
                       let quiz_percentage = quiz.activity.percentage;

                       // Check if this quiz score is higher than the current max_score
                       if (quiz_percentage > max_score) {
                           max_score = quiz_percentage;
                           const date = new Date(quiz.activity.started * 1000);
                           highest_quiz_score = '<strong class="iris-dashboard-score">Score: '+max_score + '%</strong>';
                           highest_quiz_score += '<div class="iris-dashboard-score"><strong>Test Started:</strong> ' + date.toLocaleDateString('en-US') + '</div>';
                       }
                   } else {
                       highest_quiz_score = '';
                   }
               });

             });

           
    
             user_modules +='<tr  data-module-status="'+module_status+'"  class="id-dashboard-module-list-item" data-name="'+user.first_name+' '+user.last_name+'" data-email="'+user.user_email+'"><td>'+user.first_name+' '+user.last_name+'</td><td><span class="iris-dashboard-status-' + module_status.split(" ").join("-").toLowerCase() + '">'+module_status+'</span></td><td>'+ highest_quiz_score+'</td>';


          
        });
       
        modules += '<tr class="id-data-row module-table-list-item" data-module-id="'+item.id+'" ><td colspan="3" style="position:relative"><strong>'+item.title+'</strong> <a href="#" class="expand-group-data" data-id="'+item.id+'"><span class="dashicons dashicons-arrow-down-alt2"></span></a></td></tr>';
        modules += '<tr style="display:none"  class="id-data-row  user-modules-item user-modules-'+item.id+'"><td><table class="table table-striped border-0"><tr><td>Teacher Name</td><td>Status</td><td>Score</td></tr><tbody>'+user_modules+'</tbody></table></td></tr>';
      
    });

    jQuery('.iris-dashboard-group-modules').append(modules);
         
}

function irisDashboardloadUsersList(response){

    let group_modules_ids = response.group_modules.map(item => item.id); // Extract group module IDs for quick lookup
    jQuery.each(response.users, function(i, item) {            

        let status_not_started = 0;
        let status_in_progress = 0;
        let status_completed = 0;

        jQuery.each(item.modules, function(k, module) {
             
            if(module.status == 'Completed'){
                status_completed +=1;  
            }
            if(module.status == 'In Progress'){
                status_in_progress +=1;  
            }
            if(module.status == 'Not Started'){
                status_not_started +=1;  
            }

            module.quiz.fast_finisher = false;

            if (module.status == 'Completed') {
                const date = new Date(module.quiz.activity.started * 1000);

                if (module.settings.fast_finishers !== null && (parseInt(module.data_time_spent) < parseInt(module.settings.fast_finishers) )) {
                    module.quiz.fast_finisher = true;
                }
                
                module.data_score = module.quiz.activity.percentage;
                module.isCompleted = module.status === 'Completed';
                module.quiz.time_spent = moment.duration(module.quiz.activity.timespent, "seconds").format("h [hours] mm [minutes]");
                module.quiz.course_time_spent = moment.duration( module.time_spent, "seconds").format("d [days] hh [hours]");
                module.quiz.posttest_date = date.toLocaleDateString('en-US');
            } 

            module.data_time_spent = (module.time_spent /60).toFixed(0);
            module.module_type = group_modules_ids.includes(module.ID) ? 'group-module-item' : 'user-module-item';
            module.status_css_class = module.status.split(" ").join("-").toLowerCase();

        });

        item.status_completed = status_completed;
        item.status_in_progress = status_in_progress;
        item.status_not_started = status_not_started;

    });

    //console.log(response.users);
    let group_users_template_source = jQuery('#group-users-template').html();
    let group_users_template = Handlebars.compile(group_users_template_source);
    let $district_users = jQuery('.iris-dashboard-group-users');
    $district_users.html(group_users_template({ users: response.users }));
}
function irisDashboardLoadUsers(group_id){
    jQuery('.iris-dashboard-group-users').empty();
    jQuery('.iris-dashboard-group-modules').empty();
    
    irisDashboardLoader();
    resetFilterForm();
    jQuery.post(iris.ajaxurl, {      
    
        action: "iris_dashboard_get_group_users",           
        group_id: group_id              
        }, function(data) {          
            jQuery('.id-school-heading h2').text(jQuery("#iris-dashboard-sub-group-dropdown option:selected").text());
                const response = jQuery.parseJSON(data);  
                 
                irisDashboardloadUsersList(response);
                irisDashboardLoadUserModules(response);

                jQuery('.group-modules-filter').empty();
                
                jQuery.each(response.group_modules, function(i, item) {   
                    let module_html = '<div class="id-filter-check">' +
                        '  <label for="id-filter-module-' + item.id + '" data-id="' + item.id + '" class="id-available-modules">' + 
                        '    <input class="id-filter-module"  type="checkbox" value="' + item.id + '"  id="id-filter-module-' + item.id + '" >' + item.title + 
                        '  </label>' + 
                        '</div>';

                    jQuery('.group-modules-filter').append(module_html);
                });

      

                let individualized_modules = response.individualized_modules;  
                

                if(individualized_modules){
        
                    jQuery(".user-module-item").show();
        
                }else{
                    jQuery(".user-module-item").hide();
                    
                }
             

//jQuery('#group_pagination').html(response.pagination);
              //  jQuery("#group_pagination ul.page-numbers").addClass('pagination');

        }
    ) .done(function( data ) {
        irisDashboardLoader();
    });


}