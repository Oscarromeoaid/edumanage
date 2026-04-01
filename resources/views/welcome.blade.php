<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>EduManage</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-shell">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <x-application-logo class="h-12 w-12" />
                    <div>
                        <div class="text-sm font-medium uppercase tracking-[0.3em] text-amber-300">EduManage</div>
                        <div class="text-sm text-stone-400">Gestion d'ecole privee</div>
                    </div>
                </div>

                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">Aller au dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary">Connexion</a>
                @endauth
            </div>

            <section class="grid gap-10 py-16 lg:grid-cols-[1.15fr_0.85fr] lg:py-24">
                <div class="space-y-8">
                    <span class="inline-flex rounded-full border border-amber-300/30 bg-amber-300/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-amber-200">
                        Projet portfolio Laravel
                    </span>

                    <div class="space-y-5">
                        <h1 class="max-w-4xl text-5xl font-bold tracking-tight text-white md:text-7xl">
                            Une base serieuse pour piloter une ecole privee.
                        </h1>
                        <p class="max-w-2xl text-lg leading-8 text-stone-300">
                            EduManage centralise les eleves, enseignants, classes, inscriptions, matieres et paiements.
                            Le socle est pense pour evoluer ensuite vers les notes, bulletins et presences.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-4">
                        @auth
                            <a href="{{ route('students.index') }}" class="btn-primary">Voir les eleves</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary">Se connecter</a>
                        @endauth
                        <a href="https://laravel.com" target="_blank" rel="noreferrer" class="btn-secondary">Stack Laravel</a>
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <div class="panel p-5">
                            <div class="text-xs uppercase tracking-[0.3em] text-stone-400">Modules</div>
                            <div class="mt-3 text-3xl font-bold text-white">8</div>
                            <p class="mt-2 text-sm text-stone-400">Eleves, classes, paiements, inscriptions et plus.</p>
                        </div>
                        <div class="panel p-5">
                            <div class="text-xs uppercase tracking-[0.3em] text-stone-400">Roles</div>
                            <div class="mt-3 text-3xl font-bold text-white">4</div>
                            <p class="mt-2 text-sm text-stone-400">Admin, secretaire, comptable et enseignant.</p>
                        </div>
                        <div class="panel p-5">
                            <div class="text-xs uppercase tracking-[0.3em] text-stone-400">Vision</div>
                            <div class="mt-3 text-3xl font-bold text-white">V1</div>
                            <p class="mt-2 text-sm text-stone-400">Pret pour etre enrichi avec notes et bulletins.</p>
                        </div>
                    </div>
                </div>

                <div class="panel relative overflow-hidden p-8">
                    <div class="absolute -right-14 top-8 h-36 w-36 rounded-full bg-sky-300/20 blur-3xl"></div>
                    <div class="absolute -left-10 bottom-8 h-36 w-36 rounded-full bg-amber-300/20 blur-3xl"></div>

                    <div class="relative space-y-5">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="text-xs uppercase tracking-[0.25em] text-stone-400">Flux principal</div>
                            <ul class="mt-4 space-y-3 text-sm text-stone-200">
                                <li>1. Creer l'annee scolaire active</li>
                                <li>2. Ouvrir filieres et classes</li>
                                <li>3. Enregistrer enseignants et eleves</li>
                                <li>4. Finaliser les inscriptions</li>
                                <li>5. Suivre les frais de scolarite</li>
                            </ul>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-stone-900/70 p-5">
                            <div class="text-xs uppercase tracking-[0.25em] text-stone-400">Prochaine etape logique</div>
                            <p class="mt-3 text-sm leading-7 text-stone-300">
                                Ajouter les modules de notes, moyennes, classement et bulletins PDF sur ce socle.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </body>
</html>
