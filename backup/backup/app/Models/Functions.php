<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Functions extends Model
{
    use HasFactory;
    public $table = 'functions';
    protected $fillable = [
        'functionId', 'functionName', 'sequence', 'iStatus', 'isDelete', 'created_at', 'updated_at'
    ];
}
