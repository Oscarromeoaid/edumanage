<x-app-layout>
    <x-slot name="header"><div class="flex w-full items-center justify-between gap-4"><div><p class="text-sm uppercase tracking-[0.3em] text-amber-300">Eleves</p><h1 class="mt-2 text-3xl font-bold text-white">Population scolaire</h1></div><a href="{{ route('students.create') }}" class="btn-primary">Nouvel eleve</a></div></x-slot>
    <div class="panel overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-stone-400"><tr><th class="px-6 py-3">Eleve</th><th class="px-6 py-3">Matricule</th><th class="px-6 py-3">Parent</th><th class="px-6 py-3">Inscriptions</th><th class="px-6 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($students as $student)
                    <tr class="text-stone-200">
                        <td class="px-6 py-4">{{ $student->full_name }}<div class="text-xs text-stone-400">{{ strtoupper($student->status) }}</div></td>
                        <td class="px-6 py-4">{{ $student->matricule }}</td>
                        <td class="px-6 py-4">{{ $student->guardian_name ?: 'Non renseigne' }}<div class="text-xs text-stone-400">{{ $student->guardian_phone ?: 'Sans numero' }}</div></td>
                        <td class="px-6 py-4">{{ $student->enrollments_count }}</td>
                        <td class="px-6 py-4"><div class="flex justify-end gap-2"><a href="{{ route('students.edit', $student) }}" class="btn-secondary px-4 py-2">Modifier</a><form method="POST" action="{{ route('students.destroy', $student) }}">@csrf @method('DELETE')<button class="btn-secondary px-4 py-2" type="submit">Supprimer</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-6 text-center text-stone-400">Aucun eleve.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
