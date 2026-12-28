<?php

namespace App\Http\Controllers;

use App\Models\Lesson;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::orderBy('id')->get();
        return view('lessons.index', ['lessons' => $lessons]);
    }
}
