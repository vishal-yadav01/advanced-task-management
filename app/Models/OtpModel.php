<?php

namespace App\Models;
use CodeIgniter\Model;

class OtpModel extends Model
{
    protected $table = 'otp_codes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['email', 'otp', 'expires_at'];
    // protected $useTimestamps = true;
    protected $createdField = 'created_at';
}
