<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * Liste toutes les depenses de l'utilisateur.
     */
    public function index(Request $request)
    {
        $query = auth()->user()->expenses();
        if($request->has('categorie')){
            $query->where('categorie', $request->categorie);
        }

        if($request->has('start_date')){
            $query->where('date', '>=', $request->start_date);
        }

        if($request->has('end_date')){
            $query->where('date', '<=', $request->end_date);
        }

        return response()->json($query->get());

        /*$expenses = auth()->user()->expenses()->get();
        return response()->json($expenses);*/
    }

    /**
     * Cree une nouvelle depense
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:225',
            'montant' => 'required|numeric|min:500',
            'categorie' => 'required|string|max:225|in:loyer,nourriture,transport,loisirs,autre',
            'date' => 'required|date|before_or_equal:today',
            'description' => 'nullable|string|max:500',
        ]);

        if($validator->fails()){
            return response()->json($validator->errors(), 422);
        }

        $expense = auth()->user()->expenses()->create($request->all());

        return response()->json($expense, 201);
    }

    /**
     * Afficher une depense specifique.
     */
    public function show(Expense $expense)
    {
        if($expense->user_id !== auth()->id()){
            return response()->json(['message'=>'Unauthorized'], 403);
        }
        return response()->json($expense);
    }

    /**
     * Mettre a jour une depense specifique
     */
    public function update(Request $request, Expense $expense)
    {
        if($expense->user_id !== auth()->id()){
            return response()->json(['message'=>'Unauthorized'], 403);
        }
        $validator = Validator::make($request->all(), [
            'titre' => 'sometimes|required|string|max:225',
            'montant' => 'sometimes|required|numeric|min:500',
            'categorie' => 'sometimes|required|string|max:225|in:loyer,nourriture,transport,loisirs,autre',
            'date' => 'sometimes|required|date|before_or_equal:today',
            'description' => 'nullable|string|max:500',
        ]);

        if($validator->fails()){
            return response()->json($validator->errors(), 422);
        }

        $expense->update($request->all());
        return response()->json($expense);
    }

    /**
     * Suprimer une depense.
     */
    public function destroy(Expense $expense)
    {
       if($expense->user_id !== auth()->id()){
            return response()->json(['message'=>'Unauthorized'], 403);
        }

        $expense->delete(); 
        return response()->json(['message'=>'Suppression reussie']);
    }
}
