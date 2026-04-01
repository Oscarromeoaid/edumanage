@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="label" for="name">Nom</label>
        <input class="field" id="name" name="name" value="{{ old('name', $filiere->name) }}" required>
    </div>
    <div>
        <label class="label" for="code">Code</label>
        <input class="field" id="code" name="code" value="{{ old('code', $filiere->code) }}" required>
    </div>
</div>

<div class="mt-6">
    <label class="label" for="description">Description</label>
    <textarea class="field" id="description" name="description" rows="4">{{ old('description', $filiere->description) }}</textarea>
</div>

<label class="mt-6 flex items-center gap-3 text-sm text-stone-200">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $filiere->is_active ?? true))>
    Filiere active
</label>

<div class="mt-8 flex gap-3">
    <button class="btn-primary" type="submit">Enregistrer</button>
    <a href="{{ route('filieres.index') }}" class="btn-secondary">Annuler</a>
</div>
