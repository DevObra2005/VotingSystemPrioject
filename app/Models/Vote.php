<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $primaryKey = 'vote_id';

    protected $fillable = [
        'voter_id',
        'election_id',
        'position_id',
        'candidate_id',
    ];

    public $timestamps = true;

    public function student()
    {
        return $this->belongsTo(Student::class, 'voter_id', 'voter_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id', 'candidate_id');
    }

     public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'position_id');
    }
    
}
