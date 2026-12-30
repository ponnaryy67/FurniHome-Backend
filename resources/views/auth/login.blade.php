@extends('layout.app')

@section('content')
<form class="box" method="post" action="{{ route('login') }}">
    @csrf
    <h1>Login</h1>

    @if (session('ok') || session('status'))
        <div class="success">
            {{ session('ok') ?? session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" autocomplete="email" required>
    <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>
    <button type="submit">Login</button>
    <a href="{{ route('register') }}">Create account</a>
</form>
@endsection



