@extends('layouts.app')
@section('title', 'Мои викторины')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Мои викторины</h1>
    <a href="{{ route('quizzes.create') }}" class="btn btn-primary">Создать викторину</a>
</div>

@if($quizzes->isEmpty())
    <div class="text-center py-5">
        <p class="text-muted mb-3">У вас ещё нет викторин.</p>
        <a href="{{ route('quizzes.create') }}" class="btn btn-primary">Создать первую викторину</a>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Название</th>
                    <th>Статус</th>
                    <th>Раундов</th>
                    <th>Создана</th>
                    <th>Код</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($quizzes as $quiz)
                <tr>
                    <td>
                        <a href="{{ route('quizzes.show', $quiz) }}" class="fw-semibold text-decoration-none">
                            {{ $quiz->title }}
                        </a>
                    </td>
                    <td>
                        <span class="badge bg-{{ $quiz->status === 'draft' ? 'secondary' : ($quiz->status === 'live' ? 'danger' : 'success') }}">
                            {{ ['draft' => 'Черновик', 'active' => 'Активна', 'live' => 'Live', 'finished' => 'Завершена'][$quiz->status] }}
                        </span>
                    </td>
                    <td>{{ $quiz->rounds }}</td>
                    <td>{{ $quiz->created_at->format('d.m.Y') }}</td>
                    <td><code>{{ $quiz->join_code }}</code></td>
                    <td class="text-end">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('quizzes.questions.index', $quiz) }}" class="btn btn-outline-secondary">Вопросы</a>
                            <a href="{{ route('quizzes.preview', $quiz) }}" class="btn btn-outline-secondary">Превью</a>
                            <a href="{{ route('game.lobby', $quiz) }}" class="btn btn-outline-primary">Запустить</a>
                            <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-outline-secondary">Изменить</a>
                            <form action="{{ route('quizzes.destroy', $quiz) }}" method="POST"
                                  onsubmit="return confirm('Удалить викторину?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $quizzes->links() }}
@endif
@endsection
