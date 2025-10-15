<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubService extends Model
{
    public $table = 'sub_services';
    protected $fillable = [
        'subserviceId', 'serviceId', 'sub_serviceName', 'photo', 'sub_serviceDescription'
    ];
}


