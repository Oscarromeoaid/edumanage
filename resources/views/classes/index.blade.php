<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full items-center justify-between gap-4">
            <div><p class="text-sm uppercase tracking-[0.3em] text-amber-300">Classes</p><h1 class="mt-2 text-3xl font-bold text-white">Structure des classes</h1></div>
            <a href="{{ route('classes.create') }}" class="btn-primary">Nouvelle classe</a>
        </div>
    </x-slot>
    <div class="panel overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-stone-400"><tr><th class="px-6 py-3">Classe</th><th class="px-6 py-3">Annee</th><th class="px-6 py-3">Filiere</th><th class="px-6 py-3">Effectif</th><th class="px-6 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($classes as $class)
                    <tr class="text-stone-200">
                        <td class="px-6 py-4">{{ $class->name }}<div class="text-xs text-stone-400">{{ $class->level }}{{ $class->room ? ' - Salle '.$class->room : '' }}</div></td>
                        <td class="px-6 py-4">{{ $class->schoolYear->name }}</td>
                        <td class="px-6 py-4">{{ $class->filiere?->name ?? 'Generale' }}</td>
                        <td class="px-6 py-4">{{ $class->enrollments->count() }} / {{ $class->capacity }}</td>
                        <td class="px-6 py-4"><div class="flex justify-end gap-2"><a href="{{ route('classes.edit', $class) }}" class="btn-secondary px-4 py-2">Modifier</a><form method="POST" action="{{ route('classes.destroy', $class) }}">@csrf @method('DELETE')<button class="btn-secondary px-4 py-2" type="submit">Supprimer</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-6 text-center text-stone-400">Aucune classe.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
