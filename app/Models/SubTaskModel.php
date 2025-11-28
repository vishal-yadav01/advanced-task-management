<?php

namespace App\Models;

use CodeIgniter\Model;


class SubTaskModel extends Model{
    protected $table='subtasks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['task_id','title','is_completed'];
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}