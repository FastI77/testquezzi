# QuizPlatform

Платформа для проведения онлайн-викторин в реальном времени на Laravel 10.

## Стек

- **Backend:** Laravel 10, PHP 8.1+
- **Realtime:** Laravel Broadcasting + Pusher
- **Frontend:** Bootstrap 5, Chart.js (CDN), Vanilla JS
- **БД:** MySQL 8+
- **Кэш / Очереди:** Redis + Laravel Horizon
- **Экспорт:** Maatwebsite/Laravel-Excel, barryvdh/laravel-dompdf
- **Медиа:** Intervention Image

---

## Установка

### 1. Клонировать и установить зависимости

```bash
git clone <repo>
cd quiz-platform
composer install
npm install    # если используете Vite/Mix
```

### 2. Настроить окружение

```bash
cp .env.example .env
php artisan key:generate
```

Отредактируйте `.env`:
```
DB_DATABASE=quiz_platform
DB_USERNAME=root
DB_PASSWORD=your_password

BROADCAST_DRIVER=pusher
PUSHER_APP_ID=...
PUSHER_APP_KEY=...
PUSHER_APP_SECRET=...
PUSHER_APP_CLUSTER=mt1

QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
```

### 3. База данных

```bash
php artisan migrate
php artisan db:seed
```

После сидинга:
- Admin: `admin@example.com` / `password`
- Player: `player1@example.com` / `password`

### 4. Storage symlink

```bash
php artisan storage:link
```

### 5. Очереди (для экспорта PDF)

```bash
php artisan horizon
# или
php artisan queue:work
```

### 6. Запуск

```bash
php artisan serve
```

---

## Структура модулей

```
app/
  Http/Controllers/
    AuthController.php         — вход, регистрация, выход
    DashboardController.php    — главная страница
    QuizController.php         — CRUD викторин
    QuestionController.php     — CRUD вопросов + переупорядочение
    GameController.php         — игровой цикл (старт, ответы, переключение)
    ChatController.php         — чат в реальном времени
    ExportController.php       — CSV / Excel / PDF
    AdminController.php        — панель администратора
  Events/
    GameStarted.php            — старт игры (broadcast)
    NextQuestion.php           — переход к следующему вопросу
    AnswerSubmitted.php        — ответ игрока + обновление лидерборда
    GameFinished.php           — завершение игры
    MessageSent.php            — сообщение в чате
  Models/
    User, Quiz, Question, Answer
    GameSession, GameParticipant, PlayerAnswer
    ChatMessage, ActivityLog
  Policies/
    QuizPolicy.php
    GameSessionPolicy.php
  Exports/
    GameResultsExport.php      — Excel
  Jobs/
    GeneratePdfReport.php      — фоновая генерация PDF
```

## Начисление очков

| Событие              | Очки                          |
|----------------------|-------------------------------|
| Правильный ответ     | = оставшееся время (сек.)     |
| Самый быстрый ответ  | + 20 бонусных очков           |
| Неверный ответ       | -5 очков                      |

## Роли пользователей

| Роль       | Возможности                                              |
|------------|----------------------------------------------------------|
| player     | Создавать викторины, играть, смотреть итоги              |
| moderator  | + удалять сообщения в чате                               |
| admin      | + панель администратора, смена ролей, удаление всего     |

## Экспорт результатов

- **CSV** — прямая отдача без очереди
- **Excel** — через Maatwebsite/Laravel-Excel
- **PDF** — фоновая задача через Queue (Horizon), сохраняется в `storage/app/public/exports/`

## API (Sanctum)

Все эндпоинты защищены CSRF для web-сессий.
Для мобильных клиентов используйте токены Sanctum:

```
POST /sanctum/token  — получить токен
Authorization: Bearer <token>
```
