<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model{
    protected $table='users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name','email','password','img_url','bio'];
    protected $useAutoIncrement = true;
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $returnType = 'array';

    
    public function __construct(){
        parent::__construct();
    }
}