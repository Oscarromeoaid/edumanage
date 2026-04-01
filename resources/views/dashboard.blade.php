<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-amber-300">Dashboard</p>
            <h1 class="mt-2 text-3xl font-bold text-white">Pilotage de l'etablissement</h1>
            <p class="mt-2 text-sm text-stone-400">
                {{ $currentYear?->name ? 'Annee active : '.$currentYear->name : 'Aucune annee scolaire active pour le moment.' }}
            </p>
        </div>
    </x-slot>

    <div class="space-y-8">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <div class="stat-card">
                <div class="text-xs uppercase tracking-[0.25em] text-stone-400">Eleves</div>
                <div class="mt-3 text-4xl font-bold text-white">{{ $stats['students'] }}</div>
            </div>
            <div class="stat-card">
                <div class="text-xs uppercase tracking-[0.25em] text-stone-400">Enseignants</div>
                <div class="mt-3 text-4xl font-bold text-white">{{ $stats['teachers'] }}</div>
            </div>
            <div class="stat-card">
                <div class="text-xs uppercase tracking-[0.25em] text-stone-400">Classes</div>
                <div class="mt-3 text-4xl font-bold text-white">{{ $stats['classes'] }}</div>
            </div>
            <div class="stat-card">
                <div class="text-xs uppercase tracking-[0.25em] text-stone-400">Matieres</div>
                <div class="mt-3 text-4xl font-bold text-white">{{ $stats['subjects'] }}</div>
            </div>
            <div class="stat-card">
                <div class="text-xs uppercase tracking-[0.25em] text-stone-400">Inscriptions</div>
                <div class="mt-3 text-4xl font-bold text-white">{{ $stats['enrollments'] }}</div>
            </div>
            <div class="stat-card">
                <div class="text-xs uppercase tracking-[0.25em] text-stone-400">Paiements encaisses</div>
                <div class="mt-3 text-4xl font-bold text-white">{{ number_format($stats['payments'], 0, ',', ' ') }} FCFA</div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="panel overflow-hidden">
                <div class="border-b border-white/10 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">Dernieres inscriptions</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-white/5 text-left text-stone-400">
                            <tr>
                                <th class="px-6 py-3 font-medium">Eleve</th>
                                <th class="px-6 py-3 font-medium">Classe</th>
                                <th class="px-6 py-3 font-medium">Annee</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse ($recentEnrollments as $enrollment)
                                <tr class="text-stone-200">
                                    <td class="px-6 py-4">{{ $enrollment->student->full_name }}</td>
                                    <td class="px-6 py-4">{{ $enrollment->schoolClass->name }}</td>
                                    <td class="px-6 py-4">{{ $enrollment->schoolYear->name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-6 text-center text-stone-400">Aucune inscription recente.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="panel overflow-hidden">
                <div class="border-b border-white/10 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">Derniers paiements</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-white/5 text-left text-stone-400">
                            <tr>
                                <th class="px-6 py-3 font-medium">Eleve</th>
                                <th class="px-6 py-3 font-medium">Date</th>
                                <th class="px-6 py-3 font-medium">Montant</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse ($recentPayments as $payment)
                                <tr class="text-stone-200">
                                    <td class="px-6 py-4">{{ $payment->enrollment->student->full_name }}</td>
                                    <td class="px-6 py-4">{{ $payment->paid_at->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-6 text-center text-stone-400">Aucun paiement recent.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
