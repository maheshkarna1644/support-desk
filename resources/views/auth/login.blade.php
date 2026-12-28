@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <h1>Log in</h1>
    <form class="card narrow" method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <button>Log in</button>
    </form>
@endsection
