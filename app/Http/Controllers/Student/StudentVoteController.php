<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Election;
use App\Models\Candidate;
use App\Models\Position;
use App\Models\Vote;

class StudentVoteController extends Controller
{
    public function show(Election $election)
    {
        $student = auth()->user();
        $studentGrade = strtoupper($student->grade); // normalize to UPPERCASE
        $voterId = $student->voter_id;

        // Get all positions
        $positions = Position::where('election_id', $election->election_id)
            ->orderBy('position_id', 'asc')
            ->get();

        // Filter positions (CASE-INSENSITIVE using UPPERCASE)
        $positions = $positions->filter(function ($position) use ($studentGrade) {

            $name = strtoupper($position->name);          
            $target = 'GRADE ' . $studentGrade;            // Correct: "GRADE 9"

            // If the position is grade-specific
            if (str_contains($name, 'GRADE')) {
                return str_contains($name, $target);       // Only keep correct grade
            }

            return true; // Keep open positions
        });

        // Load candidates
        $positions->each(function ($position) {
            $position->candidates = Candidate::where('position_id', $position->position_id)->get();
        });

        return view('student.cast_votes', compact('election', 'positions'));
    }

    public function submit(Request $request, Election $election)
    {
        $student = auth()->user();
        $studentGrade = strtoupper($student->grade); // normalize to UPPERCASE
        $voterId = $student->voter_id;

        // Filter allowed positions again
        $positions = Position::where('election_id', $election->election_id)
            ->get()
            ->filter(function ($position) use ($studentGrade) {

                $name = strtoupper($position->name);
                $target = 'GRADE ' . $studentGrade;

                if (str_contains($name, 'GRADE')) {
                    return str_contains($name, $target);
                }

                return true;
            });

        foreach ($positions as $position) {

            $candidateId = $request->votes[$position->position_id] ?? null;

            if ($candidateId) {

                $candidate = Candidate::findOrFail($candidateId);

                // Validate grade access
                $positionNameUpper = strtoupper($candidate->position->name);
                $target = 'GRADE ' . $studentGrade;

                if (str_contains($positionNameUpper, 'GRADE') &&
                    !str_contains($positionNameUpper, $target)) {

                    return back()->with('error',
                        "You are not allowed to vote for position: {$candidate->position->name}"
                    );
                }
            }

            // Save vote
            Vote::updateOrCreate(
                [
                    'voter_id'    => $voterId,
                    'election_id' => $election->election_id,
                    'position_id' => $position->position_id,
                ],
                [
                    'candidate_id' => $candidateId ?? null,
                    'is_abstain'   => $candidateId ? 0 : 1,
                ]
            );
        }

        // Mark student as voted
        $student->is_voted = 1;
        $student->save();

        return redirect()->route('student.dashboard')
            ->with('success', 'Your vote has been submitted!');
    }
}
