@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <h2 class="text-3xl font-bold mb-2">
        Kuis AI
    </h2>

    <p class="text-slate-600 dark:text-slate-400 mb-6">
        Jawablah pertanyaan berikut sesuai dengan materi yang telah dipelajari.
    </p>

    <x-card>
        <h3 class="font-semibold mb-4">
            Pertanyaan 1
        </h3>

        <p class="mb-4">
            Apa fungsi utama Composer dalam pengembangan aplikasi PHP?
        </p>

        <div class="space-y-3">
            <div class="p-3 border rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors cursor-pointer dark:border-slate-700">A. Mengelola dependensi dan package PHP</div>
            <div class="p-3 border rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors cursor-pointer dark:border-slate-700">B. Runtime bawaan untuk menjalankan aplikasi Node.js</div>
            <div class="p-3 border rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors cursor-pointer dark:border-slate-700">C. Package manager khusus JavaScript</div>
            <div class="p-3 border rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors cursor-pointer dark:border-slate-700">D. Framework untuk membangun aplikasi web</div>
        </div>
    </x-card>
</div>
@endsection
