@extends('layouts.app')
@section('title', 'Пользователи')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Пользователи</h1>
</div>

<form action="{{ route('admin.users') }}" method="GET" class="row g-2 mb-3">
    <div class="col-auto">
        <input type="text" name="search" class="form-control" placeholder="Поиск по имени или email"
               value="{{ request('search') }}">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Найти</button>
    </div>
    @if(request('search'))
    <div class="col-auto">
        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary">Сбросить</a>
    </div>
    @endif
</form>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Роль</th>
                <th>Зарегистрирован</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td class="text-muted small">{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'moderator' ? 'warning text-dark' : 'secondary') }}">
                        {{ ['admin' => 'Администратор', 'moderator' => 'Модератор', 'player' => 'Игрок'][$user->role] }}
                    </span>
                </td>
                <td>{{ $user->created_at->format('d.m.Y') }}</td>
                <td>
                    @if($user->id !== auth()->id())
                    <form action="{{ route('admin.users.role', $user) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="role" class="form-select form-select-sm" style="width:auto">
                            <option value="player" {{ $user->role === 'player' ? 'selected' : '' }}>Игрок</option>
                            <option value="moderator" {{ $user->role === 'moderator' ? 'selected' : '' }}>Модератор</option>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Администратор</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-primary">Сохранить</button>
                    </form>
                    @else
                        <span class="text-muted small">Вы</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $users->withQueryString()->links() }}
@endsection
