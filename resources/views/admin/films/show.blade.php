@extends('admin.layouts.app')

@section('title', $film->name)

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                @if ($film->link_img)
                    <div class="col-md-3 mb-3">
                        <img src="{{ $film->link_img }}" alt="{{ $film->name }}" class="img-fluid rounded">
                    </div>
                @endif
                <div class="col">
                    <table class="table table-sm table-borderless">
                        <tr><th style="width: 200px">ID</th><td>{{ $film->id }}</td></tr>
                        <tr><th>Название</th><td>{{ $film->name }}</td></tr>
                        <tr><th>Страна</th><td>{{ $film->country?->name }}</td></tr>
                        <tr>
                            <th>Жанры</th>
                            <td>
                                @forelse ($film->categories as $category)
                                    <span class="badge badge-info">{{ $category->name }}</span>
                                @empty
                                    <span class="text-muted">не указаны</span>
                                @endforelse
                                <a href="{{ route('admin.films.categories.index', $film) }}" class="ml-2">управлять</a>
                            </td>
                        </tr>
                        <tr><th>Год выпуска</th><td>{{ $film->year_of_issue }}</td></tr>
                        <tr><th>Длительность</th><td>{{ $film->duration }} мин</td></tr>
                        <tr><th>Возрастное ограничение</th><td>{{ $film->age }}+</td></tr>
                        <tr>
                            <th>Рейтинг</th>
                            <td>
                                {{ $film->ratings_avg_ball ? number_format($film->ratings_avg_ball, 1) : '—' }}
                                <a href="{{ route('admin.ratings.index', ['film_id' => $film->id]) }}" class="ml-2">оценок: {{ $film->ratings_count }}</a>
                            </td>
                        </tr>
                        <tr>
                            <th>Отзывы</th>
                            <td><a href="{{ route('admin.reviews.index', ['film_id' => $film->id]) }}">{{ $film->reviews_count }}</a></td>
                        </tr>
                        <tr>
                            <th>Кинопоиск</th>
                            <td>
                                @if ($film->link_kinopoisk)
                                    <a href="{{ $film->link_kinopoisk }}" target="_blank" rel="noopener">{{ $film->link_kinopoisk }}</a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                        <tr><th>Видео</th><td><a href="{{ $film->link_video }}" target="_blank" rel="noopener">{{ $film->link_video }}</a></td></tr>
                        <tr><th>Добавлен</th><td>{{ $film->created_at?->format('d.m.Y H:i') }}</td></tr>
                        <tr><th>Изменён</th><td>{{ $film->updated_at?->format('d.m.Y H:i') }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.films.index') }}" class="btn btn-default"><i class="fas fa-arrow-left"></i> К списку</a>
            <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-info"><i class="fas fa-pen"></i> Изменить</a>
            <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-secondary"><i class="fas fa-list"></i> Жанры фильма</a>
            <form action="{{ route('admin.films.destroy', $film) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Удалить фильм «{{ $film->name }}»?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Удалить</button>
            </form>
        </div>
    </div>
@endsection
