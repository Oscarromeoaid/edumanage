<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EduManage') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-shell antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
            <div class="mb-6">
                <a href="/">
                    <x-application-logo class="h-20 w-20" />
                </a>
            </div>

            <div class="panel w-full max-w-md overflow-hidden px-6 py-6">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
