<?php

namespace App\Exports;

use App\Models\Grade;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GradesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $courseId;

    public function __construct($courseId = null)
    {
        $this->courseId = $courseId;
    }

    public function collection()
    {
        $query = Grade::with(['student', 'course', 'gradedBy']);

        if ($this->courseId) {
            $query->where('course_id', $this->courseId);
        }

        return $query->orderBy('course_id')->orderBy('grade', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Student Name',
            'Student Email',
            'Course Code',
            'Course Name',
            'Numeric Grade',
            'Letter Grade',
            'Remarks',
            'Graded By',
            'Graded At',
        ];
    }

    public function map($grade): array
    {
        return [
            $grade->student->name,
            $grade->student->email,
            $grade->course->code,
            $grade->course->name,
            $grade->grade,
            $grade->letter_grade,
            $grade->remarks ?? 'N/A',
            $grade->gradedBy->name,
            $grade->graded_at->format('Y-m-d H:i:s'),
        ];
    }
}
