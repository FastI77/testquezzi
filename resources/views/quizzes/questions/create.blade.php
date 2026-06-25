@extends('layouts.app')
@section('title', 'Добавить вопрос')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('quizzes.questions.index', $quiz) }}" class="btn btn-sm btn-outline-secondary me-3">Назад</a>
            <h1 class="h3 mb-0">Добавить вопрос</h1>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('quizzes.questions.store', $quiz) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="body" class="form-label">Текст вопроса <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('body') is-invalid @enderror"
                                  id="body" name="body" rows="3" required maxlength="1000">{{ old('body') }}</textarea>
                        @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="timer_seconds" class="form-label">Время на ответ (секунды) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('timer_seconds') is-invalid @enderror"
                               id="timer_seconds" name="timer_seconds" value="{{ old('timer_seconds', 30) }}"
                               min="10" max="120" required>
                        <div class="form-text">От 10 до 120 секунд.</div>
                        @error('timer_seconds')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="media" class="form-label">Изображение или видео</label>
                        <input type="file" class="form-control @error('media') is-invalid @enderror"
                               id="media" name="media" accept="image/*,video/mp4,video/webm">
                        <div class="form-text">JPG, PNG, GIF, MP4, WebM. Максимум 10 МБ.</div>
                        @error('media')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <h5 class="mb-3">Варианты ответов</h5>
                    @error('answers')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    @error('correct_answer')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    <div id="answers-container">
                        @for($i = 0; $i < 4; $i++)
                        <div class="input-group mb-2">
                            <div class="input-group-text">
                                <input type="radio" name="correct_answer" value="{{ $i }}"
                                       {{ old('correct_answer', 0) == $i ? 'checked' : '' }}
                                       title="Правильный ответ">
                            </div>
                            <input type="text"
                                   class="form-control @error('answers.' . $i) is-invalid @enderror"
                                   name="answers[{{ $i }}]"
                                   value="{{ old('answers.' . $i) }}"
                                   placeholder="Вариант {{ $i + 1 }}"
                                   {{ $i < 2 ? 'required' : '' }}
                                   maxlength="255">
                            @error('answers.' . $i)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        @endfor
                    </div>
                    <div class="form-text mb-4">Отметьте радиокнопку напротив правильного ответа. Первые два обязательны.</div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Добавить вопрос</button>
                        <button type="submit" name="add_another" value="1" class="btn btn-outline-primary">
                            Добавить и ещё один
                        </button>
                        <a href="{{ route('quizzes.questions.index', $quiz) }}" class="btn btn-outline-secondary">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
