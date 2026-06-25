@extends('layouts.app')
@section('title', 'Редактировать вопрос')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('quizzes.questions.index', $quiz) }}" class="btn btn-sm btn-outline-secondary me-3">Назад</a>
            <h1 class="h3 mb-0">Редактировать вопрос</h1>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('quizzes.questions.update', [$quiz, $question]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="body" class="form-label">Текст вопроса <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('body') is-invalid @enderror"
                                  id="body" name="body" rows="3" required maxlength="1000">{{ old('body', $question->body) }}</textarea>
                        @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="timer_seconds" class="form-label">Время на ответ (секунды)</label>
                        <input type="number" class="form-control @error('timer_seconds') is-invalid @enderror"
                               id="timer_seconds" name="timer_seconds"
                               value="{{ old('timer_seconds', $question->timer_seconds) }}"
                               min="10" max="120" required>
                        @error('timer_seconds')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Медиа</label>
                        @if($question->media_type !== 'none' && $question->media_path)
                            <div class="mb-2">
                                @if($question->media_type === 'image')
                                    <img src="{{ asset('storage/' . $question->media_path) }}" class="img-thumbnail" style="max-height:120px" alt="">
                                @else
                                    <video src="{{ asset('storage/' . $question->media_path) }}" style="max-height:120px" controls></video>
                                @endif
                            </div>
                        @endif
                        <input type="file" class="form-control @error('media') is-invalid @enderror"
                               id="media" name="media" accept="image/*,video/mp4,video/webm">
                        <div class="form-text">Загрузите файл, чтобы заменить текущее медиа.</div>
                        @error('media')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>
                    <h5 class="mb-3">Варианты ответов</h5>

                    @php
                        $answers = $question->answers->values();
                        $correctIndex = $answers->search(fn($a) => $a->is_correct);
                    @endphp

                    @for($i = 0; $i < 4; $i++)
                    <div class="input-group mb-2">
                        <div class="input-group-text">
                            <input type="radio" name="correct_answer" value="{{ $i }}"
                                   {{ (old('correct_answer', $correctIndex) == $i) ? 'checked' : '' }}
                                   title="Правильный ответ">
                        </div>
                        <input type="text"
                               class="form-control"
                               name="answers[{{ $i }}]"
                               value="{{ old('answers.' . $i, $answers->get($i)?->body) }}"
                               placeholder="Вариант {{ $i + 1 }}"
                               {{ $i < 2 ? 'required' : '' }}
                               maxlength="255">
                    </div>
                    @endfor

                    <div class="form-text mb-4">Первые два варианта обязательны.</div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                        <a href="{{ route('quizzes.questions.index', $quiz) }}" class="btn btn-outline-secondary">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
