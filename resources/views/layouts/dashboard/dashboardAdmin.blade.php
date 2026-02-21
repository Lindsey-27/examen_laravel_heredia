@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container mx-auto p-4">

    <h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>

    <!-- Bouton de déconnexion -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="mb-6 bg-red-500 text-white px-3 py-2 rounded">Se déconnecter</button>
    </form>

    <!-- Formulaire de filtre des dépenses -->
    <h2 class="font-semibold mb-2">Filtrer les dépenses</h2>
    <form action="{{ route('dashboard') }}" method="GET" class="mb-6 flex flex-col md:flex-row gap-3">
        <input type="date" name="start_date" placeholder="Start date" class="border rounded px-3 py-2" value="{{ request('start_date') }}">
        <input type="date" name="end_date" placeholder="End date" class="border rounded px-3 py-2" value="{{ request('end_date') }}">
        <select name="categorie" class="border rounded px-3 py-2">
            <option value="">Toutes catégories</option>
            <option value="loyer" @if(request('categorie') == 'loyer') selected @endif>Loyer</option>
            <option value="nourriture" @if(request('categorie') == 'nourriture') selected @endif>Nourriture</option>
            <option value="transport" @if(request('categorie') == 'transport') selected @endif>Transport</option>
            <option value="loisirs" @if(request('categorie') == 'loisirs') selected @endif>Loisirs</option>
            <option value="autre" @if(request('categorie') == 'autre') selected @endif>Autre</option>
        </select>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Filtrer</button>
    </form>

    <!-- Tableau des dépenses -->
    <h2 class="font-semibold mb-2">Liste des dépenses</h2>
    <table class="border w-full mb-6">
        <thead>
            <tr class="bg-gray-200">
                <th class="border px-2 py-1">Titre</th>
                <th class="border px-2 py-1">Montant</th>
                <th class="border px-2 py-1">Catégorie</th>
                <th class="border px-2 py-1">Date</th>
                <th class="border px-2 py-1">Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $expense)
            <tr>
                <td class="border px-2 py-1">{{ $expense->titre }}</td>
                <td class="border px-2 py-1">{{ $expense->montant }}</td>
                <td class="border px-2 py-1">{{ $expense->categorie }}</td>
                <td class="border px-2 py-1">{{ $expense->date }}</td>
                <td class="border px-2 py-1">{{ $expense->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Tableau des utilisateurs -->
    <h2 class="font-semibold mb-2">Liste des utilisateurs</h2>
    <table class="border w-full">
        <thead>
            <tr class="bg-gray-200">
                <th class="border px-2 py-1">ID</th>
                <th class="border px-2 py-1">Nom</th>
                <th class="border px-2 py-1">Email</th>
                <th class="border px-2 py-1">Rôle</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td class="border px-2 py-1">{{ $u->id }}</td>
                <td class="border px-2 py-1">{{ $u->name }}</td>
                <td class="border px-2 py-1">{{ $u->email }}</td>
                <td class="border px-2 py-1">{{ $u->role }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection