@extends('layouts.dashboard')
@section('title', 'Mes Dépenses')
@section('content')
<div class="container">
    <h1 class="text-3xl font-bold mb-4">Mes Dépenses</h1>

    <a href="{{ route('expenses.create') }}" class="btn btn-add mb-4">Ajouter une dépense</a>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 mb-4 rounded">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th>Titre</th>
                    <th>Montant</th>
                    <th>Catégorie</th>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($expenses as $expense)
                <tr class="border-b hover:bg-gray-50">
                    <td>{{ $expense->titre }}</td>
                    <td>{{ number_format($expense->montant, 2) }} FCFA</td>
                    <td>{{ $expense->categorie }}</td>
                    <td>{{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}</td>
                    <td>{{ $expense->description }}</td>
                    <td>
                        <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-edit">Modifier</a>
                        <form action="{{ route('expenses.destroy', $expense) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Supprimer cette dépense ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection