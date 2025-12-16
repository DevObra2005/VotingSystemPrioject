<?php

namespace App\Imports;

use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\WithValidation;

class VotersImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError
{
    use SkipsErrors;

    protected $collected;      // successfully inserted voters
    protected $skipped;        // skipped duplicates

    // Required columns
    protected $requiredColumns = ['lrn', 'name', 'grade', 'section'];

    public function __construct(&$collected, &$skipped)
    {
        $this->collected = &$collected;
        $this->skipped = &$skipped;
    }

    
     //Validation rules
    
    public function rules(): array
    {
        return [
            'lrn' => 'required|numeric',
            'name' => 'required|string',
            'grade' => 'required|integer',
            'section' => 'required|string',
        ];
    }

   
     //Optional: clean data before validation
    
    public function prepareForValidation($data, $index)
    {
        return $data;
    }

  
     //Map Excel row to Student model
    
    public function model(array $row)
    {
        // Check required columns exist
        foreach ($this->requiredColumns as $col) {
            if (!array_key_exists($col, $row)) {
                throw new \Exception("Invalid Excel format: missing column '{$col}'");
            }
        }

        $lrn = trim($row['lrn'] ?? '');
        $name = trim($row['name'] ?? '');
        $grade = trim($row['grade'] ?? '');
        $section = trim($row['section'] ?? '');

        if (!$lrn || !$name) return null; // skip invalid rows

        // Skip duplicates and record skipped LRNs
        if (Student::where('lrn', $lrn)->exists()) {
            $this->skipped[] = $lrn;
            return null;
        }

        // Generate plaintext password
        $plainPassword = 'PTO' . substr($lrn, -4) . substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 3);

        // Collect successfully imported data
        $this->collected[] = [
            'lrn' => $lrn,
            'name' => $name,
            'grade' => $grade,
            'section' => $section,
            'plain_password' => $plainPassword,
        ];

        return new Student([
            'lrn' => $lrn,
            'name' => $name,
            'grade' => $grade,
            'section' => $section,
            'password' => Hash::make($plainPassword),
            'plain_password' => $plainPassword,
        ]);
    }
}
