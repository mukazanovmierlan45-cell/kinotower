@extends('admin.layouts.app')

@section('title', 'Пользователи')

@section('content')
    <div class="card">
        <div class="card-header">
            {{-- Переключатель: активные / удалённые / все --}}
            <div class="btn-group">
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm {{ $status === 'active' ? 'btn-primary' : 'btn-default' }}">Активные</a>
                <a href="{{ route('admin.users.index', ['status' => 'deleted']) }}" class="btn btn-sm {{ $status === 'deleted' ? 'btn-primary' : 'btn-default' }}">Удалённые</a>
                <a href="{{ route('admin.users.index', ['status' => 'all']) }}" class="btn btn-sm {{ $status === 'all' ? 'btn-primary' : 'btn-default' }}">Все</a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 60px">ID</th>
                    <th>ФИО</th>
                    <th>Email</th>
                    <th>Пол</th>
                    <th>Дата рождения</th>
                    <th>Отзывов</th>
                    <th>Оценок</th>
                    <th>Регистрация</th>
                    <th style="width: 150px"></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($users as $user)
                    <tr class="{{ $user->trashed() ? 'text-muted' : '' }}">
                        <td>{{ $user->id }}</td>
                        <td>
                            {{ $user->fio }}
                            @if ($user->trashed())
                                <span class="badge badge-secondary">удалён {{ $user->deleted_at->format('d.m.Y') }}</span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->gender?->name }}</td>
                        <td>{{ $user->birthday?->format('d.m.Y') ?? '—' }}</td>
                        <td>{{ $user->reviews_count }}</td>
                        <td>{{ $user->ratings_count }}</td>
                        <td>{{ $user->created_at?->format('d.m.Y') }}</td>
                        <td class="text-right">
                            @if ($user->trashed())
                                <form action="{{ route('admin.users.restore', $user) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-undo"></i> Восстановить</button>
                                </form>
                            @else
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Удалить пользователя {{ $user->email }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Удалить</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Пользователей нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer clearfix">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
