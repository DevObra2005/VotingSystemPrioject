<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'voter_id';


    protected $fillable = [
        'lrn',
        'name',
        'grade',
        'section',
        'password',
        'plain_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];


    public function getAuthIdentifierName()
    {
        return 'lrn';
    }
}
