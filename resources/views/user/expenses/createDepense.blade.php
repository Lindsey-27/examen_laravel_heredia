@extends('layouts.dashboard')
@section('title', 'Ajouter Dépense')
@section('content')
<div class="container">
    <h1 class="text-3xl font-bold mb-4">Ajouter une dépense</h1>

    <form action="{{ route('expenses.store') }}" method="POST" class="flex flex-col gap-3">
        @csrf
        <input type="text" name="titre" placeholder="Titre" value="{{ old('titre') }}">
        <input type="number" step="0.01" name="montant" placeholder="Montant" value="{{ old('montant') }}">
        <select name="categorie">
            <option value="">Sélectionner catégorie</option>
            <option value="loyer" @if(old('categorie')=='loyer') selected @endif>Loyer</option>
            <option value="nourriture" @if(old('categorie')=='nourriture') selected @endif>Nourriture</option>
            <option value="transport" @if(old('categorie')=='transport') selected @endif>Transport</option>
            <option value="loisirs" @if(old('categorie')=='loisirs') selected @endif>Loisirs</option>
            <option value="autre" @if(old('categorie')=='autre') selected @endif>Autre</option>
        </select>
        <input type="date" name="date" value="{{ old('date') }}">
        <textarea name="description" placeholder="Description">{{ old('description') }}</textarea>
        <button type="submit" class="btn btn-add">Ajouter</button>
    </form>
</div>
@endsection