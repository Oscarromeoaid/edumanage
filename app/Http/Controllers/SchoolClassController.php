<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\SchoolClass;
use App\Models\SchoolYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function index(): View
    {
        return view('classes.index', [
            'classes' => SchoolClass::query()
                ->with(['schoolYear', 'filiere', 'enrollments'])
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('classes.create', [
            'class' => new SchoolClass(),
            'schoolYears' => SchoolYear::query()->orderByDesc('start_date')->get(),
            'filieres' => Filiere::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_year_id' => ['required', 'exists:school_years,id'],
            'filiere_id' => ['nullable', 'exists:filieres,id'],
            'name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:200'],
        ]);

        SchoolClass::create($validated);

        return redirect()->route('classes.index')->with('success', 'Classe creee.');
    }

    public function edit(SchoolClass $class): View
    {
        return view('classes.edit', [
            'class' => $class,
            'schoolYears' => SchoolYear::query()->orderByDesc('start_date')->get(),
            'filieres' => Filiere::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, SchoolClass $class): RedirectResponse
    {
        $validated = $request->validate([
            'school_year_id' => ['required', 'exists:school_years,id'],
            'filiere_id' => ['nullable', 'exists:filieres,id'],
            'name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:200'],
        ]);

        $class->update($validated);

        return redirect()->route('classes.index')->with('success', 'Classe mise a jour.');
    }

    public function destroy(SchoolClass $class): RedirectResponse
    {
        $class->delete();

        return redirect()->route('classes.index')->with('success', 'Classe supprimee.');
    }
}
