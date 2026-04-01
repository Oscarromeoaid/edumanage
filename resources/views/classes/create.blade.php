<x-app-layout>
    <x-slot name="header"><div><p class="text-sm uppercase tracking-[0.3em] text-amber-300">Classes</p><h1 class="mt-2 text-3xl font-bold text-white">Nouvelle classe</h1></div></x-slot>
    <div class="panel p-6"><form method="POST" action="{{ route('classes.store') }}">@include('classes._form')</form></div>
</x-app-layout>
