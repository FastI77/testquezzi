<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Отчёт по игре: {{ $session->quiz->title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        h2 { font-size: 14px; margin-top: 20px; margin-bottom: 8px; border-bottom: 1px solid #ccc; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th { background: #f0f0f0; text-align: left; padding: 6px 8px; border: 1px solid #ddd; }
        td { padding: 5px 8px; border: 1px solid #ddd; }
        .bar-bg { background: #eee; height: 10px; border-radius: 3px; }
        .bar { background: #4e73df; height: 10px; border-radius: 3px; }
        .correct { color: #1a7a1a; font-weight: bold; }
        .meta { color: #666; font-size: 11px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <h1>Итоги игры: {{ $session->quiz->title }}</h1>
    <div class="meta">
        Дата: {{ $session->finished_at?->format('d.m.Y H:i') ?? 'N/A' }} &nbsp;|&nbsp;
        Хост: {{ $session->host->name }} &nbsp;|&nbsp;
        Участников: {{ $session->participants->count() }}
    </div>

    <h2>Таблица лидеров</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Игрок</th>
                <th>Очки</th>
                <th>Правильных</th>
                <th>Неверных</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaderboard as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->total_score }}</td>
                <td>{{ $p->correct_answers }}</td>
                <td>{{ $p->wrong_answers }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Статистика по вопросам</h2>
    @foreach($questionStats as $i => $qs)
    <p><strong>{{ $i + 1 }}. {{ $qs['question']->body }}</strong></p>
    <table>
        <thead>
            <tr>
                <th>Вариант</th>
                <th>Ответов</th>
                <th>%</th>
            </tr>
        </thead>
        <tbody>
            @foreach($qs['stats'] as $stat)
            <tr>
                <td class="{{ $stat['is_correct'] ? 'correct' : '' }}">{{ $stat['body'] }}</td>
                <td>{{ $stat['count'] }}</td>
                <td>{{ $stat['percent'] }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endforeach
</body>
</html>
