<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Election;  // IMPORTANT
use App\Models\Vote;      // IMPORTANT

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('student.login'); 
    }

   public function login(Request $request)
    {
        $credentials = $request->validate([
            'lrn' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::guard('student')->attempt($credentials)) {

            $student = Auth::guard('student')->user();

            // 🔵 Get all ongoing elections
            $ongoingElections = Election::where('status', 'ongoing')->get();

            if ($ongoingElections->isNotEmpty()) {
                
                $hasVoted = Vote::where('voter_id', $student->voter_id)
                                ->whereIn('election_id', $ongoingElections->pluck('election_id'))
                                ->exists();

                if ($hasVoted) {
                    Auth::guard('student')->logout();

                    return redirect()->route('student.login')
                        ->with('error', 'You have already voted in an ongoing election. Please wait until it ends.');
                }
            }

            // 🔵 Allow login if student has not voted in any ongoing election
            $request->session()->regenerate();
            return redirect()->route('student.dashboard')
                            ->with('successTimer', 'Logged in successfully.');
        }

        return back()->with('error', 'Invalid credentials. Please try again.');
    }



    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login')->with('success', 'Logged out successfully.');
    }
}
