@extends('admin.layouts.app')

@section('title', $film ? 'Оценки фильма «' . $film->name . '»' : 'Оценки')

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.ratings.index') }}" method="GET" class="form-row align-items-end">
                <div class="col-md-6 form-group mb-md-0">
                    <label for="film_id">Фильм</label>
                    <select name="film_id" id="film_id" class="form-control">
                        <option value="">Все фильмы</option>
                        @foreach ($films as $item)
                            <option value="{{ $item->id }}" @selected($film?->id == $item->id)>{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Показать</button>
                    <a href="{{ route('admin.ratings.index') }}" class="btn btn-default">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Оценок: <b>{{ $ratings->total() }}</b>,
            средний балл: <b>{{ $average ? number_format($average, 1) : '—' }}</b>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 60px">ID</th>
                    <th>Фильм</th>
                    <th>Пользователь</th>
                    <th>Балл</th>
                    <th>Дата</th>
                    <th style="width: 80px"></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($ratings as $rating)
                    <tr>
                        <td>{{ $rating->id }}</td>
                        <td>
                            @if ($rating->film)
                                <a href="{{ route('admin.films.show', $rating->film) }}">{{ $rating->film->name }}</a>
                            @else
                                <span class="text-muted">фильм удалён</span>
                            @endif
                        </td>
                        <td>{{ $rating->user?->fio ?? 'удалён' }}</td>
                        <td><span class="badge badge-primary">{{ $rating->ball }}</span></td>
                        <td>{{ $rating->created_at?->format('d.m.Y H:i') }}</td>
                        <td class="text-right">
                            <form action="{{ route('admin.ratings.destroy', $rating) }}" method="POST"
                                  onsubmit="return confirm('Удалить оценку?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Удалить"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Оценок нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($ratings->hasPages())
            <div class="card-footer clearfix">{{ $ratings->links() }}</div>
        @endif
    </div>
@endsection
