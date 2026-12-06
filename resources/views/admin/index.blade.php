@extends('layouts.app')

@section('content')
<h1>Панель администратора</h1>
<p>Добавление и удаление номеров, просмотр заявок на бронирование и изменение статусов пока не реализованы.</p>
<h2>Номера</h2>
@forelse($items as $item)
    <p>{{ $item->title }} — {{ $item->price }} руб. за ночь</p>
@empty
    <p>Список пока пуст.</p>
@endforelse
@endsection
