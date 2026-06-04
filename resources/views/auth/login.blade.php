@extends('layouts.auth')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-slate-100 dark:bg-slate-900 transition-colors duration-200">
    <div class="bg-white dark:bg-slate-800 p-8 rounded-xl shadow-md w-full max-w-md transition-colors duration-200">
        <h1 class="text-2xl font-bold mb-6 dark:text-white">Smart Notes Ai</h1>
        <form method="POST" action="/login">
            @csrf

            <div class="mb-4">
                <label class="block mb-2 dark:text-slate-300">Username</label>
                <input type="text" name="username" class="w-full border rounded-lg px-4 py-2 dark:bg-slate-700 dark:border-slate-600 dark:text-white">
            </div>

            <div class="mb-4">
                <label class="block mb-2 dark:text-slate-300">Password</label>
                <input type="password" name="password" class="w-full border rounded-lg px-4 py-2 dark:bg-slate-700 dark:border-slate-600 dark:text-white">
            </div>

            <x-button class="w-full">
                Login
            </x-button>
        </form>
    </div>
</div>
@endsection
