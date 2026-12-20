<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Доступ запрещён | {{ config('app.name', 'SteelLine') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-zinc-50 p-6 text-zinc-900 antialiased dark:bg-zinc-900 dark:text-zinc-100">
    <div class="w-full max-w-md rounded-2xl border border-zinc-200 bg-white p-8 text-center shadow-sm dark:border-zinc-800 dark:bg-zinc-950">
        <div class="mx-auto mb-4 flex size-12 items-center justify-center rounded-xl bg-red-50 text-red-600 dark:bg-red-950/50 dark:text-red-400">
            <svg class="size-6" xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
        </div>

        <p class="mb-1 text-sm font-semibold tracking-wider text-red-600 uppercase dark:text-red-400">Ошибка 403</p>
        <h1 class="mb-2 text-2xl font-bold tracking-tight">Доступ запрещён</h1>
        <p class="mb-6 text-sm text-zinc-500 dark:text-zinc-400">
            {{ $exception->getMessage() ?: 'У вас недостаточно прав для просмотра этой страницы.' }}
        </p>

        <a href="{{ route('home') }}"
           class="inline-flex w-full items-center justify-center rounded-lg bg-zinc-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200">
            Вернуться на главную
        </a>
    </div>
</body>
</html>
