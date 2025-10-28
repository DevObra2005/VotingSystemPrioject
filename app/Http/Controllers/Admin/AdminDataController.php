<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDataController extends Controller
{
    public function adminDashboard()
    {
        // Example dummy data (later this will come from DB)
        $data = [
            'totalVoters' => 500,
            'activeElection' => 1,
            'completedElection' => 2,
            'upcoming' => 'SSLG Election 2025'
        ];

        return view('admin.dashboard', compact('data'));
    }

    public function voters()
    {
        $data = [
            'totalVoters' => 1200,
            'id'=> '2021001',
            'name' => 'Alyssa Shane Refugia',
            'grade' => '12',
            'section' => 'A',
            'id2'=> '2022001',
            'name2' => 'Ryzza Sebido',
            'grade2' => '12',
            'section2' => 'B',
        ];
        return view('admin.voters', compact('data'));
    }
}
