<?php

namespace irisDashboard\UserDashboard;


use irisDashboard\Functions;
use irisDashboard\Groups;

function view(){

    $args = [];
    $args['groups']= Groups\get_groups();
    $args['owned_groups'] = Groups\get_owned_sub_groups();
   

    $template = Functions\get_template('dashboard.php', $args);
   
   return $template;

}