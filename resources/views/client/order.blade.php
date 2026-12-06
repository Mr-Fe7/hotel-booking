@extends('layouts.app')

@section('content')
    <h1>Бронирование</h1>
    <p>{{ $item->title }} — {{ $item->price }} руб. за ночь</p>

    <form method="post" action="{{ route('items.store', $item) }}">
        @csrf
        <p><label>Дата заселения <input type="date" name="check_in" value="{{ old('check_in') }}" required></label></p>
        <p><label>Количество ночей <input type="number" min="1" name="nights" value="{{ old('nights', 1) }}" required></label></p>
        <button>Оформить</button>
    </form>
@endsection
