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

    // The user's own page
    public function dashboard()
    {
        $user = auth()->user();

        // The last 5 quizzes, newest first
        $recent = $user->attempts()->orderBy('created_at', 'desc')->limit(5)->get();

        // Find the best score (as a percentage)
        $best = 0;
        foreach ($user->attempts as $attempt) {
            if ($attempt->total > 0) {
                $percent = round($attempt->score / $attempt->total * 100);
                if ($percent > $best) {
                    $best = $percent;
                }
            }
        }

        return view('dashboard', ['user' => $user, 'recent' => $recent, 'best' => $best]);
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
