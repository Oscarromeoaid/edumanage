<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(): View
    {
        return view('subjects.index', [
            'subjects' => Subject::query()
                ->with(['schoolClass.schoolYear', 'teacher'])
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('subjects.create', [
            'subject' => new Subject(),
            'classes' => SchoolClass::query()->with('schoolYear')->orderBy('name')->get(),
            'teachers' => Teacher::query()->orderBy('last_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50'],
            'coefficient' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        Subject::create($validated);

        return redirect()->route('subjects.index')->with('success', 'Matiere creee.');
    }

    public function edit(Subject $subject): View
    {
        return view('subjects.edit', [
            'subject' => $subject,
            'classes' => SchoolClass::query()->with('schoolYear')->orderBy('name')->get(),
            'teachers' => Teacher::query()->orderBy('last_name')->get(),
        ]);
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50'],
            'coefficient' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $subject->update($validated);

        return redirect()->route('subjects.index')->with('success', 'Matiere mise a jour.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Matiere supprimee.');
    }
}
