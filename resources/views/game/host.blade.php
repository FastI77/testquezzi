@extends('layouts.app')
@section('title', 'Управление игрой')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 mb-0">{{ $session->quiz->title }}</h1>
            <span class="badge bg-{{ $session->isWaiting() ? 'warning text-dark' : ($session->isActive() ? 'danger' : 'secondary') }} fs-6">
                {{ $session->isWaiting() ? 'Ожидание' : ($session->isActive() ? 'Идёт игра' : 'Завершена') }}
            </span>
        </div>

        <div id="host-panel">
            @if($session->isWaiting())
            <div class="card mb-4" id="waiting-card">
                <div class="card-body text-center py-5">
                    <h4>Ожидание участников</h4>
                    <p class="text-muted">Код: <strong class="fs-3">{{ $session->quiz->join_code }}</strong></p>
                    <p class="text-muted mb-4">Участников подключилось: <span id="participant-count">{{ $session->participants->count() }}</span></p>
                    <button id="btn-begin" class="btn btn-success btn-lg">Начать игру</button>
                </div>
            </div>
            @endif

            <div id="question-card" class="{{ $session->isWaiting() ? 'd-none' : '' }}">
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Вопрос <span id="q-index">1</span> из {{ $session->quiz->questions->count() }}</span>
                        <span class="badge bg-danger fs-5" id="timer-display">--</span>
                    </div>
                    <div class="card-body">
                        <div id="media-container" class="mb-3"></div>
                        <p class="fs-5 mb-3" id="question-body">Нажмите "Начать игру"</p>
                        <div class="row g-2" id="answers-grid"></div>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Ответили: <span id="answered-count">0</span> / <span id="total-players">{{ $session->participants->count() }}</span></span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="auto-advance-hint" class="text-muted small d-none">
                                Автопереключение через <span id="auto-countdown"></span> сек.
                            </span>
                            <button id="btn-next" class="btn btn-primary btn-sm">Следующий сейчас</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Таблица лидеров</div>
            <div id="leaderboard" class="list-group list-group-flush">
                @foreach($session->participants as $i => $p)
                <div class="list-group-item d-flex justify-content-between align-items-center" data-uid="{{ $p->user_id }}">
                    <span>{{ $i + 1 }}. {{ $p->user->name }}</span>
                    <span class="badge bg-primary">{{ $p->total_score }}</span>
                </div>
                @endforeach
                @if($session->participants->isEmpty())
                    <div class="list-group-item text-muted text-center">Ожидание участников...</div>
                @endif
            </div>
        </div>

        @if($session->isFinished())
        <div class="card">
            <div class="card-body text-center">
                <a href="{{ route('game.results', $session) }}" class="btn btn-primary w-100">Посмотреть итоги</a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    const SESSION_ID = {{ $session->id }};
    const QUESTIONS = @json($questions);

    let currentIndex = {{ $session->current_question_index }};
    let timerInterval = null;
    let answeredCount = 0;

    function post(url, data = {}) {
        return fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.CSRF_TOKEN },
            body: JSON.stringify(data),
        }).then(r => r.json());
    }

    function renderQuestion(q, startedAt) {
        document.getElementById('q-index').textContent = currentIndex + 1;
        document.getElementById('question-body').textContent = q.body;
        answeredCount = 0;
        document.getElementById('answered-count').textContent = 0;

        const mediaEl = document.getElementById('media-container');
        mediaEl.innerHTML = '';
        if (q.media_type === 'image' && q.media_url) {
            mediaEl.innerHTML = `<img src="${q.media_url}" class="img-fluid rounded mb-2" alt="">`;
        } else if (q.media_type === 'video' && q.media_url) {
            mediaEl.innerHTML = `<video src="${q.media_url}" class="w-100 rounded mb-2" controls></video>`;
        }

        const grid = document.getElementById('answers-grid');
        grid.innerHTML = q.answers.map(a => `
            <div class="col-6">
                <div class="p-3 rounded border ${a.is_correct ? 'border-success bg-success bg-opacity-10' : ''}">
                    ${a.body} ${a.is_correct ? '<span class="text-success small">(верный)</span>' : ''}
                </div>
            </div>
        `).join('');

        startTimer(startedAt || Date.now(), q.timer_seconds);
    }

    function startTimer(startedAt, totalSeconds) {
        clearInterval(timerInterval);
        const endAt = new Date(startedAt).getTime() + totalSeconds * 1000;
        const hint = document.getElementById('auto-advance-hint');
        const countdown = document.getElementById('auto-countdown');

        hint.classList.add('d-none');

        timerInterval = setInterval(() => {
            const remaining = Math.max(0, Math.round((endAt - Date.now()) / 1000));
            document.getElementById('timer-display').textContent = remaining + ' сек.';

            if (remaining === 0) {
                clearInterval(timerInterval);
                // Show countdown to auto-advance (job fires ~2s after timer)
                hint.classList.remove('d-none');
                let autoSecs = 2;
                countdown.textContent = autoSecs;
                const autoInterval = setInterval(() => {
                    autoSecs--;
                    countdown.textContent = Math.max(0, autoSecs);
                    if (autoSecs <= 0) clearInterval(autoInterval);
                }, 1000);
            }
        }, 500);
    }

    // Pusher presence channel
    const pusher = new Pusher(window.PUSHER_KEY, { cluster: window.PUSHER_CLUSTER });
    const channel = pusher.subscribe('presence-game.' + SESSION_ID);

    channel.bind('App\\Events\\AnswerSubmitted', data => {
        answeredCount++;
        document.getElementById('answered-count').textContent = answeredCount;
        updateLeaderboard(data.leaderboard);
    });

    // Fired by AdvanceQuestion job — update host view when auto-advance happens
    channel.bind('App\\Events\\NextQuestion', data => {
        currentIndex = data.question_index;
        renderQuestion(QUESTIONS[currentIndex], data.started_at);
    });

    channel.bind('App\\Events\\GameFinished', data => {
        window.location.href = data.results_url;
    });

    channel.bind('pusher:member_added', () => {
        const cnt = document.getElementById('participant-count');
        if (cnt) cnt.textContent = parseInt(cnt.textContent) + 1;
        const total = document.getElementById('total-players');
        if (total) total.textContent = parseInt(total.textContent) + 1;
    });

    function updateLeaderboard(board) {
        const el = document.getElementById('leaderboard');
        el.innerHTML = board.map((p, i) => `
            <div class="list-group-item d-flex justify-content-between align-items-center" data-uid="${p.user_id}">
                <span>${i + 1}. ${p.name}</span>
                <span class="badge bg-primary">${p.total_score}</span>
            </div>
        `).join('');
    }

    // Begin game
    const btnBegin = document.getElementById('btn-begin');
    if (btnBegin) {
        btnBegin.addEventListener('click', () => {
            btnBegin.disabled = true;
            post('{{ route('game.begin', $session) }}').then(() => {
                document.getElementById('waiting-card').classList.add('d-none');
                document.getElementById('question-card').classList.remove('d-none');
                renderQuestion(QUESTIONS[0], Date.now());
            });
        });
    }

    // Next question
    document.getElementById('btn-next').addEventListener('click', () => {
        clearInterval(timerInterval);
        post('{{ route('game.advance', $session) }}').then(data => {
            if (data.finished) {
                window.location.href = data.redirect;
                return;
            }
            currentIndex = data.question_index;
            renderQuestion(QUESTIONS[currentIndex], Date.now());
        });
    });

    // If game already active
    @if($session->isActive())
    renderQuestion(QUESTIONS[currentIndex], '{{ $session->question_started_at?->toISOString() }}');
    @endif
})();
</script>
@endpush
