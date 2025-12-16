<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Election;
use App\Models\Vote;
use App\Models\Candidate;
use App\Models\Position;

class ResultController extends Controller
{
   public function allElections()
    {
        $elections = Election::with(['positions.candidates.votes'])
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('admin.results', compact('elections'));
    }



    
}
