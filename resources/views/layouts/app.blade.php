<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HotelBooking</title>
</head>
<body>
    <header>
        <strong>HotelBooking</strong>
        <nav>
            @auth
                <a href="{{ route('home') }}">Главная</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.index') }}">Панель администратора</a>
                @endif
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button>Выход</button>
                </form>
            @else
                <a href="{{ route('login') }}">Вход</a>
                <a href="{{ route('register') }}">Регистрация</a>
            @endauth
        </nav>
    </header>

    <main>
        @if(session('success'))
            <p>{{ session('success') }}</p>
        @endif

        @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @yield('content')
    </main>
</body>
</html>
