<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentDataController extends Controller
{
    public function studentDashboard()
    {
        $title = 'SUPREME STUDENT COUNCIL ELECTION 2025';
        return view('student.dashboard', compact('title'));
    }

}
