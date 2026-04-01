@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div><label class="label" for="registration_number">Numero d'inscription</label><input class="field" id="registration_number" name="registration_number" value="{{ old('registration_number', $enrollment->registration_number) }}" required></div>
    <div><label class="label" for="enrolled_at">Date d'inscription</label><input class="field" id="enrolled_at" name="enrolled_at" type="date" value="{{ old('enrolled_at', optional($enrollment->enrolled_at)->format('Y-m-d') ?: now()->format('Y-m-d')) }}" required></div>
    <div><label class="label" for="student_id">Eleve</label><select class="field" id="student_id" name="student_id" required>@foreach ($students as $student)<option value="{{ $student->id }}" @selected(old('student_id', $enrollment->student_id) == $student->id)>{{ $student->full_name }} - {{ $student->matricule }}</option>@endforeach</select></div>
    <div><label class="label" for="school_class_id">Classe</label><select class="field" id="school_class_id" name="school_class_id" required>@foreach ($classes as $class)<option value="{{ $class->id }}" @selected(old('school_class_id', $enrollment->school_class_id) == $class->id)>{{ $class->name }} / {{ $class->schoolYear->name }}</option>@endforeach</select></div>
    <div><label class="label" for="school_year_id">Annee scolaire</label><select class="field" id="school_year_id" name="school_year_id" required>@foreach ($schoolYears as $schoolYear)<option value="{{ $schoolYear->id }}" @selected(old('school_year_id', $enrollment->school_year_id) == $schoolYear->id)>{{ $schoolYear->name }}</option>@endforeach</select></div>
    <div><label class="label" for="status">Statut</label><select class="field" id="status" name="status">@foreach (['active' => 'Active', 'pending' => 'En attente', 'cancelled' => 'Annulee'] as $value => $label)<option value="{{ $value }}" @selected(old('status', $enrollment->status ?: 'active') === $value)>{{ $label }}</option>@endforeach</select></div>
    <div><label class="label" for="tuition_amount">Montant scolarite</label><input class="field" id="tuition_amount" name="tuition_amount" type="number" step="0.01" min="0" value="{{ old('tuition_amount', $enrollment->tuition_amount ?: 0) }}" required></div>
    <div><label class="label" for="scholarship_amount">Bourse / remise</label><input class="field" id="scholarship_amount" name="scholarship_amount" type="number" step="0.01" min="0" value="{{ old('scholarship_amount', $enrollment->scholarship_amount ?: 0) }}"></div>
</div>

<div class="mt-8 flex gap-3"><button class="btn-primary" type="submit">Enregistrer</button><a href="{{ route('enrollments.index') }}" class="btn-secondary">Annuler</a></div>
