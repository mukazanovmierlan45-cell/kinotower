<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.home') }}" class="brand-link">
        <span class="brand-image img-circle elevation-3 d-inline-flex align-items-center justify-items-center justify-content-center" style="background:#6c5ce7;color:white;font-size:14px;font-weight:700;">KT</span>
        <span class="brand-text font-weight-light">Kinotower</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="{{ route('admin.home') }}" class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Главная</p>
                    </a>
                </li>
                <li class="nav-header">КАТАЛОГ</li>
                <li class="nav-item">
                    <a href="{{ route('admin.films.index') }}" class="nav-link {{ request()->routeIs('admin.films.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-film"></i><p>Фильмы</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-list"></i><p>Жанры</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.countries.index') }}" class="nav-link {{ request()->routeIs('admin.countries.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-globe"></i><p>Страны</p>
                    </a>
                </li>
                <li class="nav-header">ПОЛЬЗОВАТЕЛИ</li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i><p>Пользователи</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-comments"></i><p>Отзывы</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.ratings.index') }}" class="nav-link {{ request()->routeIs('admin.ratings.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-star"></i><p>Оценки</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
