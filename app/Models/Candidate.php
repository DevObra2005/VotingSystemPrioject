<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    // If your primary key is 'candidate_id'
    protected $primaryKey = 'candidate_id';

    // Mass assignable fields
    protected $fillable = [
        'voter_id',
        'name',
        'description',
        'photo',
        'election_id',
        'position_id',
    ];

    
     
    public function student()
    {
        return $this->belongsTo(Student::class, 'voter_id', 'voter_id');
    }

   
   
    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

   
    
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'position_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'candidate_id', 'candidate_id');
    }
    

     
    public function getPhotoUrlAttribute()
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }
}
