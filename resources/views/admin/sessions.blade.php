@extends('layouts.app')
@section('title', 'Игровые сессии')

@section('content')
<h1 class="h3 mb-4">Игровые сессии</h1>

<form action="{{ route('admin.sessions') }}" method="GET" class="row g-2 mb-3">
    <div class="col-auto">
        <select name="status" class="form-select">
            <option value="">Все статусы</option>
            <option value="waiting" {{ request('status') === 'waiting' ? 'selected' : '' }}>Ожидание</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Активные</option>
            <option value="finished" {{ request('status') === 'finished' ? 'selected' : '' }}>Завершённые</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Применить</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Викторина</th>
                <th>Хост</th>
                <th>Статус</th>
                <th>Начата</th>
                <th>Завершена</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($sessions as $session)
            <tr>
                <td class="text-muted small">{{ $session->id }}</td>
                <td>{{ $session->quiz->title }}</td>
                <td>{{ $session->host->name }}</td>
                <td>
                    <span class="badge bg-{{ $session->status === 'waiting' ? 'warning text-dark' : ($session->status === 'active' ? 'danger' : 'secondary') }}">
                        {{ ['waiting' => 'Ожидание', 'active' => 'Идёт', 'finished' => 'Завершена'][$session->status] }}
                    </span>
                </td>
                <td>{{ $session->started_at?->format('d.m.Y H:i') ?? '-' }}</td>
                <td>{{ $session->finished_at?->format('d.m.Y H:i') ?? '-' }}</td>
                <td>
                    @if($session->isFinished())
                        <a href="{{ route('game.results', $session) }}" class="btn btn-sm btn-outline-secondary">Итоги</a>
                    @elseif($session->isActive())
                        <a href="{{ route('game.host', $session) }}" class="btn btn-sm btn-outline-primary">Наблюдать</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $sessions->withQueryString()->links() }}
@endsection
