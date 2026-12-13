<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserDirectoryController extends Controller
{
    public function indexOfUsers(Request $request) {
        $user = auth('sanctum')->user();

        if(!auth()->check() || !auth()->user()->hasRole('admin')) {
            return response()->json([
                'messsage' => 'unauthorised permissions',
            ], 403);
        }

        $users = User::withoutRole('admin')->orderBy('created_at', 'desc')->withCount()->get();

        return response()->json([
            'users' => 'users',
            'user_count' => $users->count(),
            'message' => 'all users',
        ]);


    }
}
