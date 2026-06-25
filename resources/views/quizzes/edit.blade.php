@extends('layouts.app')
@section('title', 'Редактировать викторину')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-sm btn-outline-secondary me-3">Назад</a>
            <h1 class="h3 mb-0">Редактировать викторину</h1>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('quizzes.update', $quiz) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Название <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title', $quiz->title) }}" required maxlength="255">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Описание</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description" name="description" rows="3" maxlength="2000">{{ old('description', $quiz->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="rules" class="form-label">Правила</label>
                        <textarea class="form-control @error('rules') is-invalid @enderror"
                                  id="rules" name="rules" rows="3" maxlength="2000">{{ old('rules', $quiz->rules) }}</textarea>
                        @error('rules')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="rounds" class="form-label">Количество раундов <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('rounds') is-invalid @enderror"
                               id="rounds" name="rounds" value="{{ old('rounds', $quiz->rounds) }}" min="1" max="20" required>
                        @error('rounds')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="cover_image" class="form-label">Обложка</label>
                        @if($quiz->cover_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $quiz->cover_image) }}" alt="Обложка" class="img-thumbnail" style="max-height:120px">
                            </div>
                        @endif
                        <input type="file" class="form-control @error('cover_image') is-invalid @enderror"
                               id="cover_image" name="cover_image" accept="image/*">
                        <div class="form-text">Загрузите новое изображение, чтобы заменить текущее.</div>
                        @error('cover_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                        <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-outline-secondary">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
