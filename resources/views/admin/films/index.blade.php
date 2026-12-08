@extends('admin.layouts.app')

@section('title', 'Фильмы')

@section('content')
    {{-- Фильтр по стране и жанру --}}
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.films.index') }}" method="GET" class="form-row align-items-end">
                <div class="col-md-4 form-group mb-md-0">
                    <label for="country_id">Страна</label>
                    <select name="country_id" id="country_id" class="form-control">
                        <option value="">Все страны</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @selected(request('country_id') == $country->id)>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 form-group mb-md-0">
                    <label for="category_id">Жанр</label>
                    <select name="category_id" id="category_id" class="form-control">
                        <option value="">Все жанры</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Показать</button>
                    <a href="{{ route('admin.films.index') }}" class="btn btn-default">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex align-items-center">
            <a href="{{ route('admin.films.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Добавить фильм
            </a>
            <span class="ml-auto text-muted">Найдено: {{ $films->total() }}</span>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 60px">ID</th>
                    <th>Название</th>
                    <th>Страна</th>
                    <th>Жанры</th>
                    <th>Год</th>
                    <th>Длит.</th>
                    <th>Возраст</th>
                    <th>Рейтинг</th>
                    <th style="width: 170px"></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($films as $film)
                    <tr>
                        <td>{{ $film->id }}</td>
                        <td><a href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a></td>
                        <td>{{ $film->country?->name }}</td>
                        <td>
                            @foreach ($film->categories as $category)
                                <span class="badge badge-info">{{ $category->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $film->year_of_issue }}</td>
                        <td>{{ $film->duration }} мин</td>
                        <td>{{ $film->age }}+</td>
                        <td>{{ $film->ratings_avg_ball ? number_format($film->ratings_avg_ball, 1) : '—' }}</td>
                        <td class="text-right">
                            <a href="{{ route('admin.films.show', $film) }}" class="btn btn-sm btn-default" title="Просмотр"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-sm btn-info" title="Изменить"><i class="fas fa-pen"></i></a>
                            <form action="{{ route('admin.films.destroy', $film) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Удалить фильм «{{ $film->name }}»?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Удалить"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Фильмы не найдены</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($films->hasPages())
            <div class="card-footer clearfix">
                {{ $films->links() }}
            </div>
        @endif
    </div>
@endsection
