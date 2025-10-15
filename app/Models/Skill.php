<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    public $table = 'candidate_skills';
    protected $fillable = [
        'skillId', 'candidateId', 'skillName','created_at','updated_at'
    ];
}


