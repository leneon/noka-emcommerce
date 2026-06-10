@extends('layouts.admin')
@section('title', 'Paramètres')
@section('content')
<div class="px-5 py-6 lg:px-10 lg:py-8 space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Paramètres</h1>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-xl">
        <h2 class="text-base font-bold text-gray-800 mb-4">Informations du compte</h2>
        <div class="space-y-2 text-sm">
            <div class="flex gap-3"><span class="text-gray-500 w-28 flex-shrink-0">Nom :</span><span class="font-medium text-gray-900">{{ auth()->user()->full_name }}</span></div>
            <div class="flex gap-3"><span class="text-gray-500 w-28 flex-shrink-0">Email :</span><span class="font-medium text-gray-900">{{ auth()->user()->email }}</span></div>
            <div class="flex gap-3"><span class="text-gray-500 w-28 flex-shrink-0">Rôle :</span><span class="font-medium text-gray-900">{{ auth()->user()->role?->name ?? '—' }}</span></div>
            <div class="flex gap-3"><span class="text-gray-500 w-28 flex-shrink-0">Statut :</span><span class="font-medium text-gray-900">{{ auth()->user()->worker_status }}</span></div>
        </div>
    </div>
</div>
@endsection
