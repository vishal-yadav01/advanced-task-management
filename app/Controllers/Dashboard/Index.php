<?php

namespace App\Controllers\Dashboard;

use App\Controllers\BaseController;
use App\Models\TaskModel;
use App\Models\UserModel;
use App\Models\ActivityLogModel;
use App\Models\SubTaskModel;

class Index extends BaseController
{
    protected $userModel, $taskModel,$subTaskModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->taskModel = new TaskModel();
        $this->subTaskModel=new SubTaskModel();
    }
    
//*$routes->get('dashboard', 'Dashboard\Index::showData');
        public function showData()
    {
        try {
            $session = session();
            $userId  = $session->get('user_id');

            if (!$userId) {
                return redirect()->to('login')->with('message', 'Session Expired');
            }



            //mark overdue task

            $this->taskModel
    ->where('status', 'pending')
    ->where('due_date < NOW()', null, false)   // raw comparison, includes seconds
    ->set('status', 'overdue')
    ->update();



            // -----------------------------------
            // 1) TODAY TASKS
            // -----------------------------------
            $todayTasks = $this->taskModel
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->where('DATE(due_date)', date('Y-m-d'))
                ->orderBy('due_date', 'ASC')
                
                ->find();
            //    print_r($todayTasks);
            // -----------------------------------
            // 2) NEXT 7 DAYS TASKS
            // -----------------------------------
            $nextWeekTasks = $this->taskModel
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->where('DATE(due_date) >', date('Y-m-d'))
                ->where('DATE(due_date) <=', date('Y-m-d', strtotime('+7 days')))
                ->orderBy('due_date', 'ASC')
                ->find();

            // -----------------------------------
            // 3) OVERDUE TASKS
            // -----------------------------------
            $overDueTasks = $this->taskModel
                ->where('user_id', $userId)
                ->where('status','overdue')
                
                ->find();

            // -----------------------------------
            // 4) COMPLETED TASKS
            // -----------------------------------
            $completedTasks = $this->taskModel
                ->where('user_id', $userId)
                ->where('status', 'done')
                ->orderBy('due_date', 'DESC')
                ->find();

            // -----------------------------------
            // 5) OVERALL PROGRESS
            // -----------------------------------
            
            $totalTasks = $this->taskModel->where('user_id', $userId)->countAllResults();

            
            $doneTasks = $this->taskModel->where('user_id', $userId)->where('status', 'done')->countAllResults();

            $overallPercent = ($totalTasks > 0)
                ? round(($doneTasks / $totalTasks) * 100)
                : 0;

            // -----------------------------------
            // 6) WEEKLY PROGRESS
            // -----------------------------------
            $startOfWeek = date('Y-m-d 00:00:00', strtotime('monday this week'));
            $endOfWeek   = date('Y-m-d 23:59:59', strtotime('sunday this week'));

            
            $weeklyTotal = $this->taskModel
                ->where('user_id', $userId)
                ->where('due_date >=', $startOfWeek)
                ->where('due_date <=', $endOfWeek)
                ->countAllResults();

           
            $weeklyDone = $this->taskModel
                ->where('user_id', $userId)
                ->where('status', 'done')
                ->where('due_date >=', $startOfWeek)
                ->where('due_date <=', $endOfWeek)
                ->countAllResults();

            $weeklyPercent = ($weeklyTotal > 0)
                ? round(($weeklyDone / $weeklyTotal) * 100)
                : 0;

            log_activity('dashboard render', 'user open dashboard');




            return view('dashboard/index', [
                'todayTasks'    => $todayTasks,
                'nextWeekTasks' => $nextWeekTasks,
                'completedTasks'=> $completedTasks,
                'overDueTasks'  => $overDueTasks,
                'overAllPercent'=> $overallPercent,
                'weeklyPercent' => $weeklyPercent,
            ]);

        } catch (\Throwable $th) {

            log_message('error', 'dashboard error ' . print_r($th->getMessage(), true));

            return redirect()->to('login')->with('message', 'Internal Server Error');
        }
    }

//*$routes->get('dashboard/activity-logs', 'Dashboard\Index::activityLogs');

    public function activityLogs()
{
    $session = \Config\Services::session();
    $userId = $session->get('user_id');

    if (!$userId) {
        return redirect()->to('login')->with('message', 'User Not found');
    }

    $activityLogModel =new ActivityLogModel();

    $allActivityLogs = $activityLogModel
                        ->where('user_id', $userId)
                        ->orderBy('id', 'DESC')
                        ->findAll();

    return view('dashboard/activityLogs', [
        'logs' => $allActivityLogs,
    ]);
}

//*$routes->get('dashboard/tasks', 'Dashboard\Index::commanList');

public function commanList($val){
   
    try {
        //  var_dump($val);
        //  die();
        if(!$val){
              return redirect()->to('dashboard');
        }
        $userId=session()->get('user_id');
        if(!$userId){
            return redirect()->to('login')->with('message','please login again');
        }
        //  $subTaskModel=new SubTaskModel();
        
        if($val=='1'){
            //find all today taska with this we pass a flag then show action or not 

            // log_activity('all today tasks','user access complete list of today taks');
            //     $tasks = $this->taskModel
            //     ->where('user_id', $userId)
            //     ->where('status', 'pending')
            //     ->where('DATE(due_date)', date('Y-m-d'))
            //     ->orderBy('due_date', 'ASC')
            //     ->find();
            // return view('dashboard/tasks',[
            //     'tasks'=>$tasks,
            //      'actions'=>true,
            // ]);
            // $userId = session()->get('user_id');
$todayStart = date('Y-m-d 00:00:00');
$todayEnd   = date('Y-m-d 23:59:59');

$tasks = $this->taskModel
    ->where('user_id', $userId)
    ->where('status', 'pending')
    ->where('due_date >=', $todayStart)
    ->where('due_date <=', $todayEnd)
    ->orderBy('due_date', 'ASC')
    ->findAll();

return view('dashboard/tasks', [
    'tasks' => $tasks,
    'actions' => true,
]);

        }

        if($val=='7')
        {
          log_activity('all next 7 days tasks','user access complete list of next 7 days tasks');

           $nextWeekTasks = $this->taskModel
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->where('DATE(due_date) >', date('Y-m-d'))
                ->where('DATE(due_date) <=', date('Y-m-d', strtotime('+7 days')))
                ->orderBy('due_date', 'ASC')
                ->findAll();  
             return view('dashboard/tasks',[
                'tasks'=>$nextWeekTasks,
                 'actions'=>false,
            ]); 
        }
        if($val=='11'){
          log_activity('all over due tasks','user access complete list of over due tasks');

            // all over due taska
            //    $overDueTasks = $this->taskModel
            //     ->where('user_id', $userId)
            //     ->where('due_date <', date('Y-m-d'))
            //     ->orderBy('due_date', 'ASC')
            //     ->find();
               $overDueTasks = $this->taskModel
                ->where('user_id', $userId)
                ->where('status','overdue')
                
                ->find();
           return view('dashboard/tasks',[
                'tasks'=>$overDueTasks,
                 'actions'=>false,
            ]); 
        }
        if($val=='10')
        {
        log_activity('all completed tasks','user access  all completed tasks list');

             $completedTasks = $this->taskModel
                ->where('user_id', $userId)
                ->where('status', 'done')
                ->orderBy('due_date', 'DESC')
                ->findAll();
            return view('dashboard/tasks',[
                'tasks'=>$completedTasks,
                 'actions'=>false,
            ]);
        }
        return redirect()->to('dashboard');
    } catch (\Throwable $th) {
        log_message('error','commanList api fail '.print_r($th->getMessage(),true));
         return redirect()->to('dashboard');
    }
}


//*$routes->get('dashboard/tasks/delete', 'Dashboard\Index::commanList');  make query by ajax
public function deleteTask($taskId){
    try {
        // echo $taskId;
        // die();
        $userId=session()->get('user_id');
        // $data=$this->request->getJSON(true);
        //  $taskId=$data['id'] ?? NULL;
        if(!$userId||!$taskId){
            log_activity('delete task','user try delete task');
            // return $this->response->setStatusCode(404)->setJSON([
            //     'message'=>'ids not found',
            //     'status'=>0,
            //     'redirect'=>site_url('dashboard')
            // ]);
             return redirect()->back()->with('message','user id or task id not found in delete task api');
        }

        $delRes=$this->taskModel->delete($taskId);
        if(!$delRes){
            log_activity('delete task','user try delete task');
            // return $this->response->setStatusCode(404)->setJSON([
            //     'message'=>'Db error during taks delete',
            //     'status'=>0,
            //     'redirect'=>site_url('dashboard')
            // ]);
            return redirect()->back()->with('message','db problem when try to delete task ');

        }
     
        return redirect()->back()->with('message','task delete succefully');
    } catch (\Throwable $th) {
         log_message('error','delete task api fail '.print_r($th->getMessage(),true));
            // return $this->response->setStatusCode(404)->setJSON([
            //     'message'=>'delete taks api not work',
            //     'status'=>0,
            //     'redirect'=>site_url('dashboard')
            // ]);
      return redirect()->back()->with('message','task delete api not work');

    }
}


//*$routes->get('dashboard/tasks/edit:(num)  $id', 'Dashboard\Index::commanList');  make query with out ... ajax (GET,POST)
public function editTask($taskId)
{
    try {

        $userId = session()->get('user_id');
        if (!$userId || !$taskId) {
            return redirect()->to('dashboard')->with('message', 'Invalid Access');
        }

        // Load model
        $task = $this->taskModel
            ->where('id', $taskId)
            ->where('user_id', $userId)
            ->first();

        if (!$task) {
            return redirect()->to('dashboard')->with('message', 'Task not found');
        }

        // ---------------------------------------
        // GET Request → Show Edit Form
        // ---------------------------------------
        if ($this->request->getMethod() === 'GET') {
            return view('dashboard/taskEdit', [
                'task' => $task
            ]);
        }

        // ---------------------------------------
        // POST Request → Update only allowed fields
        // ---------------------------------------
        if ($this->request->getMethod() === 'POST') {
            echo"here POST error";
            die();
            $data = [
                'title'       => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'priority'    => $this->request->getPost('priority'),
            ];

            $this->taskModel->update($taskId, $data);

            log_activity('edit task', 'task updated by user');

            return redirect()->to('dashboard/tasks/1')->with('message', 'Task updated successfully');
        }

    } catch (\Throwable $th) {
        log_message('error', 'editTask error: ' . print_r($th->getMessage(), true));
        return redirect()->to('dashboard')->with('message', 'Server error');
    }
}

//*$routes->get('dashboard/tasks/view:(num)  $id', 'Dashboard\Index::commanList');  query come from view task;
public function view($taskId){

    try {
     $userId = session('user_id');

        if (!$taskId || !$userId) {
            return redirect()->back()->with('message', 'ids not found');
        }

        

            // 1) Fetch main task
            $task = $this->taskModel
                        ->where('id', $taskId)
                        ->where('user_id', $userId)
                        ->first();

            if (!$task) {
                return redirect()->to('dashboard')->with('message', 'Task not found');
            }

            // 2) Get all subtasks
            $subTaskModel = new SubTaskModel();
            $allSubTasks = $subTaskModel->where('task_id', $taskId)->findAll();

            $totalSub = count($allSubTasks);
            $completedSub = $subTaskModel
                                ->where('task_id', $taskId)
                                ->where('is_completed', 1)
                                ->countAllResults();

            // 3) Calculate progress
            $taskProgressPercent = ($totalSub > 0)
                                    ? round(($completedSub / $totalSub) * 100, 2)
                                    : 0;


            return view("dashboard/taskView", [
                'task' => $task,
                'allSubTasks' => $allSubTasks,
                'taskProgressPercent' => $taskProgressPercent,
                
            ]);
        
    } catch (\Throwable $th) {
    log_message('error','view one_task api not work '.print_r($th->getMessage(),true));
     return redirect()->back()->with('message','view one_task api not work');
}
}


//*mark done sub tasks
//*$routes->get('dashboard/tasks/subdone', 'Dashboard\Index::commanList');  query come from view task;

// public function markDone()
// {
//     try {

//         $subTaskId = $this->request->getPost('subTaskId');
//         $taskId = $this->request->getPost('taskId');

//         if (!$subTaskId || !$taskId) {
//             return redirect()->back()->with('message', 'ID not found');
//         }

//         $subTaskModel = new SubTaskModel();

//         // 1) Mark subtask completed
//         $updated = $subTaskModel->update($subTaskId, [
//             'is_completed' => 1
//         ]);

//         if (!$updated) {
//             return redirect()->back()->with('message', 'Error updating subtask');
//         }

//         // 2) Check if any subtask is still pending
//         $pendingSubTasks = $subTaskModel
//                                 ->where('task_id', $taskId)
//                                 ->where('is_completed', 0)
//                                 ->findAll();

//         // 3) If no pending subtasks => mark main task as completed
//         if (count($pendingSubTasks) === 0) {
//             $this->taskModel->update($taskId, [
//                 'status' => 'done'
//             ]);
//         }

//         return redirect()->back()->with('message', 'Subtask completed successfully');

//     } catch (\Throwable $th) {

//         log_message('error', 'Error in markDone API: ' . $th->getMessage());
//         return redirect()->back()->with('message', 'Error in sub task API');
//     }
// }

//!!!!!!!!!!!!!!!!!!NEW
public function markDone()
{
    try {

        $subTaskId = $this->request->getPost('subTaskId');
        $taskId    = $this->request->getPost('taskId');
        $userId    = session()->get('user_id');

        // -----------------------------------------------------
        // 1) Basic validation
        // -----------------------------------------------------
        if (!$subTaskId || !$taskId || !$userId) {
            return redirect()->to('dashboard')->with('message', 'Invalid request');
        }

        $subTaskModel = new SubTaskModel();

        // -----------------------------------------------------
        // 2) Fetch subtask and validate ownership + parent
        // -----------------------------------------------------
        $subTask = $subTaskModel
                        ->where('id', $subTaskId)
                        ->where('task_id', $taskId)
                        ->first();

        if (!$subTask) {
            return redirect()->back()->with('message', 'Subtask not found');
        }

        // -----------------------------------------------------
        // 3) Fetch task to confirm user ownership
        // -----------------------------------------------------
        $task = $this->taskModel
                        ->where('id', $taskId)
                        ->where('user_id', $userId)
                        ->first();

        if (!$task) {
            return redirect()->back()->with('message', 'Unauthorized access to task');
        }

        // -----------------------------------------------------
        // 4) Start DB Transaction
        // -----------------------------------------------------
        $db = \Config\Database::connect();
        $db->transStart();

        // -----------------------------------------------------
        // 5) Update Subtask
        // -----------------------------------------------------
        $subTaskModel->update($subTaskId, [
            'is_completed' => 1,
            'completed_at' => date('Y-m-d H:i:s')
        ]);

        // -----------------------------------------------------
        // 6) Check pending subtasks
        // -----------------------------------------------------
        $pending = $subTaskModel
                        ->where('task_id', $taskId)
                        ->where('is_completed', 0)
                        ->countAllResults();

        // -----------------------------------------------------
        // 7) If all subtasks done → mark task as done
        // -----------------------------------------------------
        if ($pending == 0) {
            $this->taskModel->update($taskId, [
                'status' => 'done',
                'completed_at' => date('Y-m-d H:i:s')
            ]);
        }

        // -----------------------------------------------------
        // 8) Complete Transaction
        // -----------------------------------------------------
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('message', 'Database error, try again');
        }

        // -----------------------------------------------------
        // 9) Success
        // -----------------------------------------------------
        return redirect()->back()->with('message', 'Subtask completed successfully');

    } catch (\Throwable $th) {

        log_message('error', 'Error in markDone API: ' . $th->getMessage());
        return redirect()->back()->with('message', 'Error in sub task API');
    }
}


//*$routes->get('dashboard/analytical', 'Dashboard\Index::commanList');  query come from view task;
public function analytical() 
{
    try {
        $userId = session()->get('user_id');
         
        // Total tasks of this user
        // $taskModel = new TaskModel();
        // $subTaskModel = new SubTaskModel();

        // All tasks
        $all = $this->taskModel->where('user_id', $userId)->findAll();

        // Completed tasks (all subtasks completed)
        $completed = [];
        // In progress tasks (some subtasks done but not all)
        $inProgress = [];
        // Overdue (deadline < now AND not completed)
        $overdue = [];

        foreach ($all as $task) {
            $taskId = $task['id'];

            $subtasks = $this->subTaskModel->where('task_id', $taskId)->findAll();

            $total = count($subtasks);
            $done = 0;

            foreach ($subtasks as $st) {
                if ($st['is_completed'] == 1) {
                    $done++;
                }
            }

            // COMPLETED
            if ($total > 0 && $done == $total) {
                $completed[] = $task;
            }
            // IN PROGRESS
            elseif ($done > 0 && $done < $total) {
                $inProgress[] = $task;
            }

            // OVERDUE (not completed)
            // OVERDUE (due_date < now AND not completed)
if (strtotime($task['due_date']) < time() && $done != $total) {
    $overdue[] = $task;
}

        }

        return view("dashboard/analytical", [
            'all' => $all,
            'completed' => $completed,
            'progress' => $inProgress,
            'overdue' => $overdue
        ]);

    } catch (\Throwable $th) {
        log_message("error","analytical api error ".print_r($th->getMessage(),true));
        return redirect()->to('dashboard')->with('message','Analytical Api Error');
    }
}


//*$routes->get('dashboard/createtask', 'Dashboard\Index::commanList');  

public function createTask()
{
    try {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('login')->with('message', 'Please Login');
        }

        // GET view
        if ($this->request->getMethod() === 'GET') {
            return view('dashboard/createTask');
        }

        // POST AJAX
        if ($this->request->getMethod() === 'POST') {

            // $taskModel = new \App\Models\TaskModel();

            $data = [
                'user_id'   => $userId,
                'title'     => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'priority'  => $this->request->getPost('priority'),
                'due_date'  => $this->request->getPost('due_date'),
                'reminder_time' => $this->request->getPost('reminder_time'),
                'recurring_type' => $this->request->getPost('recurring_type'),
                'status'    => 'pending'
            ];

            $save = $this->taskModel->insert($data);

            if ($save) {
                session()->set('task_id', $save);
                return $this->response->setJSON([
                    'status' => true,
                    'message' => 'Task created successfully',
                    'redirect' => site_url('dashboard/createsubtask') //!!!!!!!!!!!!!! redirect URL
                ]);
            }
         

            return $this->response->setJSON([
                'status' => false,
                'message' => 'Database error'
            ]);
        }

    } catch (\Throwable $th) {
        return $this->response->setJSON([
            'status' => false,
            'message' => $th->getMessage()
        ]);
    }
}


//*$routes->get('dashboard/createsubtask', 'Dashboard\Index::commanList');  

public function createsubtask(){
    try {
        $taskId=session()->get('task_id');
        $subTaskModel=new SubTaskModel();
        $task=$this->taskModel->find($taskId);
        $allSubTasks=$subTaskModel->where('task_id',$taskId)->findAll();
        if($this->request->getMethod()==='GET'){
            return view('dashboard/createSubTask',[
                'allSubTasks'=>$allSubTasks,
                'task'=>$task,
            ]);
        }
        if($this->request->getMethod()==='POST'){
          $data=$this->request->getJSON(true);
          if(!$data||empty($data['title'])){
             return redirect()->back();
          }
          $subTaskModel=new SubTaskModel();
          $saveInfo=$subTaskModel->insert([
            'title'=>$data['title'],
            'is_completed'=>0,
            'task_id'=>$taskId
          ]);
        };
        if($saveInfo){
              return $this->response->setStatusCode(200)->setJSON([
                'message'=>"taks created",
                'status'=>1,
                'redirect'=>site_url('dashboard/createsubtask'),
              ]);
        }
        return redirect()->back();
    } catch (\Throwable $th) {
        log_message('error','create sub taks api fial '.print_r($th->getMessage(),true));
              return redirect()->back();
    }
}


//* this retun form of createtodo
public function btn(){
     return view('dashboard/createSubForm');
}


public function analyticsApi()
{
    $days = intval($this->request->getGet('days') ?? 7);
    $userId = session()->get('user_id');

    $taskModel = new TaskModel();

    $labels = [];
    $created = [];
    $completed = [];

    for ($i = $days - 1; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $labels[] = $date;

        // count tasks created on this date
        $created[] = $taskModel->where('user_id', $userId)
            ->where('DATE(created_at)', $date)
            ->countAllResults();

        // completed tasks (status = done)
        $completed[] = $taskModel->where('user_id', $userId)
            ->where('status', 'done')
            ->where('DATE(updated_at)', $date)
            ->countAllResults();
    }

    return $this->response->setJSON([
        'labels' => $labels,
        'created' => $created,
        'completed' => $completed
    ]);
}


public function overDueApi()
{
    $taskId = $this->request->getPost('taskId');
    $userId = session()->get('user_id');

    // VALIDATION FIXED (your condition was wrong)
    if (!$taskId || !$userId) {
        return redirect()->back()->with('message', 'Error: overdue API failed.');
    }

    // FIND USER INFO
    $user = $this->userModel->find($userId);
    if (!$user) {
        return redirect()->back()->with('message', 'Error: user not found.');
    }

    // FIND TASK INFO
    $task = $this->taskModel->find($taskId);
    if (!$task) {
        return redirect()->back()->with('message', 'Error: task not found.');
    }

    // UPDATE ALL PENDING OVERDUE TASKS
    $this->taskModel
        ->where('status', 'pending')
        ->where('due_date < NOW()', null, false)
        ->set('status', 'overdue')
        ->update();

    // SEND EMAIL
    $email = \Config\Services::email();
    $email->setTo($user['email']);
    $email->setSubject('Task Overdue Alert - ' . $task['title']);
    $email->setMailType('html');
    $email->setNewline("\r\n");
    $email->setCRLF("\r\n");

    // CUSTOM EMAIL MESSAGE
    $message = "
        <p>Hello <b>{$user['name']}</b>,</p>

        <p>Your task <b>\"{$task['title']}\"</b> has become <span style='color:red; font-weight:bold;'>OVERDUE</span>.</p>

        <p><b>Task Details:</b></p>
        <ul>
            <li><strong>Title:</strong> {$task['title']}</li>
            <li><strong>Status:</strong> Overdue</li>
            <li><strong>Due Date:</strong> {$task['due_date']}</li>
        </ul>

        <p>Please check your dashboard and complete it as soon as possible.</p>

        <br>
        <p>Thanks,<br>
        <b>Your Todo App</b></p>
    ";

    $email->setMessage($message);

    if ($email->send()) 
    {
        return redirect()->back()->with('message', 'Overdue email sent successfully.');
    } 
    else 
    {
        $debug = $email->printDebugger(['headers','subject','body','server']);
        log_message('error', 'Overdue Email Failed: ' . print_r($debug, true));

        return redirect()->back()->with('message', 'Failed to send overdue notification.');
    }
}


}

  