@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="label" for="enrollment_id">Inscription</label>
        <select class="field" id="enrollment_id" name="enrollment_id" required>
            @foreach ($enrollments as $enrollment)
                <option value="{{ $enrollment->id }}" @selected(old('enrollment_id', $payment->enrollment_id) == $enrollment->id)>
                    {{ $enrollment->registration_number }} - {{ $enrollment->student->full_name }} - solde {{ number_format($enrollment->balance, 0, ',', ' ') }} FCFA
                </option>
            @endforeach
        </select>
    </div>
    <div><label class="label" for="amount">Montant</label><input class="field" id="amount" name="amount" type="number" min="0" step="0.01" value="{{ old('amount', $payment->amount ?: 0) }}" required></div>
    <div><label class="label" for="paid_at">Date</label><input class="field" id="paid_at" name="paid_at" type="date" value="{{ old('paid_at', optional($payment->paid_at)->format('Y-m-d') ?: now()->format('Y-m-d')) }}" required></div>
    <div><label class="label" for="method">Mode</label><select class="field" id="method" name="method">@foreach (['cash' => 'Cash', 'mobile_money' => 'Mobile Money', 'bank' => 'Virement'] as $value => $label)<option value="{{ $value }}" @selected(old('method', $payment->method ?: 'cash') === $value)>{{ $label }}</option>@endforeach</select></div>
    <div><label class="label" for="status">Statut</label><select class="field" id="status" name="status">@foreach (['validated' => 'Valide', 'pending' => 'En attente', 'cancelled' => 'Annule'] as $value => $label)<option value="{{ $value }}" @selected(old('status', $payment->status ?: 'validated') === $value)>{{ $label }}</option>@endforeach</select></div>
    <div><label class="label" for="reference">Reference</label><input class="field" id="reference" name="reference" value="{{ old('reference', $payment->reference) }}"></div>
    <div><label class="label" for="notes">Notes</label><textarea class="field" id="notes" name="notes" rows="3">{{ old('notes', $payment->notes) }}</textarea></div>
</div>

<div class="mt-8 flex gap-3"><button class="btn-primary" type="submit">Enregistrer</button><a href="{{ route('tuition-payments.index') }}" class="btn-secondary">Annuler</a></div>
