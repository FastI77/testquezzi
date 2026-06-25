@extends('layouts.app')
@section('title', 'Игра: ' . $session->quiz->title)

@section('content')
<div class="row g-4">
    {{-- Основная игровая зона --}}
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 mb-0">{{ $session->quiz->title }}</h1>
            <div>
                <span class="text-muted small me-2">Ваши очки:</span>
                <strong id="my-score" class="fs-5">{{ $participant->total_score }}</strong>
            </div>
        </div>

        {{-- Ожидание старта --}}
        <div id="waiting-screen" class="{{ $session->isActive() ? 'd-none' : '' }}">
            <div class="card">
                <div class="card-body text-center py-5">
                    <h4>Ожидание начала игры</h4>
                    <p class="text-muted">Организатор запустит игру в ближайшее время.</p>
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Загрузка...</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Игровая карточка с вопросом --}}
        <div id="game-screen" class="{{ $session->isWaiting() ? 'd-none' : '' }}">
            {{-- Таймер и прогресс --}}
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">Вопрос <span id="q-num">1</span> из {{ $session->quiz->questions->count() }}</span>
                <div class="d-flex align-items-center gap-2">
                    <div class="progress flex-grow-1" style="width:120px; height:8px">
                        <div class="progress-bar bg-danger" id="timer-bar" role="progressbar" style="width:100%"></div>
                    </div>
                    <span class="badge bg-danger" id="timer-text">--</span>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <div id="media-container" class="mb-3"></div>
                    <p class="fs-5" id="question-body">Загрузка вопроса...</p>
                </div>
            </div>

            {{-- Варианты ответов --}}
            <div class="row g-2 mb-3" id="answers-grid"></div>

            {{-- Результат ответа --}}
            <div id="answer-result" class="d-none">
                <div class="alert" id="result-alert" role="alert">
                    <strong id="result-text"></strong>
                    <span id="result-score" class="ms-2"></span>
                </div>
                <p class="text-muted small text-center">Ожидаем следующий вопрос...</p>
            </div>
        </div>

        {{-- Экран завершения --}}
        <div id="finished-screen" class="d-none">
            <div class="card">
                <div class="card-body text-center py-5">
                    <h4>Игра завершена!</h4>
                    <p class="text-muted">Итоговый счёт: <strong class="fs-4" id="final-score">{{ $participant->total_score }}</strong></p>
                    <a id="results-link" href="{{ route('game.results', $session) }}" class="btn btn-primary">Посмотреть итоги</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Боковая панель --}}
    <div class="col-lg-4">
        {{-- Таблица лидеров --}}
        <div class="card mb-3">
            <div class="card-header">Топ-10</div>
            <div id="leaderboard" class="list-group list-group-flush">
                @foreach($session->participants->take(10) as $i => $p)
                <div class="list-group-item d-flex justify-content-between align-items-center {{ $p->user_id === auth()->id() ? 'bg-light fw-semibold' : '' }}" data-uid="{{ $p->user_id }}">
                    <span>{{ $i + 1 }}. {{ $p->user->name }}</span>
                    <div>
                        <div class="progress mb-1" style="width:60px; height:5px">
                            <div class="progress-bar" style="width:{{ $p->total_score > 0 ? min(100, $p->total_score) : 0 }}%"></div>
                        </div>
                        <span class="badge bg-secondary">{{ $p->total_score }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Чат --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Чат</span>
                <select id="chat-recipient" class="form-select form-select-sm" style="width:auto">
                    <option value="">Всем</option>
                    @foreach($session->participants as $p)
                        @if($p->user_id !== auth()->id())
                            <option value="{{ $p->user_id }}">{{ $p->user->name }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div id="chat-messages" class="p-2 overflow-auto" style="height:200px; font-size:0.875rem">
                <div class="text-muted text-center mt-3">Сообщений нет</div>
            </div>
            <div class="card-footer">
                <div class="input-group input-group-sm">
                    <input type="text" id="chat-input" class="form-control" placeholder="Сообщение..." maxlength="500">
                    <button id="chat-send" class="btn btn-outline-secondary">Отправить</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    const SESSION_ID = {{ $session->id }};
    const MY_USER_ID = window.AUTH_USER_ID;
    const QUESTION_COUNT = {{ $session->quiz->questions->count() }};

    let currentQuestionId = null;
    let currentTimerSeconds = 0;
    let timerInterval = null;
    let answered = false;
    let questionStartedAt = null;

    function post(url, data = {}) {
        return fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.CSRF_TOKEN },
            body: JSON.stringify(data),
        }).then(r => r.json());
    }

    function renderQuestion(q, startedAt, index) {
        answered = false;
        currentQuestionId = q.id;
        currentTimerSeconds = q.timer_seconds;
        questionStartedAt = new Date(startedAt).getTime();

        document.getElementById('waiting-screen').classList.add('d-none');
        document.getElementById('game-screen').classList.remove('d-none');
        document.getElementById('answer-result').classList.add('d-none');
        document.getElementById('q-num').textContent = index + 1;
        document.getElementById('question-body').textContent = q.body;

        const mediaEl = document.getElementById('media-container');
        mediaEl.innerHTML = '';
        if (q.media_type === 'image' && q.media_url) {
            mediaEl.innerHTML = `<img src="${q.media_url}" class="img-fluid rounded" alt="">`;
        } else if (q.media_type === 'video' && q.media_url) {
            mediaEl.innerHTML = `<video src="${q.media_url}" class="w-100 rounded" controls></video>`;
        }

        const colors = ['btn-outline-primary', 'btn-outline-warning', 'btn-outline-success', 'btn-outline-danger'];
        const grid = document.getElementById('answers-grid');
        grid.innerHTML = q.answers.map((a, i) => `
            <div class="col-6">
                <button class="btn ${colors[i % colors.length]} w-100 py-3 answer-btn" data-id="${a.id}">
                    ${a.body}
                </button>
            </div>
        `).join('');

        grid.querySelectorAll('.answer-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (answered) return;
                selectAnswer(this.dataset.id, q.id);
            });
        });

        startTimer(startedAt, q.timer_seconds);
    }

    function startTimer(startedAt, totalSeconds) {
        clearInterval(timerInterval);
        const endAt = new Date(startedAt).getTime() + totalSeconds * 1000;

        timerInterval = setInterval(() => {
            const remaining = Math.max(0, Math.round((endAt - Date.now()) / 1000));
            const pct = Math.round(remaining / totalSeconds * 100);
            document.getElementById('timer-text').textContent = remaining + ' сек.';
            document.getElementById('timer-bar').style.width = pct + '%';

            if (remaining === 0) {
                clearInterval(timerInterval);
                if (!answered) {
                    document.querySelectorAll('.answer-btn').forEach(b => b.disabled = true);
                    showResult(false, 0, false, null);
                }
            }
        }, 250);
    }

    function selectAnswer(answerId, questionId) {
        answered = true;
        const timeTaken = Date.now() - questionStartedAt;

        document.querySelectorAll('.answer-btn').forEach(b => b.disabled = true);

        post('{{ route('game.answer', $session) }}', {
            answer_id: parseInt(answerId),
            question_id: parseInt(questionId),
            time_taken_ms: timeTaken,
        }).then(data => {
            if (data.error) return;

            document.querySelectorAll('.answer-btn').forEach(btn => {
                const id = parseInt(btn.dataset.id);
                btn.classList.remove('btn-outline-primary','btn-outline-warning','btn-outline-success','btn-outline-danger');
                if (id === data.correct_answer_id) {
                    btn.classList.add('btn-success');
                } else if (id === parseInt(answerId)) {
                    btn.classList.add('btn-danger');
                } else {
                    btn.classList.add('btn-outline-secondary');
                }
            });

            showResult(data.is_correct, data.score_earned, data.is_fastest, data.correct_answer_id);

            const myScoreEl = document.getElementById('my-score');
            myScoreEl.textContent = parseInt(myScoreEl.textContent) + data.score_earned;
        });
    }

    function showResult(isCorrect, scoreEarned, isFastest, correctAnswerId) {
        const resultEl = document.getElementById('answer-result');
        const alertEl = document.getElementById('result-alert');
        const textEl = document.getElementById('result-text');
        const scoreEl = document.getElementById('result-score');

        resultEl.classList.remove('d-none');
        alertEl.className = 'alert ' + (isCorrect ? 'alert-success' : 'alert-danger');
        textEl.textContent = isCorrect ? 'Правильно!' : 'Неверно';
        scoreEl.textContent = scoreEarned > 0 ? '+' + scoreEarned + ' очков' : (scoreEarned < 0 ? scoreEarned + ' очков' : '');

        if (isFastest) {
            scoreEl.textContent += ' (самый быстрый!)';
        }
    }

    function updateLeaderboard(board) {
        const el = document.getElementById('leaderboard');
        el.innerHTML = board.map((p, i) => `
            <div class="list-group-item d-flex justify-content-between align-items-center ${p.user_id == MY_USER_ID ? 'bg-light fw-semibold' : ''}">
                <span>${i + 1}. ${p.name}</span>
                <span class="badge bg-secondary">${p.total_score}</span>
            </div>
        `).join('');
    }

    // Pusher
    const pusher = new Pusher(window.PUSHER_KEY, { cluster: window.PUSHER_CLUSTER });
    const channel = pusher.subscribe('presence-game.' + SESSION_ID);

    channel.bind('App\\Events\\GameStarted', data => {
        renderQuestion(data.question, data.started_at, 0);
    });

    channel.bind('App\\Events\\NextQuestion', data => {
        renderQuestion(data.question, data.started_at, data.question_index);
    });

    channel.bind('App\\Events\\AnswerSubmitted', data => {
        updateLeaderboard(data.leaderboard);
    });

    channel.bind('App\\Events\\GameFinished', data => {
        clearInterval(timerInterval);
        document.getElementById('game-screen').classList.add('d-none');
        document.getElementById('finished-screen').classList.remove('d-none');
        document.getElementById('results-link').href = data.results_url;
    });

    channel.bind('App\\Events\\MessageSent', data => {
        if (!data.is_private || data.user_id == MY_USER_ID || data.recipient_id == MY_USER_ID) {
            appendChatMessage(data);
        }
    });

    // Chat
    function appendChatMessage(msg) {
        const container = document.getElementById('chat-messages');
        const isEmpty = container.querySelector('.text-muted');
        if (isEmpty) container.innerHTML = '';

        const div = document.createElement('div');
        div.className = 'mb-1';
        const prefix = msg.is_private ? `<em class="text-muted">(личное)</em> ` : '';
        div.innerHTML = `${prefix}<strong>${msg.user_name}:</strong> ${msg.message}`;
        container.appendChild(div);
        container.scrollTop = container.scrollHeight;
    }

    document.getElementById('chat-send').addEventListener('click', sendMessage);
    document.getElementById('chat-input').addEventListener('keydown', e => {
        if (e.key === 'Enter') sendMessage();
    });

    function sendMessage() {
        const input = document.getElementById('chat-input');
        const message = input.value.trim();
        if (!message) return;

        const recipientId = document.getElementById('chat-recipient').value || null;

        fetch('{{ route('chat.store', $session) }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.CSRF_TOKEN },
            body: JSON.stringify({ message, recipient_id: recipientId ? parseInt(recipientId) : null }),
        }).then(r => r.json()).then(data => {
            appendChatMessage({
                user_id: MY_USER_ID,
                user_name: window.AUTH_USER_NAME,
                message: data.message,
                is_private: data.is_private,
            });
            input.value = '';
        });
    }

    // Load initial chat
    fetch('{{ route('chat.index', $session) }}')
        .then(r => r.json())
        .then(messages => {
            if (messages.length > 0) {
                document.getElementById('chat-messages').innerHTML = '';
                messages.forEach(appendChatMessage);
            }
        });

    @if($session->isActive())
    // If rejoining active game, render current question
    const qData = @json($session->currentQuestion()?->load('answers'));
    if (qData) {
        renderQuestion({
            id: qData.id,
            body: qData.body,
            timer_seconds: qData.timer_seconds,
            media_type: qData.media_type,
            media_url: qData.media_path ? '/storage/' + qData.media_path : null,
            answers: qData.answers.map(a => ({ id: a.id, body: a.body })),
        }, '{{ $session->question_started_at?->toISOString() }}', {{ $session->current_question_index }});
    }
    @endif
})();
</script>
@endpush
