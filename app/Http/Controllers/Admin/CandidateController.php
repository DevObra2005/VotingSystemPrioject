<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use App\Models\Student;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function index(Request $request)
    {
        $candidates = Candidate::with(['election', 'position'])->get();
        $elections  = Election::all();
        $positions  = Position::all();

        $election_id = $request->input('election_id');

        if ($election_id) {
            $assignedVoters = Candidate::where('election_id', $election_id)
                ->pluck('voter_id')
                ->toArray();
            $students = Student::whereNotIn('voter_id', $assignedVoters)->get();
        } else {
            $students = Student::all();
        }

        return view('admin.candidates', compact(
            'candidates',
            'elections',
            'positions',
            'students',
            'election_id'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'voter_id'    => 'required|exists:students,voter_id',
            'election_id' => 'required|exists:elections,election_id',
            'position_id' => 'required|exists:positions,position_id',
            'description' => 'nullable|string|max:500',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:40960',
        ]);

        // Prevent duplicate candidate in the same election
        $exists = Candidate::where('voter_id', $request->voter_id)
            ->where('election_id', $request->election_id)
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'This student is already a candidate in this election.');
        }

        $student = Student::findOrFail($request->voter_id);

        $candidate = new Candidate();
        $candidate->voter_id = $student->voter_id;
        $candidate->name = $student->name;
        $candidate->description = $request->description;
        $candidate->election_id = $request->election_id;
        $candidate->position_id = $request->position_id;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $candidate->photo = $file->storeAs('candidates', $filename, 'public');
        }

        $candidate->save();

        return redirect()->route('admin.candidates')->with('success', 'Candidate added successfully.');
    }

    public function update(Request $request, Candidate $candidate)
    {
        $request->validate([
            'voter_id'    => 'required|exists:students,voter_id',
            'election_id' => 'required|exists:elections,election_id',
            'position_id' => 'required|exists:positions,position_id',
            'description' => 'nullable|string|max:500',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:40960',
        ]);

        // Prevent duplicate candidate in the same election (excluding this candidate)
        $exists = Candidate::where('voter_id', $request->voter_id)
            ->where('election_id', $request->election_id)
            ->where('candidate_id', '!=', $candidate->candidate_id)
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'This student is already a candidate in this election.');
        }

        $student = Student::findOrFail($request->voter_id);

        $candidate->voter_id = $student->voter_id;
        $candidate->name = $student->name;
        $candidate->description = $request->description;
        $candidate->election_id = $request->election_id;
        $candidate->position_id = $request->position_id;

        if ($request->hasFile('photo')) {
            if ($candidate->photo && Storage::disk('public')->exists($candidate->photo)) {
                Storage::disk('public')->delete($candidate->photo);
            }
            $file = $request->file('photo');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $candidate->photo = $file->storeAs('candidates', $filename, 'public');
        }

        $candidate->save();

        return redirect()->route('admin.candidates')->with('success', 'Candidate updated successfully.');
    }

    public function destroy(Candidate $candidate)
    {
        if ($candidate->photo && Storage::disk('public')->exists($candidate->photo)) {
            Storage::disk('public')->delete($candidate->photo);
        }

        $candidate->delete();

        return redirect()->route('admin.candidates')->with('success', 'Candidate deleted successfully.');
    }
}
