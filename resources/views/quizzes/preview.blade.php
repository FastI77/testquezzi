@extends('layouts.app')
@section('title', 'Предпросмотр: ' . $quiz->title)

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-sm btn-outline-secondary me-3">Назад</a>
    <h1 class="h3 mb-0">Предпросмотр: {{ $quiz->title }}</h1>
</div>

@if($quiz->description)
<p class="text-muted mb-4">{{ $quiz->description }}</p>
@endif

@if($quiz->rules)
<div class="alert alert-info mb-4">
    <strong>Правила:</strong> {{ $quiz->rules }}
</div>
@endif

@forelse($quiz->questions as $i => $question)
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <span>Вопрос {{ $i + 1 }}</span>
        <span class="text-muted small">Таймер: {{ $question->timer_seconds }} сек.</span>
    </div>
    <div class="card-body">
        @if($question->media_type === 'image' && $question->media_path)
            <img src="{{ asset('storage/' . $question->media_path) }}" class="img-fluid mb-3 rounded" alt="Медиа">
        @elseif($question->media_type === 'video' && $question->media_path)
            <video src="{{ asset('storage/' . $question->media_path) }}" class="w-100 mb-3 rounded" controls></video>
        @endif

        <p class="fs-5 mb-3">{{ $question->body }}</p>

        <div class="row g-2">
            @foreach($question->answers as $answer)
                <div class="col-md-6">
                    <div class="p-3 rounded border {{ $answer->is_correct ? 'border-success bg-success bg-opacity-10' : '' }}">
                        {{ $answer->body }}
                        @if($answer->is_correct)
                            <span class="text-success ms-1 small">(верный)</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@empty
<div class="text-center py-5">
    <p class="text-muted">Нет вопросов.</p>
    <a href="{{ route('quizzes.questions.create', $quiz) }}" class="btn btn-primary">Добавить вопрос</a>
</div>
@endforelse
@endsection
