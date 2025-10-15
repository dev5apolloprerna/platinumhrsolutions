<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;
    public $table = 'experience';
    protected $fillable = [
        'experienceId', 'experienceName', 'sequence','iStatus', 'isDelete', 'created_at', 'updated_at'
    ];
}
