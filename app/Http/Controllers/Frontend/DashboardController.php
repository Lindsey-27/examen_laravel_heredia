<?php

namespace App\Http\Controllers\Frontend;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Expense;
use App\Http\Controllers\Controller;


class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // ADMIN
        if ($user->role === 'admin') {

            $query = \App\Models\Expense::query();

            if ($request->categorie) {
                $query->where('categorie', $request->categorie);
            }

            if ($request->start_date) {
                $query->where('date', '>=', $request->start_date);
            }

            if ($request->end_date) {
                $query->where('date', '<=', $request->end_date);
            }

            $expenses = $query->latest()->get();
            $users = User::all();
            $expenses = Expense::latest()->get();
            return view('layouts.dashboard.dashboardAdmin', compact('expenses', 'users'));
        }

        // USER NORMAL
        $query = $user->expenses();

        if ($request->categorie) {
            $query->where('categorie', $request->categorie);
        }

        if ($request->start_date) {
            $query->where('date', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->where('date', '<=', $request->end_date);
        }

        $expenses = $query->latest()->get();

        return view('layouts.dashboard.dashboardUser', compact('expenses'));
    }
}