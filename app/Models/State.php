<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    public $table = 'state';
    protected $fillable = [
        'id', 'name'
    ];
}


