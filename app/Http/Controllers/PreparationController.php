<?php

namespace App\Http\Controllers;

use App\Models\PreparationTest;
use App\Models\PreparationTrack;
use App\Models\UserTestAttempt;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PreparationController extends Controller
{
    public function index(Request $request): View
    {
        $tracks = PreparationTrack::with('tests')->latest()->get();
        $attempts = $request->user()->testAttempts()->with('test.track')->latest('completed_at')->take(10)->get();

        return view('preparation.index', compact('tracks', 'attempts'));
    }

    public function showTest(PreparationTest $test): View
    {
        $test->load(['track', 'questions']);

        return view('preparation.test', compact('test'));
    }

    public function submitTest(Request $request, PreparationTest $test): RedirectResponse
    {
        $test->load('questions');
        $answers = $request->input('answers', []);
        $correctAnswers = 0;

        foreach ($test->questions as $question) {
            if (($answers[$question->id] ?? null) === $question->correct_answer) {
                $correctAnswers++;
            }
        }

        $totalQuestions = max(1, $test->questions->count());
        $score = (int) round(($correctAnswers / $totalQuestions) * 100);

        UserTestAttempt::create([
            'user_id' => $request->user()->id,
            'preparation_test_id' => $test->id,
            'answers' => $answers,
            'score' => $score,
            'total_questions' => $totalQuestions,
            'completed_at' => Carbon::now(),
        ]);

        return redirect()->route('preparation.index')->with('status', "You scored {$score}% on {$test->title}.");
    }
}
