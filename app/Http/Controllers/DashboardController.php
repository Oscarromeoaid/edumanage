<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TuitionPayment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'currentYear' => SchoolYear::query()->where('is_current', true)->first(),
            'stats' => [
                'students' => Student::count(),
                'teachers' => Teacher::count(),
                'classes' => SchoolClass::count(),
                'subjects' => Subject::count(),
                'enrollments' => Enrollment::count(),
                'payments' => TuitionPayment::sum('amount'),
            ],
            'recentEnrollments' => Enrollment::query()
                ->with(['student', 'schoolClass', 'schoolYear'])
                ->latest()
                ->take(5)
                ->get(),
            'recentPayments' => TuitionPayment::query()
                ->with('enrollment.student')
                ->latest('paid_at')
                ->take(5)
                ->get(),
        ]);
    }
}
