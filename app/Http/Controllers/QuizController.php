<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\Scenario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    // Number of questions in one quiz
    private const int QUIZ_SIZE = 8;

    // Step 1: pick random scenarios
    public function start()
    {
        $ids = Scenario::where('active', true)->inRandomOrder()->limit(self::QUIZ_SIZE)->pluck('id')->toArray();

        if (count($ids) == 0) {
            return back()->with('error', 'No scenarios available yet.');
        }

        session(['quiz' => [
            'ids' => $ids,
            'i' => 0,
            'answers' => [],
            'feedback' => null
        ]]);

        return redirect()->route('quiz.show');
    }

    // Step 2: show the current question
    public function show()
    {
        $quiz = session('quiz');
        if (!$quiz) {
            return redirect()->route('dashboard');
        }

        $i        = $quiz['i'];
        $id       = $quiz['ids'][$i];
        $scenario = Scenario::findOrFail($id);
        $total = count($quiz['ids']);

        return view('quiz.show', ['scenario' => $scenario, 'quiz' => $quiz, 'total' => $total]);
    }

    // Step 3: check the answer
    public function answer(Request $request)
    {
        $request->validate(['choice' => 'required|in:scam,safe']);

        $quiz = session('quiz');

        // No quiz, or this question was already answered
        if (!$quiz || $quiz['feedback']) {
            return redirect()->route('quiz.show');
        }

        $i        = $quiz['i'];
        $id       = $quiz['ids'][$i];
        $scenario = Scenario::findOrFail($id);

        // true if the user clicked "scam"
        $chosenScam = false;
        if ($request->input('choice') == 'scam') {
            $chosenScam = true;
        }

        // the answer is right if it matches the scenario
        $correct = false;
        if ($chosenScam == $scenario->is_scam) {
            $correct = true;
        }

        $quiz['answers'][$id] = ['chosen_scam' => $chosenScam, 'correct' => $correct];
        $quiz['feedback'] = ['correct' => $correct];
        session(['quiz' => $quiz]);

        return redirect()->route('quiz.show');
    }

    // Step 4: go to the next question, or finish
    public function next()
    {
        $quiz = session('quiz');
        if (!$quiz) {
            return redirect()->route('dashboard');
        }
        if (!$quiz['feedback']) {
            return redirect()->route('quiz.show');
        }

        // move to the next question
        $quiz['i']++;
        $quiz['feedback'] = null;

        if ($quiz['i'] >= count($quiz['ids'])) {
            return $this->finish($quiz);
        }

        session(['quiz' => $quiz]);

        return redirect()->route('quiz.show');
    }

    // Step 5: save the result and give points
    private function finish($quiz)
    {
        $total = count($quiz['ids']);

        $score = 0;
        foreach ($quiz['answers'] as $answer) {
            if ($answer['correct']) {
                $score++;
            }
        }

        DB::beginTransaction();

        $attempt = Attempt::create([
            'user_id' => auth()->id(),
            'score' => $score,
            'total' => $total,
            'risk_level' => Attempt::riskLevel($score, $total),
        ]);

        foreach ($quiz['answers'] as $scenarioId => $answer) {
            AttemptAnswer::create([
                'attempt_id' => $attempt->id,
                'scenario_id' => $scenarioId,
                'chosen_scam' => $answer['chosen_scam'],
                'correct' => $answer['correct'],
            ]);
        }

        // 10 points for each correct answer
        auth()->user()->increment('points', $score * 10);

        DB::commit();

        session()->forget('quiz');

        return redirect()->route('quiz.result', $attempt);
    }

    // Step 6: show the result page
    public function result(Attempt $attempt)
    {
        // Only the owner or an admin may see it
        if (auth()->id() != $attempt->user_id && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Make a list of the types the user got wrong (no repeats)
        $missedTypes = [];
        foreach ($attempt->answers as $answer) {
            $type = $answer->scenario->type;
            if (!$answer->correct && !in_array($type, $missedTypes)) {
                $missedTypes[] = $type;
            }
        }

        return view('quiz.result', ['attempt' => $attempt, 'missedTypes' => $missedTypes]);
    }
}
