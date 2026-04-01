<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full items-center justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-amber-300">Annees scolaires</p>
                <h1 class="mt-2 text-3xl font-bold text-white">Calendrier academique</h1>
            </div>
            <a href="{{ route('school-years.create') }}" class="btn-primary">Nouvelle annee</a>
        </div>
    </x-slot>

    <div class="panel overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-stone-400">
                <tr>
                    <th class="px-6 py-3">Nom</th>
                    <th class="px-6 py-3">Periode</th>
                    <th class="px-6 py-3">Statut</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($schoolYears as $schoolYear)
                    <tr class="text-stone-200">
                        <td class="px-6 py-4">
                            {{ $schoolYear->name }}
                            @if ($schoolYear->is_current)
                                <span class="ml-2 rounded-full bg-emerald-400/15 px-2 py-1 text-xs text-emerald-200">Active</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $schoolYear->start_date->format('d/m/Y') }} - {{ $schoolYear->end_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 uppercase tracking-[0.2em] text-stone-400">{{ $schoolYear->status }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('school-years.edit', $schoolYear) }}" class="btn-secondary px-4 py-2">Modifier</a>
                                <form method="POST" action="{{ route('school-years.destroy', $schoolYear) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-secondary px-4 py-2" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-center text-stone-400">Aucune annee scolaire.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
