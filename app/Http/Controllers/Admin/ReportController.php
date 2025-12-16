<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Election;

use PDF;

class ReportController extends Controller
{
    public function download($election_id)
    {
        $election = Election::with('positions.candidates.votes')
            ->where('election_id', $election_id)
            ->firstOrFail();

        $pdf = PDF::loadView('admin.downloadreport', compact('election'));

        return $pdf->download('election_'.$election_id.'_results.pdf');
    }
}
