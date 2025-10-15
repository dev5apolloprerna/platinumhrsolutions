<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryRange extends Model
{
    use HasFactory;
    public $table = 'salary_range';
    protected $fillable = [
        'salaryId', 'name', 'sequence', 'iStatus', 'isDelete', 'created_at', 'updated_at'
    ];
}
