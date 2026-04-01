<?php

namespace App\Http\Controllers;

use App\Models\SchoolYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolYearController extends Controller
{
    public function index(): View
    {
        return view('school-years.index', [
            'schoolYears' => SchoolYear::query()
                ->orderByDesc('is_current')
                ->orderByDesc('start_date')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('school-years.create', [
            'schoolYear' => new SchoolYear(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:school_years,name'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'status' => ['required', 'string', 'max:50'],
            'is_current' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('is_current')) {
            SchoolYear::query()->update(['is_current' => false]);
        }

        SchoolYear::create([
            ...$validated,
            'is_current' => $request->boolean('is_current'),
        ]);

        return redirect()->route('school-years.index')->with('success', 'Annee scolaire creee.');
    }

    public function edit(SchoolYear $schoolYear): View
    {
        return view('school-years.edit', compact('schoolYear'));
    }

    public function update(Request $request, SchoolYear $schoolYear): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:school_years,name,'.$schoolYear->id],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'status' => ['required', 'string', 'max:50'],
            'is_current' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('is_current')) {
            SchoolYear::query()->whereKeyNot($schoolYear->id)->update(['is_current' => false]);
        }

        $schoolYear->update([
            ...$validated,
            'is_current' => $request->boolean('is_current'),
        ]);

        return redirect()->route('school-years.index')->with('success', 'Annee scolaire mise a jour.');
    }

    public function destroy(SchoolYear $schoolYear): RedirectResponse
    {
        $schoolYear->delete();

        return redirect()->route('school-years.index')->with('success', 'Annee scolaire supprimee.');
    }
}
