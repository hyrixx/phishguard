<?php

namespace App\Http\Controllers;

use App\Models\Scenario;
use App\Models\User;

class HomeController extends Controller
{
    // Home page: count the active scenarios
    public function index()
    {
        $count = Scenario::where('active', true)->count();

        return view('home', ['count' => $count]);
    }

    // Top 10 players who have points
    public function leaderboard()
    {
        $users = User::where('role', 'user')
            ->where('points', '>', 0)
            ->orderByDesc('points')
            ->limit(10)
            ->get();

        return view('leaderboard', ['users' => $users]);
    }
}
