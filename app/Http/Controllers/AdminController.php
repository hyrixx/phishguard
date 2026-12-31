<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\Scenario;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::where('role', 'user')->count(),
            'attempts' => Attempt::count(),
            'avg' => round((float) Attempt::selectRaw('AVG(score / total * 100) as a')->value('a')),
            'scenarios' => Scenario::count(),
        ];

        $missedByType = AttemptAnswer::join('scenarios', 'scenarios.id', '=', 'attempt_answers.scenario_id')
            ->where('attempt_answers.correct', false)
            ->selectRaw('scenarios.type as type, COUNT(*) as c')
            ->groupBy('scenarios.type')->pluck('c', 'type');

        $hardest = Scenario::withCount(['answers as wrong_count' => function ($query) {
            $query->where('correct', false);
        }])->orderByDesc('wrong_count')->limit(5)->get();

        return view('admin.index', ['stats' => $stats, 'missedByType' => $missedByType, 'hardest' => $hardest]);
    }
}
