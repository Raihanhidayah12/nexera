@extends('layouts.admin')

@section('title', 'Admin Dashboard - NEXERA')

@section('content')
    <header class="mb-8">
        <h1 class="text-2xl font-semibold mb-1">Dashboard</h1>
        <p class="text-xs text-gray-400">Welcome, {{ auth()->user()->name ?? 'Admin' }}</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-slate-900/80 border border-slate-700 rounded-2xl p-6">
            <h2 class="text-lg font-semibold mb-2">Overview</h2>
            <p class="text-sm text-gray-300">
                From here you can manage your landing page components and, later, other content such as projects and clients.
            </p>
        </div>

        <div class="bg-slate-900/80 border border-slate-700 rounded-2xl p-6">
            <h2 class="text-sm font-semibold mb-3">Quick actions</h2>
            <a href="{{ route('admin.home.edit') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-800 hover:bg-slate-700 text-xs font-medium">
                🧩 Manage home components
            </a>
        </div>
    </div>
@endsection

