<?php
namespace App\Models;

use CodeIgniter\Model;





class TaskModel extends Model{
    protected $table='tasks';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'title',
        'description',
        'category',
        'priority',
        'due_date',
        'reminder_time',
        'recurring_type',
        'status'
    ];

    protected $useAutoIncrement = true;

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $returnType = 'array';
}
