@extends('layouts.app')
@section('title', 'Главная')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Добро пожаловать, {{ auth()->user()->name }}</h1>
    <a href="{{ route('quizzes.create') }}" class="btn btn-primary">Создать викторину</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Мои викторины</h5>
                @forelse($myQuizzes as $quiz)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <a href="{{ route('quizzes.show', $quiz) }}" class="text-decoration-none fw-semibold">
                                {{ $quiz->title }}
                            </a>
                            <div class="small text-muted">{{ $quiz->questions_count }} вопр. &middot;
                                <span class="badge bg-{{ $quiz->status === 'draft' ? 'secondary' : ($quiz->status === 'live' ? 'danger' : 'success') }}">
                                    {{ ['draft' => 'Черновик', 'active' => 'Активна', 'live' => 'Live', 'finished' => 'Завершена'][$quiz->status] }}
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('game.lobby', $quiz) }}" class="btn btn-sm btn-outline-primary">Запустить</a>
                    </div>
                @empty
                    <p class="text-muted mt-3">Нет викторин. <a href="{{ route('quizzes.create') }}">Создайте первую</a>.</p>
                @endforelse
                @if($myQuizzes->count() === 5)
                    <a href="{{ route('quizzes.index') }}" class="btn btn-sm btn-link mt-2 ps-0">Все викторины</a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Последние игры (хост)</h5>
                @forelse($myGames as $game)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold">{{ $game->quiz->title }}</div>
                            <div class="small text-muted">{{ $game->created_at->format('d.m.Y H:i') }}</div>
                        </div>
                        <a href="{{ route('game.results', $game) }}" class="btn btn-sm btn-outline-secondary">Итоги</a>
                    </div>
                @empty
                    <p class="text-muted mt-3">Вы ещё не проводили игры.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Мои участия</h5>
                @forelse($recentParticipations as $participation)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold">{{ $participation->gameSession->quiz->title }}</div>
                            <div class="small text-muted">Очков: <strong>{{ $participation->total_score }}</strong></div>
                        </div>
                        <a href="{{ route('game.results', $participation->gameSession) }}" class="btn btn-sm btn-outline-secondary">Итоги</a>
                    </div>
                @empty
                    <p class="text-muted mt-3">Вы ещё не участвовали в играх.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title mb-3">Присоединиться к игре по коду</h5>
        <form action="{{ route('game.join') }}" method="POST" class="row g-2">
            @csrf
            <div class="col-auto">
                <input type="text" name="join_code" class="form-control @error('join_code') is-invalid @enderror"
                       placeholder="Введите код (6 символов)" maxlength="6" style="text-transform:uppercase; width:200px">
                @error('join_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Войти в игру</button>
            </div>
        </form>
    </div>
</div>
@endsection
