<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Election;

class ElectionController extends Controller
{
    public function index()
    {
        $elections = Election::all();
        return view('admin.elections', compact('elections'));

    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:Upcoming,Ongoing,Completed',
        ]);

        Election::create([
            'title' => $request->title,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
            'created_by' => auth()->user()->id,
        ]);

        return redirect()->route('admin.elections')->with('success', 'Election created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:Upcoming,Ongoing,Completed',
        ]);

        $election = Election::findOrFail($id);
        $election->title = $request->title;
        $election->start_date = $request->start_date;
        $election->end_date = $request->end_date;
        $election->status = $request->status;
        $election->save();

        return redirect()->route('admin.elections')->with('success', 'Election updated successfully.');
    }

    public function destroy($id)
    {
        $election = Election::findOrFail($id);
        $election->delete();

        return redirect()->route('admin.elections')->with('success', 'Election deleted successfully.');
    }
}
