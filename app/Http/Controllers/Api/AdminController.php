<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Expense;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(){
        return response()->json(User::all());
    }

    public function allExpenses(){
        return response()->json(Expense::all());
    }

    public function destroy(User $user){
        $user->delete();
        return response()->json(['message' => 'Utilisateur supprime']);
    }
}
