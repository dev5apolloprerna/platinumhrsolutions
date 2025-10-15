<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    public $table = 'city';
    protected $fillable = [
        'cityId', 'cityName', 'stateId', 'iStatus', 'isDelete', 'created_at', 'updated_at'
    ];
}


