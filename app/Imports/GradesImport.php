<?php

namespace App\Imports;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GradesImport implements ToCollection, WithHeadingRow
{
    protected $moduleId; // This will be a UUID string now
    public function __construct($moduleId) { $this->moduleId = $moduleId; }

    public function collection(Collection $rows) {
        foreach ($rows as $row) {
            // We still match by the custom student_id_number string, not the UUID
            $student = User::where('student_id_number', $row['student_id'])->first();
            if ($student) {
                Grade::updateOrCreate(
                    ['user_id' => $student->id, 'module_id' => $this->moduleId],
                    ['score' => $row['score'], 'feedback' => $row['feedback'] ?? null]
                );
            }
        }
    }
}