@extends('layouts.app')
@section('title', 'Администрирование')

@section('content')
<h1 class="h3 mb-4">Панель администратора</h1>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small mb-1">Пользователей</div>
                <div class="fs-3 fw-bold">{{ $stats['total_users'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small mb-1">Викторин</div>
                <div class="fs-3 fw-bold">{{ $stats['total_quizzes'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small mb-1">Всего сессий</div>
                <div class="fs-3 fw-bold">{{ $stats['total_sessions'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small mb-1">Активных сессий</div>
                <div class="fs-3 fw-bold {{ $stats['active_sessions'] > 0 ? 'text-danger' : '' }}">
                    {{ $stats['active_sessions'] }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Последние действия</span>
                <a href="{{ route('admin.activity-log') }}" class="btn btn-sm btn-outline-secondary">Все</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Время</th>
                            <th>Пользователь</th>
                            <th>Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentLogs as $log)
                        <tr>
                            <td class="text-muted small">{{ $log->created_at->format('d.m H:i') }}</td>
                            <td>{{ $log->user?->name ?? 'Аноним' }}</td>
                            <td><code class="small">{{ $log->action }}</code></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Быстрые ссылки</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.users') }}" class="list-group-item list-group-item-action">Управление пользователями</a>
                <a href="{{ route('admin.quizzes') }}" class="list-group-item list-group-item-action">Все викторины</a>
                <a href="{{ route('admin.sessions') }}" class="list-group-item list-group-item-action">Игровые сессии</a>
                <a href="{{ route('admin.activity-log') }}" class="list-group-item list-group-item-action">Журнал действий</a>
            </div>
        </div>
    </div>
</div>
@endsection
