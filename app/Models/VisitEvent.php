<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitEvent extends Model
{
    protected $fillable = ['session_id', 'ip', 'user_agent', 'path'];
}
