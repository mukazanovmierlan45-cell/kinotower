@extends('admin.layouts.app')

@section('title', 'Страны')

@section('content')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.countries.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Добавить страну
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 60px">ID</th>
                    <th>Название</th>
                    <th style="width: 120px">Фильмов</th>
                    <th style="width: 200px"></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($countries as $country)
                    <tr>
                        <td>{{ $country->id }}</td>
                        <td>{{ $country->name }}</td>
                        <td>{{ $country->films_count }}</td>
                        <td class="text-right">
                            <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-pen"></i> Изменить
                            </a>
                            <form action="{{ route('admin.countries.destroy', $country) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Удалить страну «{{ $country->name }}»?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Стран пока нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
