@extends('layouts.dashboard')
@section('title', 'Modifier Dépense')
@section('content')
<div class="container">
    <h1 class="text-3xl font-bold mb-4">Modifier une dépense</h1>

    <form action="{{ route('expenses.update', $expense) }}" method="POST" class="flex flex-col gap-3">
        @csrf
        @method('PUT')
        <input type="text" name="titre" value="{{ old('titre', $expense->titre) }}">
        <input type="number" step="0.01" name="montant" value="{{ old('montant', $expense->montant) }}">
        <select name="categorie">
            <option value="loyer" @if($expense->categorie=='loyer') selected @endif>Loyer</option>
            <option value="nourriture" @if($expense->categorie=='nourriture') selected @endif>Nourriture</option>
            <option value="transport" @if($expense->categorie=='transport') selected @endif>Transport</option>
            <option value="loisirs" @if($expense->categorie=='loisirs') selected @endif>Loisirs</option>
            <option value="autre" @if($expense->categorie=='autre') selected @endif>Autre</option>
        </select>
        <input type="date" name="date" value="{{ old('date', $expense->date) }}">
        <textarea name="description">{{ old('description', $expense->description) }}</textarea>
        <button type="submit" class="btn btn-edit">Modifier</button>
    </form>
</div>
@endsection