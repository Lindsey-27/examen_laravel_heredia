<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;

class UserExpenseController extends Controller
{
    public function index()
    {
        $expenses = Auth::user()->expenses()->latest()->get();
        return view('user.expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('user.expenses.createDepense');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'montant' => 'required|numeric|min:0',
            'categorie' => 'required|string|max:50',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        Auth::user()->expenses()->create($request->all());

        return redirect()->route('expenses.index')->with('success', 'Dépense ajoutée avec succès.');
    }

    public function edit(Expense $expense)
    {
        $this->authorize('update', $expense); // s’assure que l’utilisateur possède la dépense
        return view('user.expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $this->authorize('update', $expense);

        $request->validate([
            'titre' => 'required|string|max:255',
            'montant' => 'required|numeric|min:0',
            'categorie' => 'required|string|max:50',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $expense->update($request->all());

        return redirect()->route('expenses.index')->with('success', 'Dépense mise à jour.');
    }

    public function destroy(Expense $expense)
    {
        $this->authorize('delete', $expense);
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Dépense supprimée.');
    }
}