@extends('layouts.app')
@section('title', 'Создать викторину')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('quizzes.index') }}" class="btn btn-sm btn-outline-secondary me-3">Назад</a>
            <h1 class="h3 mb-0">Создать викторину</h1>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('quizzes.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label">Название <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title') }}" required maxlength="255">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Описание</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description" name="description" rows="3" maxlength="2000">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="rules" class="form-label">Правила</label>
                        <textarea class="form-control @error('rules') is-invalid @enderror"
                                  id="rules" name="rules" rows="3" maxlength="2000">{{ old('rules') }}</textarea>
                        @error('rules')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="rounds" class="form-label">Количество раундов <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('rounds') is-invalid @enderror"
                               id="rounds" name="rounds" value="{{ old('rounds', 1) }}" min="1" max="20" required>
                        @error('rounds')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="cover_image" class="form-label">Обложка (изображение)</label>
                        <input type="file" class="form-control @error('cover_image') is-invalid @enderror"
                               id="cover_image" name="cover_image" accept="image/*">
                        @error('cover_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Создать и добавить вопросы</button>
                        <a href="{{ route('quizzes.index') }}" class="btn btn-outline-secondary">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
