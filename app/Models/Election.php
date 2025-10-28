<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    protected $fillable = ['title', 'start_date', 'end_date', 'status', 'created_by'];
}
