@extends('layouts.app')
@section('title', 'Журнал действий')

@section('content')
<h1 class="h3 mb-4">Журнал действий</h1>

<form action="{{ route('admin.activity-log') }}" method="GET" class="row g-2 mb-3">
    <div class="col-auto">
        <input type="text" name="action" class="form-control" placeholder="Действие"
               value="{{ request('action') }}">
    </div>
    <div class="col-auto">
        <input type="number" name="user_id" class="form-control" placeholder="ID пользователя"
               value="{{ request('user_id') }}">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Фильтровать</button>
    </div>
    @if(request()->hasAny(['action', 'user_id']))
    <div class="col-auto">
        <a href="{{ route('admin.activity-log') }}" class="btn btn-outline-secondary">Сбросить</a>
    </div>
    @endif
</form>

<div class="table-responsive">
    <table class="table table-sm table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Время</th>
                <th>Пользователь</th>
                <th>Действие</th>
                <th>Объект</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td class="text-muted small text-nowrap">{{ $log->created_at->format('d.m.Y H:i:s') }}</td>
                <td>
                    @if($log->user)
                        <span title="{{ $log->user->email }}">{{ $log->user->name }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td><code class="small">{{ $log->action }}</code></td>
                <td class="small text-muted">
                    @if($log->subject_type)
                        {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                    @else
                        -
                    @endif
                </td>
                <td class="small text-muted">{{ $log->ip_address }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $logs->withQueryString()->links() }}
@endsection
