<x-app-layout>
    <x-slot name="header"><div class="flex w-full items-center justify-between gap-4"><div><p class="text-sm uppercase tracking-[0.3em] text-amber-300">Paiements</p><h1 class="mt-2 text-3xl font-bold text-white">Encaissements</h1></div><a href="{{ route('tuition-payments.create') }}" class="btn-primary">Nouveau paiement</a></div></x-slot>
    <div class="panel overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left text-stone-400"><tr><th class="px-6 py-3">Eleve</th><th class="px-6 py-3">Date</th><th class="px-6 py-3">Montant</th><th class="px-6 py-3">Mode</th><th class="px-6 py-3 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($payments as $payment)
                    <tr class="text-stone-200">
                        <td class="px-6 py-4">{{ $payment->enrollment->student->full_name }}<div class="text-xs text-stone-400">{{ $payment->enrollment->registration_number }}</div></td>
                        <td class="px-6 py-4">{{ $payment->paid_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</td>
                        <td class="px-6 py-4">{{ ucfirst(str_replace('_', ' ', $payment->method)) }}</td>
                        <td class="px-6 py-4"><div class="flex justify-end gap-2"><a href="{{ route('tuition-payments.edit', $payment) }}" class="btn-secondary px-4 py-2">Modifier</a><form method="POST" action="{{ route('tuition-payments.destroy', $payment) }}">@csrf @method('DELETE')<button class="btn-secondary px-4 py-2" type="submit">Supprimer</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-6 text-center text-stone-400">Aucun paiement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
