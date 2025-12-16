<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Position;
use App\Models\Election;

class PositionController extends Controller
{
   
    public function index()
    {
        // eager load election to avoid N+1 and pass elections for modals
        $positions = Position::with('election')->orderBy('election_id', 'asc')->get();
        $elections = Election::orderBy('title')->get();

        return view('admin.positions', compact('positions', 'elections'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'election_id' => 'required|exists:elections,election_id',
        ]);

        Position::create($request->only(['name','election_id']));

        return redirect()->route('admin.positions')->with('successTimer', 'Position added successfully!');
    }

  
        public function update(Request $request, Position $position)
    {
        $request->validate([
            'election_id' => 'required|exists:elections,election_id',
            'name' => 'required|string|max:255',
        ]);

       
        $position->election_id = $request->election_id; 
        $position->name = $request->name;
        $position->save();

        return redirect()->route('admin.positions')->with('successTimer', 'Position updated successfully!');
    }


   
    public function destroy(Position $position)
    {
  
        $position->delete();

        return redirect()->back()->with('success', 'Election deleted successfully.');
    }

    

}
