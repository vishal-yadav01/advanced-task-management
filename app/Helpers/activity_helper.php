<?php

use App\Models\ActivityLogModel;




function log_activity($action, $message)
{
    $activityLog = new ActivityLogModel();
    $session = \Config\Services::session();

    $data = [
        'user_id'     => $session->get('user_id'),
        'action'      => $action,
        'description' => $message,   
        'ip'          => $_SERVER['REMOTE_ADDR'],
        'user_agent'  => $_SERVER['HTTP_USER_AGENT'],   
    ];

    return $activityLog->insert($data);
}
