<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $recent = $user->attempts()->orderBy('created_at', 'desc')->limit(5)->get();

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
