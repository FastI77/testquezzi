<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    public function index(Quiz $quiz)
    {
        $this->authorize('update', $quiz);
        $quiz->load(['questions.answers']);
        return view('quizzes.questions.index', compact('quiz'));
    }

    public function create(Quiz $quiz)
    {
        $this->authorize('update', $quiz);
        return view('quizzes.questions.create', compact('quiz'));
    }

    public function store(Request $request, Quiz $quiz)
    {
        $this->authorize('update', $quiz);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
            'timer_seconds' => ['required', 'integer', 'min:10', 'max:120'],
            'media' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,mp4,webm', 'max:10240'],
            'answers' => ['required', 'array', 'min:2', 'max:4'],
            'answers.*' => ['required', 'string', 'max:255'],
            'correct_answer' => ['required', 'integer', 'min:0'],
        ]);

        $mediaPath = null;
        $mediaType = 'none';

        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $mediaPath = $file->store('questions', 'public');
            $mediaType = in_array($file->extension(), ['mp4', 'webm']) ? 'video' : 'image';
        }

        $order = $quiz->questions()->max('order') + 1;

        $question = $quiz->questions()->create([
            'body' => $data['body'],
            'timer_seconds' => $data['timer_seconds'],
            'order' => $order,
            'media_path' => $mediaPath,
            'media_type' => $mediaType,
        ]);

        foreach ($data['answers'] as $index => $answerBody) {
            $question->answers()->create([
                'body' => $answerBody,
                'is_correct' => $index === (int) $data['correct_answer'],
                'order' => $index,
            ]);
        }

        return redirect()->route('quizzes.questions.index', $quiz)
            ->with('success', 'Вопрос добавлен.');
    }

    public function edit(Quiz $quiz, Question $question)
    {
        $this->authorize('update', $quiz);
        $question->load('answers');
        return view('quizzes.questions.edit', compact('quiz', 'question'));
    }

    public function update(Request $request, Quiz $quiz, Question $question)
    {
        $this->authorize('update', $quiz);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
            'timer_seconds' => ['required', 'integer', 'min:10', 'max:120'],
            'media' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,mp4,webm', 'max:10240'],
            'answers' => ['required', 'array', 'min:2', 'max:4'],
            'answers.*' => ['required', 'string', 'max:255'],
            'correct_answer' => ['required', 'integer', 'min:0'],
        ]);

        $mediaPath = $question->media_path;
        $mediaType = $question->media_type;

        if ($request->hasFile('media')) {
            if ($question->media_path) {
                Storage::disk('public')->delete($question->media_path);
            }
            $file = $request->file('media');
            $mediaPath = $file->store('questions', 'public');
            $mediaType = in_array($file->extension(), ['mp4', 'webm']) ? 'video' : 'image';
        }

        $question->update([
            'body' => $data['body'],
            'timer_seconds' => $data['timer_seconds'],
            'media_path' => $mediaPath,
            'media_type' => $mediaType,
        ]);

        $question->answers()->delete();

        foreach ($data['answers'] as $index => $answerBody) {
            $question->answers()->create([
                'body' => $answerBody,
                'is_correct' => $index === (int) $data['correct_answer'],
                'order' => $index,
            ]);
        }

        return redirect()->route('quizzes.questions.index', $quiz)
            ->with('success', 'Вопрос обновлен.');
    }

    public function destroy(Quiz $quiz, Question $question)
    {
        $this->authorize('update', $quiz);

        if ($question->media_path) {
            Storage::disk('public')->delete($question->media_path);
        }

        $question->delete();

        return redirect()->route('quizzes.questions.index', $quiz)
            ->with('success', 'Вопрос удален.');
    }

    public function reorder(Request $request, Quiz $quiz)
    {
        $this->authorize('update', $quiz);

        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        foreach ($data['order'] as $index => $questionId) {
            $quiz->questions()->where('id', $questionId)->update(['order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
