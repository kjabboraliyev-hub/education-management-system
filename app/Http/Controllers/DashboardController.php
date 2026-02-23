<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            $stats = $this->reportService->getAdminDashboardStats();
            return view('dashboard.admin', compact('stats'));
        } elseif ($user->isTeacher()) {
            $stats = $this->reportService->getTeacherDashboardStats($user->id);
            return view('dashboard.teacher', compact('stats'));
        } else {
            $stats = $this->reportService->getStudentDashboardStats($user->id);
            return view('dashboard.student', compact('stats'));
        }
    }
}
