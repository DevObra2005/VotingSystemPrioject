<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Models\Student;
use Carbon\Carbon;

class AdminDataController extends Controller
{

   public function adminDashboard()
    {
        
        $elections = Election::all(); 
        $totalVoters = Student::count();
        $totalElections = Election::where('status', 'Completed')->count();
        $activeElections = Election::where('status', 'Ongoing')->count(); 
        $upcomingElections = Election::where('status', 'Upcoming')->get(); 


        return view('admin.dashboard', compact('elections','totalVoters', 'totalElections', 'activeElections','upcomingElections'));
    }


}
