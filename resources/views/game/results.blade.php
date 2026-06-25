@extends('layouts.app')
@section('title', 'Итоги игры')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Итоги: {{ $session->quiz->title }}</h1>
    @if(auth()->id() === $session->host_id || auth()->user()->isAdmin())
    <div class="dropdown">
        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
            Экспорт
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('export.csv', $session) }}">Скачать CSV</a></li>
            <li><a class="dropdown-item" href="{{ route('export.excel', $session) }}">Скачать Excel</a></li>
            <li>
                <form action="{{ route('export.pdf', $session) }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item">Сформировать PDF (фон)</button>
                </form>
            </li>
        </ul>
    </div>
    @endif
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">Таблица лидеров</div>
            <div class="list-group list-group-flush">
                @foreach($leaderboard as $i => $participant)
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div>
                            <span class="fw-semibold me-2">
                                @if($i === 0) 1
                                @elseif($i === 1) 2
                                @elseif($i === 2) 3
                                @else {{ $i + 1 }}
                                @endif.
                            </span>
                            {{ $participant->user->name }}
                            @if($participant->user_id === auth()->id())
                                <span class="badge bg-light text-dark border ms-1">Вы</span>
                            @endif
                        </div>
                        <strong>{{ $participant->total_score }} очков</strong>
                    </div>
                    <div class="progress" style="height:6px">
                        @php $max = $leaderboard->first()?->total_score ?: 1; @endphp
                        <div class="progress-bar {{ $i === 0 ? 'bg-warning' : 'bg-primary' }}"
                             style="width:{{ max(5, round($participant->total_score / $max * 100)) }}%"></div>
                    </div>
                    <div class="small text-muted mt-1">
                        Правильных: {{ $participant->correct_answers }}, Неверных: {{ $participant->wrong_answers }}
                    </div>
                </div>
                @endforeach
                @if($leaderboard->isEmpty())
                    <div class="list-group-item text-muted text-center">Нет данных</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">Статистика по вопросам</div>
            <div class="card-body overflow-auto" style="max-height:500px">
                @foreach($questionStats as $i => $qs)
                <div class="mb-4">
                    <p class="mb-1"><strong>{{ $i + 1 }}. {{ $qs['question']->body }}</strong></p>
                    <div class="small text-muted mb-2">
                        Ответили: {{ $qs['total_answers'] }}, Правильных: {{ $qs['correct_count'] }}
                        @if($qs['total_answers'] > 0)
                            ({{ round($qs['correct_count'] / $qs['total_answers'] * 100) }}%)
                        @endif
                    </div>
                    @foreach($qs['stats'] as $stat)
                    <div class="mb-1">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="{{ $stat['is_correct'] ? 'text-success fw-semibold' : '' }}">{{ $stat['body'] }}</span>
                            <span>{{ $stat['count'] }} ({{ $stat['percent'] }}%)</span>
                        </div>
                        <div class="progress" style="height:8px">
                            <div class="progress-bar {{ $stat['is_correct'] ? 'bg-success' : 'bg-secondary' }}"
                                 style="width:{{ $stat['percent'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @if(!$loop->last)<hr>@endif
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Распределение баллов</div>
    <div class="card-body">
        <canvas id="scores-chart" height="80"></canvas>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">На главную</a>
    @if(auth()->id() === $session->host_id)
        <a href="{{ route('quizzes.show', $session->quiz) }}" class="btn btn-outline-primary">К викторине</a>
    @endif
</div>
@endsection

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@push('scripts')
<script>
const labels = @json($leaderboard->pluck('user.name'));
const data = @json($leaderboard->pluck('total_score'));

new Chart(document.getElementById('scores-chart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Очки',
            data,
            backgroundColor: 'rgba(13, 110, 253, 0.7)',
            borderColor: 'rgba(13, 110, 253, 1)',
            borderWidth: 1,
        }],
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } },
    },
});
</script>
@endpush
