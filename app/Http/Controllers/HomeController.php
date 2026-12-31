<?php

namespace App\Http\Controllers;

use App\Models\Scenario;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $count = Scenario::where('active', true)->count();

        return view('home', ['count' => $count]);
    }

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
