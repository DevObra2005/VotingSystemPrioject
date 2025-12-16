<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\VotersImport;

class VoterController extends Controller
{
   
public function index()
{
    
    $voters = Student::orderByRaw('CAST(grade AS UNSIGNED) ASC')
                     ->orderBy('section', 'ASC')
                     ->get();

    $totalVoters = $voters->count();

    // Group by Grade → then Section
    $groupedVoters = $voters
        ->groupBy('grade')                       // Group by grade
        ->sortKeysUsing(function ($a, $b) {      // Sort 7,8,9,10,11,12 properly
            return (int)$a <=> (int)$b;
        })
        ->map(function ($gradeGroup) {
            // Inside each grade, group by section and sort alphabetically
            return $gradeGroup->groupBy('section')
                               ->sortKeys();
        });

    return view('admin.voters', compact('voters', 'totalVoters', 'groupedVoters'));
}




    // Import voters from Excel
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            $collected = [];
            $skipped = [];

            Excel::import(new VotersImport($collected, $skipped), $request->file('file'));

            $message = '';

            if (!empty($collected)) {
                $message .= count($collected) . ' Voters imported successfully.';
            }

            if (!empty($skipped)) {
                $message .= ' ' . count($skipped) . ' Duplicate voters were skipped.';
            }

            return redirect()->back()->with('success', $message);

        } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
            return redirect()->back()->with('error', 'Unable to read Excel file. Make sure it is a valid Excel document.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }



    // Download credentials per section (repeatable)
    public function downloadSectionCredentials($grade, $section)
    {
        $voters = Student::where('grade', $grade)
                         ->where('section', $section)
                         ->get();

        if ($voters->isEmpty()) {
            return redirect()->back()->with('error', 'No voters found for this section.');
        }

        $filename = "voters_credentials_Grade{$grade}_Section{$section}_" . now()->format('Ymd_His') . ".csv";

        return response()->streamDownload(function() use ($voters) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['LRN','Name','PlainPassword']);

            foreach ($voters as $voter) {
                fputcsv($handle, ["'".$voter->lrn, $voter->name, $voter->plain_password]);
            }

            fclose($handle);
        }, $filename);
    }

  
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->back()->with('success', 'Student deleted successfully.');
    }

    public function destroyAll()
    {
        Student::query()->delete();
        return redirect()->back()->with('success', 'All voters have been deleted successfully.');
    }

}
