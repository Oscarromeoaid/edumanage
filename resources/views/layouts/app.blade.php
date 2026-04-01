<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EduManage') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="app-shell">
            @include('layouts.navigation')

            <main class="mx-auto max-w-7xl px-4 pb-10 pt-8 sm:px-6 lg:px-8">
                @isset($header)
                    <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                        <div>
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                <x-flash-message />

                {{ $slot }}
            </main>
        </div>
    </body>
</html>
