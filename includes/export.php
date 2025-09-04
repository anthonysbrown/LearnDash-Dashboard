<?php
namespace irisDashboard\Export;
    
 use PhpOffice\PhpSpreadsheet\Spreadsheet; 
 use PhpOffice\PhpSpreadsheet\Writer\Xlsx; 
 use IrisDashboard\Users;




function data_to_csv($data){

   
    $group_id = intval($data['group_id']);
    $group_users = Users\learndash_get_groups_users( $group_id );


 
  
    $spreadsheet = new Spreadsheet();
    #get selected statuses
    $selected_status = isset($data['status']) ? $data['status'] : [];
    if(!empty($selected_status)){
            foreach($selected_status as $k=>$status){

                if($status == 'data-in-progress'){

                    $selected_status[$k]  = 'In Progress';
                }
                if($status == 'data-completed'){

                    $selected_status[$k]  = 'Completed';
                }
                if($status == 'data-not-started'){

                    $selected_status[$k]  = 'Not Started';
                }

            }
    }
    #get selected modules
    $selected_modules = isset($data['modules']) ? $data['modules'] : [];

   
    #column widthes
    $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(40);
    $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(30);
    $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(20);
    $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(12);
    $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(20);
    $spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    
    #set column colors and freeze panes
    $spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(8);
    $spreadsheet->getActiveSheet()->getStyle('A')->getFill()->
                setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('EFEFEF'); 
                $spreadsheet->getActiveSheet()->getStyle('1')->getFill()->
                setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('DDDDDD'); 
     
     $spreadsheet->getActiveSheet()->getStyle('A1:H1')->getFont()->setBold( true );    
     $spreadsheet->getActiveSheet()->getStyle('A2:H2')->getFont()->setBold( true );    
     $spreadsheet->getActiveSheet()->freezePane('B3');       
     $spreadsheet->getActiveSheet()->getRowDimension('1')->setRowHeight(50); 
     $spreadsheet->getActiveSheet()->getRowDimension('2')->setRowHeight(35);
     $spreadsheet->getActiveSheet()->getDefaultRowDimension()->setRowHeight(25);


     $activeWorksheet = $spreadsheet->getActiveSheet();

     $activeWorksheet->setCellValue('B1', sanitize_text_field($data['group_name']));
     $activeWorksheet->getStyle("B1")->getFont()->setSize(24);
     $activeWorksheet->mergeCells('B1:H1');
    
    #start at second row
     $start_row = 2;
     


    #set headers
    $activeWorksheet->setCellValue('A'. $start_row.'', 'Teacher');
    $activeWorksheet->setCellValue('B'. $start_row.'', 'Email');
    $activeWorksheet->setCellValue('C'. $start_row.'', 'Schools');
    $activeWorksheet->setCellValue('D'. $start_row.'', 'Status');
    $activeWorksheet->setCellValue('E'. $start_row.'', 'Start Date');
    $activeWorksheet->setCellValue('F'. $start_row.'', 'End Date');   
    $activeWorksheet->setCellValue('G'. $start_row.'', 'Score');
    $activeWorksheet->setCellValue('H'. $start_row.'', 'Module Name');
   
  

    #end header
    //print_r($group_users);exit;
    foreach($group_users['users'] as $user){

   
        
        
            foreach($user->modules as $module){
               
             
            
                if (
                    (empty($selected_status) || in_array($module['status'], $selected_status)) &&
                    (empty($selected_modules) || in_array($module['ID'], $selected_modules))
                ) {
                $start_row++;
            $activeWorksheet->setCellValue('A'. $start_row.'', ''.$user->last_name.', '.$user->first_name.' ');
            $activeWorksheet->setCellValue('B'. $start_row.'', $user->user_email);
            $spreadsheet->getActiveSheet()->getCell('B'. $start_row.'')->getHyperlink()->setUrl('mailto:'.$user->user_email.'');
            
            $group = Users\get_user_groups($user->ID);
            $group_name =  $group[0];
            if(count($group)>0){
            $group_name = $data['group_name'];
            }
            $activeWorksheet->setCellValue('C'. $start_row.'',  $group_name);
            $activeWorksheet->setCellValue('D'. $start_row.'', $module['status']);
            $activeWorksheet->setCellValue('H'. $start_row.'', $module['title']);
            
            if($module['status'] == 'Completed'){
            
             
                $quiz = $module['quiz']['activity'];

                $activeWorksheet->setCellValue('E'. $start_row.'', date('F j, Y, g:i a', $quiz['started']));
                $activeWorksheet->setCellValue('F'. $start_row.'', date('F j, Y, g:i a', $quiz['completed']));
                $activeWorksheet->setCellValue('G'. $start_row.'',$quiz['percentage'].'%');

               
                $spreadsheet->getActiveSheet()->getStyle('D'.$start_row.'')->getFill()->
                setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('DEFFD1'); 
            }

            if($module['status'] == 'In Progress'){
                $spreadsheet->getActiveSheet()->getStyle('D'.$start_row.'')->getFill()->
                setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFCD1');   
               
                
            }
            if($module['status'] == 'Not Started'){
                $spreadsheet->getActiveSheet()->getStyle('D'.$start_row.'')->getFill()->
                setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFC9C9');      
              
                
            }
          
            
            
        }
            }

    }

// Add a new sheet for module completion percentages
$newSheet = new \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet($spreadsheet, 'Module Completion');
$spreadsheet->addSheet($newSheet);
$spreadsheet->setActiveSheetIndexByName('Module Completion');
$activeWorksheet = $spreadsheet->getActiveSheet();



   #set column colors and freeze panes
    $activeWorksheet->getColumnDimension('A')->setWidth(40);
    $activeWorksheet->getColumnDimension('B')->setWidth(30);
    $activeWorksheet->getColumnDimension('C')->setWidth(20);
    $activeWorksheet->getColumnDimension('D')->setWidth(12);
    $activeWorksheet->getColumnDimension('E')->setWidth(20);
    

    
    #set column colors and freeze panes
    $activeWorksheet->getColumnDimension('G')->setWidth(8);
   $activeWorksheet->getStyle('A')->getFill()->
               setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('EFEFEF'); 
               $activeWorksheet->getStyle('1')->getFill()->
               setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('DDDDDD'); 
    
    $activeWorksheet->getStyle('A1:H1')->getFont()->setBold( true );    
    $activeWorksheet->getStyle('A2:H2')->getFont()->setBold( true );    
    $activeWorksheet->freezePane('B3');      


    $activeWorksheet->getRowDimension('1')->setRowHeight(50); 
    $activeWorksheet->getRowDimension('2')->setRowHeight(35);
    $activeWorksheet->setCellValue('B1', sanitize_text_field($data['group_name']));
    $activeWorksheet->getStyle("B1")->getFont()->setSize(24);
    $activeWorksheet->mergeCells('B1:H1');
   
   #start at second row
    $start_row = 2;



# Set headers for the new sheet
$newSheet->setCellValue('A2', 'Module');
$newSheet->setCellValue('B2', 'Completed (%)');
$newSheet->setCellValue('C2', 'In Progress (%)');
$newSheet->setCellValue('D2', 'Not Started (%)');

// Initialize counters for each module
$module_counters = [];

foreach ($group_users['users'][0]->modules as $module) {
    $module_counters[$module['ID']] = [
        'name' => $module['title'],
        'completed' => 0,
        'in_progress' => 0,
        'not_started' => 0,
        'total' => 0
    ];
}

// Iterate through users and their modules to update the counters
foreach ($group_users as $user) {

       
 
    foreach ($user as $modules)  {
    
        foreach($modules->modules as $module){

     
        $module_id = $module['ID'];
        $module_counters[$module_id]['total']++;
        switch ($module['status']) {
            case 'Completed':
                $module_counters[$module_id]['completed']++;
                break;
            case 'In Progress':
                $module_counters[$module_id]['in_progress']++;
                break;
            case 'Not Started':
                $module_counters[$module_id]['not_started']++;
                break;
        }
    }
}
}

// Populate the new sheet with data
$row = 3;
foreach ($module_counters as $module_id => $module) {
    $total = $module['total'];
    $completed_percentage = ($module['completed'] / $total) * 100;
    $in_progress_percentage = ($module['in_progress'] / $total) * 100;
    $not_started_percentage = ($module['not_started'] / $total) * 100;

    $newSheet->setCellValue('A' . $row, $module['name']);
    $newSheet->setCellValue('B' . $row, round($completed_percentage,0).'%');
    $newSheet->setCellValue('C' . $row, round($in_progress_percentage,0).'%');
    $newSheet->setCellValue('D' . $row, round($not_started_percentage,0).'%');

    $row++;
}


    
      // Define the file path to save
      $upload_dir = wp_upload_dir(); // WordPress upload directory
      $file_atts = '';
      if(isset($data['status'])){
            foreach($data['status'] as $status){

                $file_atts .= '-'.sanitize_title($status).'';

            }
    }

      $file_name = ''.sanitize_title($data['group_name']).''. $file_atts.'.xlsx'; // Add a unique timestamp to avoid overwriting
      $file_path = $upload_dir['path'] . '/' . $file_name;

      // Save the file to the server
      $writer = new Xlsx($spreadsheet);
      $writer->save($file_path);
  
      // Return the URL of the saved file
      $file_url = $upload_dir['url'] . '/' . $file_name;
  
      // Send the file URL as a JSON response
      wp_send_json_success(array('file_url' => $file_url));
  
      // Stop further execution
      wp_die();

}