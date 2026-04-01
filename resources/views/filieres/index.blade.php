<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full items-center justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-amber-300">Filieres</p>
                <h1 class="mt-2 text-3xl font-bold text-white">Offre pedagogique</h1>
            </div>
            <a href="{{ route('filieres.create') }}" class="btn-primary">Nouvelle filiere</a>
        </div>
    </x-slot>

    <div class="panel overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-stone-400">
                <tr>
                    <th class="px-6 py-3">Nom</th>
                    <th class="px-6 py-3">Code</th>
                    <th class="px-6 py-3">Etat</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($filieres as $filiere)
                    <tr class="text-stone-200">
                        <td class="px-6 py-4">{{ $filiere->name }}</td>
                        <td class="px-6 py-4">{{ $filiere->code }}</td>
                        <td class="px-6 py-4">{{ $filiere->is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('filieres.edit', $filiere) }}" class="btn-secondary px-4 py-2">Modifier</a>
                                <form method="POST" action="{{ route('filieres.destroy', $filiere) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-secondary px-4 py-2" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-6 text-center text-stone-400">Aucune filiere.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
