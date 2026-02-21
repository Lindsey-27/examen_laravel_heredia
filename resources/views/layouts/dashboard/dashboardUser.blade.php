@extends('layouts.dashboard')
@section('title', 'Dashboard User')

@section('content')
<div class="container mx-auto p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Bienvenue, {{ auth()->user()->name }}</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded shadow" type="submit">
                Se déconnecter
            </button>
        </form>
    </div>

    <!-- Dashboard Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-blue-100 p-4 rounded shadow">
            <h2 class="text-lg font-semibold text-blue-700">Total Dépenses</h2>
            <p class="text-2xl font-bold text-blue-900">{{ number_format($totalExpenses ?? 0, 2) }} €</p>
        </div>
        <div class="bg-green-100 p-4 rounded shadow">
            <h2 class="text-lg font-semibold text-green-700">Budget de ce mois</h2>
            <p class="text-2xl font-bold text-green-900">{{ number_format($monthlyExpenses ?? 0, 2) }} €</p>
        </div>
        <div class="bg-yellow-100 p-4 rounded shadow">
            <h2 class="text-lg font-semibold text-yellow-700">Nombre de dépenses</h2>
            <p class="text-2xl font-bold text-yellow-900">{{ $expenses->count() }}</p>
        </div>
    </div>

    <!-- Filtre des dépenses -->
    <form action="{{ route('dashboard') }}" method="GET" class="mb-6 flex flex-col md:flex-row gap-3">
        <input type="date" name="start_date" placeholder="Start date" class="border rounded px-3 py-2 w-full md:w-auto">
        <input type="date" name="end_date" placeholder="End date" class="border rounded px-3 py-2 w-full md:w-auto">
        <select name="categorie" class="border rounded px-3 py-2 w-full md:w-auto">
            <option value="">Toutes catégories</option>
            <option value="loyer">Loyer</option>
            <option value="nourriture">Nourriture</option>
            <option value="transport">Transport</option>
            <option value="loisirs">Loisirs</option>
            <option value="autre">Autre</option>
        </select>
        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow">
            Filtrer
        </button>
    </form>

    <a href="{{ route('expenses.create') }}" class="btn btn-add mb-4">Ajouter une dépense</a>

    <!-- Tableau des dépenses -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="text-left px-4 py-2 text-gray-700">Actions</th>
                    <th class="text-left px-4 py-2 text-gray-700">Titre</th>
                    <th class="text-left px-4 py-2 text-gray-700">Montant</th>
                    <th class="text-left px-4 py-2 text-gray-700">Catégorie</th>
                    <th class="text-left px-4 py-2 text-gray-700">Date</th>
                    <th class="text-left px-4 py-2 text-gray-700">Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach($expenses as $expense)
                <td>
                    <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-edit">Modifier</a>
                    <form action="{{ route('expenses.destroy', $expense) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete" onclick="return confirm('Supprimer cette dépense ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $expense->titre }}</td>
                    <td class="px-4 py-2">{{ number_format($expense->montant, 2) }} €</td>
                    <td class="px-4 py-2 capitalize">{{ $expense->categorie }}</td>
                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}</td>
                    <td class="px-4 py-2">{{ $expense->description }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection