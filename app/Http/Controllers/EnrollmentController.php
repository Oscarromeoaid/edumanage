<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\SchoolYear;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(): View
    {
        return view('enrollments.index', [
            'enrollments' => Enrollment::query()
                ->with(['student', 'schoolClass', 'schoolYear', 'payments'])
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('enrollments.create', [
            'enrollment' => new Enrollment(),
            'students' => Student::query()->orderBy('last_name')->get(),
            'classes' => SchoolClass::query()->with('schoolYear')->orderBy('name')->get(),
            'schoolYears' => SchoolYear::query()->orderByDesc('start_date')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'registration_number' => ['required', 'string', 'max:50', 'unique:enrollments,registration_number'],
            'student_id' => ['required', 'exists:students,id'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'school_year_id' => ['required', 'exists:school_years,id'],
            'enrolled_at' => ['required', 'date'],
            'status' => ['required', 'string', 'max:50'],
            'tuition_amount' => ['required', 'numeric', 'min:0'],
            'scholarship_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        Enrollment::create([
            ...$validated,
            'scholarship_amount' => $validated['scholarship_amount'] ?? 0,
        ]);

        return redirect()->route('enrollments.index')->with('success', 'Inscription creee.');
    }

    public function edit(Enrollment $enrollment): View
    {
        return view('enrollments.edit', [
            'enrollment' => $enrollment,
            'students' => Student::query()->orderBy('last_name')->get(),
            'classes' => SchoolClass::query()->with('schoolYear')->orderBy('name')->get(),
            'schoolYears' => SchoolYear::query()->orderByDesc('start_date')->get(),
        ]);
    }

    public function update(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $validated = $request->validate([
            'registration_number' => ['required', 'string', 'max:50', 'unique:enrollments,registration_number,'.$enrollment->id],
            'student_id' => ['required', 'exists:students,id'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'school_year_id' => ['required', 'exists:school_years,id'],
            'enrolled_at' => ['required', 'date'],
            'status' => ['required', 'string', 'max:50'],
            'tuition_amount' => ['required', 'numeric', 'min:0'],
            'scholarship_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $enrollment->update([
            ...$validated,
            'scholarship_amount' => $validated['scholarship_amount'] ?? 0,
        ]);

        return redirect()->route('enrollments.index')->with('success', 'Inscription mise a jour.');
    }

    public function destroy(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')->with('success', 'Inscription supprimee.');
    }
}
