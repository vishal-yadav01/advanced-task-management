<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model{
    protected $table='activity_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id','action','user_agent','ip','description'];
    protected $useAutoIncrement = true;
    protected $useTimestamps =false;
    protected $createdField = 'created_at';
    protected $returnType = 'array';

    public function __construct(){
        parent::__construct();
    }
}