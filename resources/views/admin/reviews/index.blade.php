@extends('admin.layouts.app')

@section('title', $film ? 'Отзывы к фильму «' . $film->name . '»' : 'Отзывы')

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.reviews.index') }}" method="GET" class="form-row align-items-end">
                <div class="col-md-5 form-group mb-md-0">
                    <label for="film_id">Фильм</label>
                    <select name="film_id" id="film_id" class="form-control">
                        <option value="">Все фильмы</option>
                        @foreach ($films as $item)
                            <option value="{{ $item->id }}" @selected($film?->id == $item->id)>{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 form-group mb-md-0">
                    <label for="approved">Статус</label>
                    <select name="approved" id="approved" class="form-control">
                        <option value="">Все</option>
                        <option value="0" @selected(request('approved') === '0')>На модерации</option>
                        <option value="1" @selected(request('approved') === '1')>Одобренные</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Показать</button>
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-default">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 60px">ID</th>
                    <th>Фильм</th>
                    <th>Пользователь</th>
                    <th>Отзыв</th>
                    <th>Дата</th>
                    <th>Статус</th>
                    <th style="width: 170px"></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>{{ $review->id }}</td>
                        <td>
                            @if ($review->film)
                                <a href="{{ route('admin.films.show', $review->film) }}">{{ $review->film->name }}</a>
                            @else
                                <span class="text-muted">фильм удалён</span>
                            @endif
                        </td>
                        <td>{{ $review->user?->fio ?? 'удалён' }}</td>
                        <td style="white-space: pre-line">{{ $review->message }}</td>
                        <td>{{ $review->created_at?->format('d.m.Y H:i') }}</td>
                        <td>
                            @if ($review->is_approved)
                                <span class="badge badge-success">одобрен</span>
                            @else
                                <span class="badge badge-warning">на модерации</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @unless ($review->is_approved)
                                <form action="{{ route('admin.reviews.approved', $review) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success" title="Одобрить"><i class="fas fa-check"></i></button>
                                </form>
                            @endunless
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Удалить отзыв?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Удалить"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Отзывов нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($reviews->hasPages())
            <div class="card-footer clearfix">{{ $reviews->links() }}</div>
        @endif
    </div>
@endsection
