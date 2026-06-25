@extends('layouts.app')
@section('title', 'Лобби: ' . $quiz->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="text-center mb-4">
            <h1 class="h3">{{ $quiz->title }}</h1>
            <p class="text-muted">Код для входа: <strong class="fs-4">{{ $quiz->join_code }}</strong></p>
        </div>

        @if(auth()->id() === $quiz->user_id)
        <div class="card mb-4">
            <div class="card-body text-center py-4">
                <h5 class="mb-1">Вы — организатор</h5>
                <p class="text-muted mb-3">Поделитесь кодом с участниками, затем запустите игру.</p>
                @if($quiz->questions()->count() === 0)
                    <div class="alert alert-warning">Добавьте хотя бы один вопрос перед запуском.</div>
                    <a href="{{ route('quizzes.questions.create', $quiz) }}" class="btn btn-primary">Добавить вопросы</a>
                @else
                    <form action="{{ route('game.start', $quiz) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-lg">Создать сессию и перейти в зал</button>
                    </form>
                @endif
            </div>
        </div>
        @else
        <div class="card mb-4">
            <div class="card-body text-center py-4">
                <h5>Присоединиться</h5>
                @if($activeSession)
                    <p class="text-muted">Игровая сессия ожидает участников.</p>
                    <form action="{{ route('game.join') }}" method="POST">
                        @csrf
                        <input type="hidden" name="join_code" value="{{ $quiz->join_code }}">
                        <button type="submit" class="btn btn-success btn-lg">Войти в игру</button>
                    </form>
                @else
                    <p class="text-muted">Сессия ещё не создана. Ожидайте организатора.</p>
                @endif
            </div>
        </div>
        @endif

        @if($quiz->description)
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="card-title">Описание</h6>
                <p class="mb-0">{{ $quiz->description }}</p>
            </div>
        </div>
        @endif

        @if($quiz->rules)
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Правила</h6>
                <p class="mb-0">{{ $quiz->rules }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
