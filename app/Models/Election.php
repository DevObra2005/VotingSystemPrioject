<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    protected $primaryKey ='election_id';
    protected $fillable = ['title', 'start_datetime', 'end_datetime','status'];

    public function positions()
    {
    return $this->hasMany(Position::class, 'election_id', 'election_id');
    }

    public function candidates()
{
    return $this->hasMany(Candidate::class, 'election_id', 'election_id');
}
}
