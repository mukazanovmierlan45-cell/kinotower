<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Список пользователей.
     * ?status=deleted — только удалённые, ?status=all — все, по умолчанию — активные.
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'active');

        $users = User::with('gender')
            ->withCount(['reviews', 'ratings'])
            ->when($status === 'deleted', fn ($q) => $q->onlyTrashed())
            ->when($status === 'all', fn ($q) => $q->withTrashed())
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'status'));
    }

    /**
     * Удаление пользователя (мягкое, SoftDeletes).
     */
    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'Пользователь удалён');
    }

    /**
     * Восстановление удалённого пользователя.
     * В маршруте стоит withTrashed(), поэтому сюда попадают и удалённые записи.
     */
    public function restore(User $user)
    {
        $user->restore();

        return back()->with('success', 'Пользователь восстановлен');
    }
}
