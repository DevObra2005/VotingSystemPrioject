<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Election;
use Carbon\Carbon;

class ElectionController extends Controller
{
 
    public function index()
    {
        $now = Carbon::now();

        $elections = Election::all();

        foreach ($elections as $election) {
            $status = $now->lt($election->start_datetime) ? 'Upcoming' :
                      ($now->between($election->start_datetime, $election->end_datetime) ? 'Ongoing' : 'Completed');

            if ($election->status !== $status) {
                $election->update(['status' => $status]);
            }
        }

        $elections = Election::all();

        return view('admin.elections', compact('elections'));
    }

    
  public function store(Request $request)
    {
        
    
        $start = Carbon::parse($request->start_date . ' ' . $request->start_time, 'Asia/Manila')
            ->seconds(0);

        $end = Carbon::parse($request->end_date . ' ' . $request->end_time, 'Asia/Manila')
            ->seconds(0);

        $now = Carbon::now('Asia/Manila')->seconds(0);

    
        $request->merge([
            'start_datetime' => $start,
            'end_datetime'   => $end,
        ]);

        $request->validate([
            'title'          => 'required|string|max:255',
            'start_datetime' => 'required|date|after_or_equal:' . $now,
            'end_datetime'   => 'required|date|after:start_datetime',
        ]);

    
        $status = $now->lt($start) ? 'Upcoming' :
                ($now->between($start, $end) ? 'Ongoing' : 'Completed');

        Election::create([
            'title'          => $request->title,
            'start_datetime' => $start,
            'end_datetime'   => $end,
            'status'         => $status,
        ]);

        return redirect()->route('admin.elections')
            ->with('success', 'Election created successfully.');
    }

    public function update(Request $request, Election $election)
    {

        $start = Carbon::parse($request->start_date . ' ' . $request->start_time, 'Asia/Manila')
            ->seconds(0);

        $end = Carbon::parse($request->end_date . ' ' . $request->end_time, 'Asia/Manila')
            ->seconds(0);

    
        $now = Carbon::now('Asia/Manila')->seconds(0);

    
        $request->merge([
            'start_datetime' => $start,
            'end_datetime'   => $end,
        ]);


        $request->validate([
            'title'          => 'required|string|max:255',
            'start_datetime' => 'required|date|after_or_equal:' . $now,
            'end_datetime'   => 'required|date|after:start_datetime',
        ]);

        
        $status = $now->lt($start) ? 'Upcoming' :
            ($now->between($start, $end) ? 'Ongoing' : 'Completed');

        $election->update([
            'title'          => $request->title,
            'start_datetime' => $start,
            'end_datetime'   => $end,
            'status'         => $status,
        ]);

        return redirect()->route('admin.elections')
            ->with('success', 'Election updated successfully.');
    }

    public function destroy(Election $election)
    {
        $election->delete();
        return redirect()->back()->with('success', 'Election deleted successfully.');
    }

     public function studentDashboard()
    {
        $now = Carbon::now();

        $ongoingElections = Election::where('start_datetime', '<=', $now)
            ->where('end_datetime', '>=', $now)
            ->get();


        return view('student.dashboard', compact('ongoingElections'));
    }
}
