<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FiliereController extends Controller
{
    public function index(): View
    {
        return view('filieres.index', [
            'filieres' => Filiere::query()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('filieres.create', ['filiere' => new Filiere()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:filieres,code'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Filiere::create([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('filieres.index')->with('success', 'Filiere creee.');
    }

    public function edit(Filiere $filiere): View
    {
        return view('filieres.edit', compact('filiere'));
    }

    public function update(Request $request, Filiere $filiere): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:filieres,code,'.$filiere->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $filiere->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('filieres.index')->with('success', 'Filiere mise a jour.');
    }

    public function destroy(Filiere $filiere): RedirectResponse
    {
        $filiere->delete();

        return redirect()->route('filieres.index')->with('success', 'Filiere supprimee.');
    }
}
