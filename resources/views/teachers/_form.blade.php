@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div><label class="label" for="first_name">Prenom</label><input class="field" id="first_name" name="first_name" value="{{ old('first_name', $teacher->first_name) }}" required></div>
    <div><label class="label" for="last_name">Nom</label><input class="field" id="last_name" name="last_name" value="{{ old('last_name', $teacher->last_name) }}" required></div>
    <div><label class="label" for="email">Email</label><input class="field" id="email" name="email" type="email" value="{{ old('email', $teacher->email) }}"></div>
    <div><label class="label" for="phone">Telephone</label><input class="field" id="phone" name="phone" value="{{ old('phone', $teacher->phone) }}"></div>
    <div><label class="label" for="specialty">Specialite</label><input class="field" id="specialty" name="specialty" value="{{ old('specialty', $teacher->specialty) }}"></div>
    <div><label class="label" for="hire_date">Date d'embauche</label><input class="field" id="hire_date" name="hire_date" type="date" value="{{ old('hire_date', optional($teacher->hire_date)->format('Y-m-d')) }}"></div>
    <div class="md:col-span-2"><label class="label" for="status">Statut</label><select class="field" id="status" name="status">@foreach (['active' => 'Actif', 'on_leave' => 'En conge', 'inactive' => 'Inactif'] as $value => $label)<option value="{{ $value }}" @selected(old('status', $teacher->status ?: 'active') === $value)>{{ $label }}</option>@endforeach</select></div>
</div>

<div class="mt-8 flex gap-3"><button class="btn-primary" type="submit">Enregistrer</button><a href="{{ route('teachers.index') }}" class="btn-secondary">Annuler</a></div>
