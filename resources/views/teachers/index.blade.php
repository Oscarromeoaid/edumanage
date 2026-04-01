<x-app-layout>
    <x-slot name="header"><div class="flex w-full items-center justify-between gap-4"><div><p class="text-sm uppercase tracking-[0.3em] text-amber-300">Enseignants</p><h1 class="mt-2 text-3xl font-bold text-white">Corps professoral</h1></div><a href="{{ route('teachers.create') }}" class="btn-primary">Nouvel enseignant</a></div></x-slot>
    <div class="panel overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-stone-400"><tr><th class="px-6 py-3">Nom</th><th class="px-6 py-3">Contact</th><th class="px-6 py-3">Specialite</th><th class="px-6 py-3">Matieres</th><th class="px-6 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($teachers as $teacher)
                    <tr class="text-stone-200">
                        <td class="px-6 py-4">{{ $teacher->full_name }}<div class="text-xs text-stone-400">{{ strtoupper($teacher->status) }}</div></td>
                        <td class="px-6 py-4">{{ $teacher->email ?: 'Sans email' }}<div class="text-xs text-stone-400">{{ $teacher->phone ?: 'Sans numero' }}</div></td>
                        <td class="px-6 py-4">{{ $teacher->specialty ?: 'Generaliste' }}</td>
                        <td class="px-6 py-4">{{ $teacher->subjects_count }}</td>
                        <td class="px-6 py-4"><div class="flex justify-end gap-2"><a href="{{ route('teachers.edit', $teacher) }}" class="btn-secondary px-4 py-2">Modifier</a><form method="POST" action="{{ route('teachers.destroy', $teacher) }}">@csrf @method('DELETE')<button class="btn-secondary px-4 py-2" type="submit">Supprimer</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-6 text-center text-stone-400">Aucun enseignant.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
