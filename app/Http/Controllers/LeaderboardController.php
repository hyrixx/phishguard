<?php

namespace App\Http\Controllers;

use App\Models\User;

class LeaderboardController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user')
            ->where('points', '>', 0)
            ->orderByDesc('points')
            ->limit(10)
            ->get();

        return view('leaderboard', ['users' => $users]);
    }
}
