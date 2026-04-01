@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div><label class="label" for="matricule">Matricule</label><input class="field" id="matricule" name="matricule" value="{{ old('matricule', $student->matricule) }}" required></div>
    <div><label class="label" for="gender">Genre</label><select class="field" id="gender" name="gender">@foreach (['M' => 'Masculin', 'F' => 'Feminin'] as $value => $label)<option value="{{ $value }}" @selected(old('gender', $student->gender) === $value)>{{ $label }}</option>@endforeach</select></div>
    <div><label class="label" for="first_name">Prenom</label><input class="field" id="first_name" name="first_name" value="{{ old('first_name', $student->first_name) }}" required></div>
    <div><label class="label" for="last_name">Nom</label><input class="field" id="last_name" name="last_name" value="{{ old('last_name', $student->last_name) }}" required></div>
    <div><label class="label" for="birth_date">Date de naissance</label><input class="field" id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', optional($student->birth_date)->format('Y-m-d')) }}"></div>
    <div><label class="label" for="admission_date">Date d'admission</label><input class="field" id="admission_date" name="admission_date" type="date" value="{{ old('admission_date', optional($student->admission_date)->format('Y-m-d')) }}"></div>
    <div><label class="label" for="guardian_name">Parent / Tuteur</label><input class="field" id="guardian_name" name="guardian_name" value="{{ old('guardian_name', $student->guardian_name) }}"></div>
    <div><label class="label" for="guardian_phone">Telephone du parent</label><input class="field" id="guardian_phone" name="guardian_phone" value="{{ old('guardian_phone', $student->guardian_phone) }}"></div>
    <div class="md:col-span-2"><label class="label" for="address">Adresse</label><textarea class="field" id="address" name="address" rows="3">{{ old('address', $student->address) }}</textarea></div>
    <div class="md:col-span-2"><label class="label" for="status">Statut</label><select class="field" id="status" name="status">@foreach (['active' => 'Actif', 'graduated' => 'Diplome', 'suspended' => 'Suspendu'] as $value => $label)<option value="{{ $value }}" @selected(old('status', $student->status ?: 'active') === $value)>{{ $label }}</option>@endforeach</select></div>
</div>

<div class="mt-8 flex gap-3"><button class="btn-primary" type="submit">Enregistrer</button><a href="{{ route('students.index') }}" class="btn-secondary">Annuler</a></div>
