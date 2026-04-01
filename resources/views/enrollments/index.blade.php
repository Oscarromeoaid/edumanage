<x-app-layout>
    <x-slot name="header"><div class="flex w-full items-center justify-between gap-4"><div><p class="text-sm uppercase tracking-[0.3em] text-amber-300">Inscriptions</p><h1 class="mt-2 text-3xl font-bold text-white">Suivi des inscriptions</h1></div><a href="{{ route('enrollments.create') }}" class="btn-primary">Nouvelle inscription</a></div></x-slot>
    <div class="panel overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-stone-400"><tr><th class="px-6 py-3">Ref</th><th class="px-6 py-3">Eleve</th><th class="px-6 py-3">Classe</th><th class="px-6 py-3">Solde</th><th class="px-6 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($enrollments as $enrollment)
                    <tr class="text-stone-200">
                        <td class="px-6 py-4">{{ $enrollment->registration_number }}<div class="text-xs text-stone-400">{{ strtoupper($enrollment->status) }}</div></td>
                        <td class="px-6 py-4">{{ $enrollment->student->full_name }}</td>
                        <td class="px-6 py-4">{{ $enrollment->schoolClass->name }} / {{ $enrollment->schoolYear->name }}</td>
                        <td class="px-6 py-4">{{ number_format($enrollment->balance, 0, ',', ' ') }} FCFA</td>
                        <td class="px-6 py-4"><div class="flex justify-end gap-2"><a href="{{ route('enrollments.edit', $enrollment) }}" class="btn-secondary px-4 py-2">Modifier</a><form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}">@csrf @method('DELETE')<button class="btn-secondary px-4 py-2" type="submit">Supprimer</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-6 text-center text-stone-400">Aucune inscription.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
