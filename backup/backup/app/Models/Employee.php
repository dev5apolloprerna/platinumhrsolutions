<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    public $table = 'employee';
    protected $fillable = [
        'employeeId', 'userId', 'name', 'email', 'mobile', 'address', 'loginId', 'password', 'iStatus', 'isDelete', 'created_at', 'updated_at'
    ];
}


