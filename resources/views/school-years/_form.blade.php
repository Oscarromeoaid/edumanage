@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="label" for="name">Nom</label>
        <input class="field" id="name" name="name" value="{{ old('name', $schoolYear->name) }}" placeholder="2026-2027" required>
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>
    <div>
        <label class="label" for="status">Statut</label>
        <select class="field" id="status" name="status" required>
            @foreach (['planning' => 'Planning', 'active' => 'Active', 'closed' => 'Cloturee'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $schoolYear->status ?: 'planning') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="start_date">Date de debut</label>
        <input class="field" id="start_date" name="start_date" type="date" value="{{ old('start_date', optional($schoolYear->start_date)->format('Y-m-d')) }}" required>
    </div>
    <div>
        <label class="label" for="end_date">Date de fin</label>
        <input class="field" id="end_date" name="end_date" type="date" value="{{ old('end_date', optional($schoolYear->end_date)->format('Y-m-d')) }}" required>
    </div>
</div>

<label class="mt-6 flex items-center gap-3 text-sm text-stone-200">
    <input type="checkbox" name="is_current" value="1" @checked(old('is_current', $schoolYear->is_current))>
    Definir comme annee scolaire active
</label>

<div class="mt-8 flex gap-3">
    <button class="btn-primary" type="submit">Enregistrer</button>
    <a href="{{ route('school-years.index') }}" class="btn-secondary">Annuler</a>
</div>
