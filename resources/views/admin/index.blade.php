@extends('admin.layouts.app')

@section('title', 'Главная')

@section('content')
    <div class="kt-hero mb-4">
        <h2>Добро пожаловать, {{ auth('admin')->user()->name }}!</h2>
        <p>Управляйте каталогом фильмов, пользователями и отзывами из единого рабочего пространства.</p>
    </div>

    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box kt-stat bg-info">
                <div class="inner">
                    <h3>{{ $stats['films'] }}</h3>
                    <p>Фильмов</p>
                </div>
                <div class="icon"><i class="fas fa-film"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box kt-stat bg-success">
                <div class="inner">
                    <h3>{{ $stats['categories'] }}</h3>
                    <p>Категорий</p>
                </div>
                <div class="icon"><i class="fas fa-list"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box kt-stat bg-warning">
                <div class="inner">
                    <h3>{{ $stats['users'] }}</h3>
                    <p>Пользователей</p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box kt-stat bg-danger">
                <div class="inner">
                    <h3>{{ $stats['reviews'] }}</h3>
                    <p>Отзывов</p>
                </div>
                <div class="icon"><i class="fas fa-comments"></i></div>
            </div>
        </div>
    </div>
@endsection
