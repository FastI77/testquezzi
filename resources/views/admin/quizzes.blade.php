@extends('layouts.app')
@section('title', 'Все викторины')

@section('content')
<h1 class="h3 mb-4">Все викторины</h1>

<form action="{{ route('admin.quizzes') }}" method="GET" class="row g-2 mb-3">
    <div class="col-auto">
        <input type="text" name="search" class="form-control" placeholder="Поиск по названию"
               value="{{ request('search') }}">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Найти</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Название</th>
                <th>Автор</th>
                <th>Статус</th>
                <th>Создана</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($quizzes as $quiz)
            <tr>
                <td><a href="{{ route('quizzes.show', $quiz) }}">{{ $quiz->title }}</a></td>
                <td>{{ $quiz->author->name }}</td>
                <td>
                    <span class="badge bg-{{ $quiz->status === 'draft' ? 'secondary' : ($quiz->status === 'live' ? 'danger' : 'success') }}">
                        {{ ['draft' => 'Черновик', 'active' => 'Активна', 'live' => 'Live', 'finished' => 'Завершена'][$quiz->status] }}
                    </span>
                </td>
                <td>{{ $quiz->created_at->format('d.m.Y') }}</td>
                <td>
                    <form action="{{ route('admin.quizzes.destroy', $quiz) }}" method="POST"
                          onsubmit="return confirm('Удалить викторину?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $quizzes->withQueryString()->links() }}
@endsection
