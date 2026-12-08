@extends('admin.layouts.app')

@section('title', $film->exists ? 'Изменение фильма' : 'Новый фильм')

@section('content')
    <div class="card card-primary">
        <form action="{{ $film->exists ? route('admin.films.update', $film) : route('admin.films.store') }}" method="POST">
            @csrf
            @if ($film->exists)
                @method('PUT')
            @endif

            <div class="card-body">
                <div class="form-group">
                    <label for="name">Название *</label>
                    <input type="text" name="name" id="name" maxlength="150"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $film->name) }}">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="country_id">Страна *</label>
                        <select name="country_id" id="country_id" class="form-control @error('country_id') is-invalid @enderror">
                            <option value="">— выберите —</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}" @selected(old('country_id', $film->country_id) == $country->id)>{{ $country->name }}</option>
                            @endforeach
                        </select>
                        @error('country_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-2">
                        <label for="year_of_issue">Год *</label>
                        <input type="number" name="year_of_issue" id="year_of_issue"
                               class="form-control @error('year_of_issue') is-invalid @enderror"
                               value="{{ old('year_of_issue', $film->year_of_issue) }}">
                        @error('year_of_issue') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-2">
                        <label for="duration">Длительность, мин *</label>
                        <input type="number" name="duration" id="duration" min="1"
                               class="form-control @error('duration') is-invalid @enderror"
                               value="{{ old('duration', $film->duration) }}">
                        @error('duration') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group col-md-2">
                        <label for="age">Возраст *</label>
                        <input type="number" name="age" id="age" min="0" max="21"
                               class="form-control @error('age') is-invalid @enderror"
                               value="{{ old('age', $film->age) }}">
                        @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="link_img">Ссылка на постер</label>
                    <input type="url" name="link_img" id="link_img"
                           class="form-control @error('link_img') is-invalid @enderror"
                           value="{{ old('link_img', $film->link_img) }}" placeholder="https://...">
                    @error('link_img') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="link_kinopoisk">Ссылка на Кинопоиск</label>
                    <input type="url" name="link_kinopoisk" id="link_kinopoisk"
                           class="form-control @error('link_kinopoisk') is-invalid @enderror"
                           value="{{ old('link_kinopoisk', $film->link_kinopoisk) }}" placeholder="https://...">
                    @error('link_kinopoisk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="link_video">Ссылка на видео *</label>
                    <input type="url" name="link_video" id="link_video"
                           class="form-control @error('link_video') is-invalid @enderror"
                           value="{{ old('link_video', $film->link_video) }}" placeholder="https://...">
                    @error('link_video') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="{{ $film->exists ? route('admin.films.show', $film) : route('admin.films.index') }}" class="btn btn-default">Отмена</a>
            </div>
        </form>
    </div>
@endsection
