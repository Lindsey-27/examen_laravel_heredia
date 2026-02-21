<?php

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\AuthController;

Route::get('/user', function (Request $request) {
   return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function() {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware('auth:sanctum')->group(function() {
    Route::apiResource('expenses', ExpenseController::class);
});

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/users', function(Request $request){
        if($request->user()->role !== 'admin'){
            return response()->json(['message' => 'Forbidden'], 403);
        }
        return response()->json(User::all());

    });

    Route::get('/expenses/all', function(Request $request){
        if($request->user()->role !== 'admin'){
            return response()->json(['message' => 'Forbidden'], 403);
        }
        return \App\Models\Expense::all();
    });  

    Route::delete('/users/{users}', function(Request $request, User $user){
        if($request->user()->role !== 'admin'){
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $user->delete();
        return response()->json(['message'=>'User deleted']);
    });

});