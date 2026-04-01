@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div><label class="label" for="school_class_id">Classe</label><select class="field" id="school_class_id" name="school_class_id">@foreach ($classes as $class)<option value="{{ $class->id }}" @selected(old('school_class_id', $subject->school_class_id) == $class->id)>{{ $class->name }} / {{ $class->schoolYear->name }}</option>@endforeach</select></div>
    <div><label class="label" for="teacher_id">Enseignant</label><select class="field" id="teacher_id" name="teacher_id"><option value="">Non affecte</option>@foreach ($teachers as $teacher)<option value="{{ $teacher->id }}" @selected(old('teacher_id', $subject->teacher_id) == $teacher->id)>{{ $teacher->full_name }}</option>@endforeach</select></div>
    <div><label class="label" for="name">Nom</label><input class="field" id="name" name="name" value="{{ old('name', $subject->name) }}" required></div>
    <div><label class="label" for="code">Code</label><input class="field" id="code" name="code" value="{{ old('code', $subject->code) }}" required></div>
    <div class="md:col-span-2"><label class="label" for="coefficient">Coefficient</label><input class="field" id="coefficient" name="coefficient" type="number" min="1" max="10" value="{{ old('coefficient', $subject->coefficient ?: 1) }}" required></div>
</div>

<div class="mt-8 flex gap-3"><button class="btn-primary" type="submit">Enregistrer</button><a href="{{ route('subjects.index') }}" class="btn-secondary">Annuler</a></div>
