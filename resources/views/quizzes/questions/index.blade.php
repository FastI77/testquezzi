@extends('layouts.app')
@section('title', 'Вопросы: ' . $quiz->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-sm btn-outline-secondary me-3">Назад</a>
        <h1 class="h3 mb-0">Вопросы: {{ $quiz->title }}</h1>
    </div>
    <a href="{{ route('quizzes.questions.create', $quiz) }}" class="btn btn-primary">Добавить вопрос</a>
</div>

@if($quiz->questions->isEmpty())
<div class="text-center py-5">
    <p class="text-muted mb-3">Вопросов ещё нет.</p>
    <a href="{{ route('quizzes.questions.create', $quiz) }}" class="btn btn-primary">Добавить первый вопрос</a>
</div>
@else
<div class="text-muted small mb-2">Перетащите вопросы для изменения порядка.</div>
<div id="questions-list">
    @foreach($quiz->questions as $question)
    <div class="card mb-2" data-id="{{ $question->id }}">
        <div class="card-body py-3">
            <div class="d-flex align-items-start gap-3">
                <div class="drag-handle text-muted pt-1" style="cursor:grab">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M7 2a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm3 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0zM7 5a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm3 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0zM7 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm3 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm-3 3a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm3 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm-3 3a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm3 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                    </svg>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-semibold mb-1">{{ $question->body }}</div>
                    <div class="d-flex flex-wrap gap-1 mb-1">
                        @foreach($question->answers as $answer)
                            <span class="badge {{ $answer->is_correct ? 'bg-success' : 'bg-light text-dark border' }}">
                                {{ $answer->body }}
                            </span>
                        @endforeach
                    </div>
                    <div class="text-muted small">Таймер: {{ $question->timer_seconds }} сек.</div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('quizzes.questions.edit', [$quiz, $question]) }}"
                       class="btn btn-sm btn-outline-secondary">Изменить</a>
                    <form action="{{ route('quizzes.questions.destroy', [$quiz, $question]) }}" method="POST"
                          onsubmit="return confirm('Удалить вопрос?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
const list = document.getElementById('questions-list');
if (list) {
    Sortable.create(list, {
        handle: '.drag-handle',
        animation: 150,
        onEnd() {
            const order = [...list.querySelectorAll('[data-id]')].map(el => el.dataset.id);
            fetch('{{ route('quizzes.questions.reorder', $quiz) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.CSRF_TOKEN,
                },
                body: JSON.stringify({ order }),
            });
        },
    });
}
</script>
@endpush
