<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function exportStudents(Request $request)
    {
        return $this->reportService->exportStudentsToExcel($request->only('search'));
    }

    public function exportGrades(Request $request)
    {
        return $this->reportService->exportGradesToExcel($request->course_id);
    }

    public function studentTranscript($id)
    {
        return $this->reportService->generateStudentTranscriptPDF($id);
    }

    public function courseReport($id)
    {
        return $this->reportService->generateCourseReportPDF($id);
    }
}
