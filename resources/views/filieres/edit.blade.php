<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-amber-300">Filieres</p>
            <h1 class="mt-2 text-3xl font-bold text-white">Modifier {{ $filiere->name }}</h1>
        </div>
    </x-slot>
    <div class="panel p-6">
        <form method="POST" action="{{ route('filieres.update', $filiere) }}">
            @method('PUT')
            @include('filieres._form')
        </form>
    </div>
</x-app-layout>
