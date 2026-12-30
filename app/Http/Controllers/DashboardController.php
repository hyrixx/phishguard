<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    // Home page: count the active scenarios
    public function index()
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
}
