@extends('admin.layouts.app')

@section('title', 'Жанры фильма «' . $film->name . '»')

@section('content')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.films.show', $film) }}" class="btn btn-default"><i class="fas fa-arrow-left"></i> К фильму</a>
            <a href="{{ route('admin.films.categories.create', $film) }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Добавить жанр
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 60px">ID</th>
                    <th>Жанр</th>
                    <th style="width: 120px"></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td class="text-right">
                            <form action="{{ route('admin.films.categories.destroy', [$film, $category]) }}" method="POST"
                                  onsubmit="return confirm('Убрать жанр «{{ $category->name }}» у фильма?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-times"></i> Убрать</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">У фильма пока нет жанров</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
