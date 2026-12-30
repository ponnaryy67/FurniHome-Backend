@extends('layout.app')
@section('content')
<form class="box" method="post" action="{{ route('register') }}">
    @csrf
    <h1>Register</h1>
    <input name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password (min 8)" required>
    <input type="password" name="password_confirmation" placeholder="Confirm password" required>
    <button>Register</button>
    <a href="{{ route('login') }}">Back to login</a>
</form>
@endsection


