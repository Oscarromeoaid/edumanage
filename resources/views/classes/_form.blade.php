@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="label" for="school_year_id">Annee scolaire</label>
        <select class="field" id="school_year_id" name="school_year_id" required>
            @foreach ($schoolYears as $schoolYear)
                <option value="{{ $schoolYear->id }}" @selected(old('school_year_id', $class->school_year_id) == $schoolYear->id)>{{ $schoolYear->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="filiere_id">Filiere</label>
        <select class="field" id="filiere_id" name="filiere_id">
            <option value="">Aucune</option>
            @foreach ($filieres as $filiere)
                <option value="{{ $filiere->id }}" @selected(old('filiere_id', $class->filiere_id) == $filiere->id)>{{ $filiere->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label" for="name">Nom de classe</label>
        <input class="field" id="name" name="name" value="{{ old('name', $class->name) }}" required>
    </div>
    <div>
        <label class="label" for="level">Niveau</label>
        <input class="field" id="level" name="level" value="{{ old('level', $class->level) }}" placeholder="6e, 1ere, Terminale..." required>
    </div>
    <div>
        <label class="label" for="room">Salle</label>
        <input class="field" id="room" name="room" value="{{ old('room', $class->room) }}">
    </div>
    <div>
        <label class="label" for="capacity">Capacite</label>
        <input class="field" id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity', $class->capacity ?: 35) }}" required>
    </div>
</div>

<div class="mt-8 flex gap-3">
    <button class="btn-primary" type="submit">Enregistrer</button>
    <a href="{{ route('classes.index') }}" class="btn-secondary">Annuler</a>
</div>
