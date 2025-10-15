<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bucket extends Model
{
    public $table = 'bucket';
    protected $fillable = [
        'bucketId', 'candidateId', 'employeeId', 'iStatus', 'isDelete', 'created_at', 'updated_at'
    ];
}


