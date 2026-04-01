<x-app-layout>
    <x-slot name="header"><div class="flex w-full items-center justify-between gap-4"><div><p class="text-sm uppercase tracking-[0.3em] text-amber-300">Matieres</p><h1 class="mt-2 text-3xl font-bold text-white">Plan de cours</h1></div><a href="{{ route('subjects.create') }}" class="btn-primary">Nouvelle matiere</a></div></x-slot>
    <div class="panel overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-stone-400"><tr><th class="px-6 py-3">Matiere</th><th class="px-6 py-3">Classe</th><th class="px-6 py-3">Enseignant</th><th class="px-6 py-3">Coef</th><th class="px-6 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($subjects as $subject)
                    <tr class="text-stone-200">
                        <td class="px-6 py-4">{{ $subject->name }}<div class="text-xs text-stone-400">{{ $subject->code }}</div></td>
                        <td class="px-6 py-4">{{ $subject->schoolClass->name }} / {{ $subject->schoolClass->schoolYear->name }}</td>
                        <td class="px-6 py-4">{{ $subject->teacher?->full_name ?? 'Non affecte' }}</td>
                        <td class="px-6 py-4">{{ $subject->coefficient }}</td>
                        <td class="px-6 py-4"><div class="flex justify-end gap-2"><a href="{{ route('subjects.edit', $subject) }}" class="btn-secondary px-4 py-2">Modifier</a><form method="POST" action="{{ route('subjects.destroy', $subject) }}">@csrf @method('DELETE')<button class="btn-secondary px-4 py-2" type="submit">Supprimer</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-6 text-center text-stone-400">Aucune matiere.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
