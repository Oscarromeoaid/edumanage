<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\TuitionPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TuitionPaymentController extends Controller
{
    public function index(): View
    {
        return view('tuition-payments.index', [
            'payments' => TuitionPayment::query()
                ->with('enrollment.student')
                ->latest('paid_at')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('tuition-payments.create', [
            'payment' => new TuitionPayment(),
            'enrollments' => Enrollment::query()
                ->with(['student', 'schoolClass', 'payments'])
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'enrollment_id' => ['required', 'exists:enrollments,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'paid_at' => ['required', 'date'],
            'method' => ['required', 'string', 'max:50'],
            'status' => ['required', 'string', 'max:50'],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        TuitionPayment::create($validated);

        return redirect()->route('tuition-payments.index')->with('success', 'Paiement enregistre.');
    }

    public function edit(TuitionPayment $tuitionPayment): View
    {
        return view('tuition-payments.edit', [
            'payment' => $tuitionPayment,
            'enrollments' => Enrollment::query()
                ->with(['student', 'schoolClass', 'payments'])
                ->latest()
                ->get(),
        ]);
    }

    public function update(Request $request, TuitionPayment $tuitionPayment): RedirectResponse
    {
        $validated = $request->validate([
            'enrollment_id' => ['required', 'exists:enrollments,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'paid_at' => ['required', 'date'],
            'method' => ['required', 'string', 'max:50'],
            'status' => ['required', 'string', 'max:50'],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $tuitionPayment->update($validated);

        return redirect()->route('tuition-payments.index')->with('success', 'Paiement mis a jour.');
    }

    public function destroy(TuitionPayment $tuitionPayment): RedirectResponse
    {
        $tuitionPayment->delete();

        return redirect()->route('tuition-payments.index')->with('success', 'Paiement supprime.');
    }
}
