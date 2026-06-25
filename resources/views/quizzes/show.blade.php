@extends('layouts.app')
@section('title', $quiz->title)

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('quizzes.index') }}" class="btn btn-sm btn-outline-secondary me-3">Назад</a>
    <h1 class="h3 mb-0">{{ $quiz->title }}</h1>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted">Статус</div>
                    <div class="col-sm-9">
                        <span class="badge bg-{{ $quiz->status === 'draft' ? 'secondary' : ($quiz->status === 'live' ? 'danger' : 'success') }}">
                            {{ ['draft' => 'Черновик', 'active' => 'Активна', 'live' => 'Live', 'finished' => 'Завершена'][$quiz->status] }}
                        </span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted">Код входа</div>
                    <div class="col-sm-9"><code class="fs-5">{{ $quiz->join_code }}</code></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted">Раундов</div>
                    <div class="col-sm-9">{{ $quiz->rounds }}</div>
                </div>
                @if($quiz->description)
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted">Описание</div>
                    <div class="col-sm-9">{{ $quiz->description }}</div>
                </div>
                @endif
                @if($quiz->rules)
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted">Правила</div>
                    <div class="col-sm-9">{{ $quiz->rules }}</div>
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Вопросы ({{ $quiz->questions->count() }})</span>
                <a href="{{ route('quizzes.questions.index', $quiz) }}" class="btn btn-sm btn-outline-primary">Управлять вопросами</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($quiz->questions as $i => $question)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <span><strong>{{ $i + 1 }}.</strong> {{ $question->body }}</span>
                            <span class="text-muted small ms-3 text-nowrap">{{ $question->timer_seconds }} сек.</span>
                        </div>
                        <div class="mt-1">
                            @foreach($question->answers as $answer)
                                <span class="badge {{ $answer->is_correct ? 'bg-success' : 'bg-light text-dark border' }} me-1">
                                    {{ $answer->body }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="list-group-item text-muted">
                        Вопросов нет. <a href="{{ route('quizzes.questions.create', $quiz) }}">Добавить первый вопрос</a>.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="card-title">Действия</h6>
                @if($quiz->questions->count() > 0)
                    <a href="{{ route('game.lobby', $quiz) }}" class="btn btn-primary w-100 mb-2">Запустить игру</a>
                @else
                    <button class="btn btn-primary w-100 mb-2" disabled>Запустить игру</button>
                    <div class="text-muted small mb-2">Добавьте хотя бы один вопрос.</div>
                @endif
                <a href="{{ route('quizzes.preview', $quiz) }}" class="btn btn-outline-secondary w-100 mb-2">Предпросмотр</a>
                <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-outline-secondary w-100 mb-2">Редактировать</a>
                <form action="{{ route('quizzes.destroy', $quiz) }}" method="POST"
                      onsubmit="return confirm('Удалить викторину со всеми вопросами?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">Удалить</button>
                </form>
            </div>
        </div>

        @if($quiz->cover_image)
        <div class="card">
            <img src="{{ asset('storage/' . $quiz->cover_image) }}" class="card-img-top" alt="Обложка">
        </div>
        @endif
    </div>
</div>
@endsection
