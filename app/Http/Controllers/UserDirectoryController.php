<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;

class UserDirectoryController extends Controller
{
    public function indexOfUsers(Request $request) {
        $user = auth('sanctum')->user();

        if(!auth()->check() || !auth()->user()->hasRole('admin')) {
            return response()->json([
                'messsage' => 'unauthorised permissions',
            ], 403);
        }

        $users = User::withoutRole('admin')->orderBy('created_at', 'desc')->paginate(25);


        return response()->json([
            'users' => $users,
            'user_count' => $users->total(),
            'message' => 'all users',
        ]);

    }

    public function indexOfCompanies(Request $request) {
        $user = auth('sanctum')->user();

        if(!auth()->check() || !auth()->user()->hasRole('admin')) {
            return response()->json([
                'message' => 'unauthorised permissions',
            ], 403);
        }

        $companies = Company::with('listings')->orderBy('created_at', 'desc')->paginate(25);

        return response()->json([
            'companies' => $companies,
            'companies_count' => $companies->total(),
            'message' => 'all companies',
        ]);
        
    }
}
