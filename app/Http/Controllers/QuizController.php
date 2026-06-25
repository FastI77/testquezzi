<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Answer;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::with('author')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        return view('quizzes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'rules' => ['nullable', 'string', 'max:2000'],
            'rounds' => ['required', 'integer', 'min:1', 'max:20'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $data['user_id'] = Auth::id();
        $quiz = Quiz::create($data);

        ActivityLog::record('quiz_created', Auth::id(), Quiz::class, $quiz->id, ['title' => $quiz->title]);

        return redirect()->route('quizzes.questions.index', $quiz)
            ->with('success', 'Викторина создана. Добавьте вопросы.');
    }

    public function show(Quiz $quiz)
    {
        $this->authorize('view', $quiz);
        $quiz->load(['questions.answers']);
        return view('quizzes.show', compact('quiz'));
    }

    public function edit(Quiz $quiz)
    {
        $this->authorize('update', $quiz);
        return view('quizzes.edit', compact('quiz'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $this->authorize('update', $quiz);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'rules' => ['nullable', 'string', 'max:2000'],
            'rounds' => ['required', 'integer', 'min:1', 'max:20'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('cover_image')) {
            if ($quiz->cover_image) {
                Storage::disk('public')->delete($quiz->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $quiz->update($data);

        ActivityLog::record('quiz_updated', Auth::id(), Quiz::class, $quiz->id);

        return redirect()->route('quizzes.show', $quiz)->with('success', 'Викторина обновлена.');
    }

    public function destroy(Quiz $quiz)
    {
        $this->authorize('delete', $quiz);

        if ($quiz->cover_image) {
            Storage::disk('public')->delete($quiz->cover_image);
        }

        ActivityLog::record('quiz_deleted', Auth::id(), Quiz::class, $quiz->id, ['title' => $quiz->title]);

        $quiz->delete();

        return redirect()->route('quizzes.index')->with('success', 'Викторина удалена.');
    }

    public function preview(Quiz $quiz)
    {
        $this->authorize('view', $quiz);
        $quiz->load(['questions.answers']);
        return view('quizzes.preview', compact('quiz'));
    }
}
