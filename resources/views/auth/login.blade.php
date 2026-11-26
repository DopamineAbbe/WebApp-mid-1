@extends('layouts.app')
@section('title','Log in')
@section('content')
<div class="card auth">
  <h1>Welcome back</h1>
  <form method="POST" action="{{ route('login') }}">@csrf
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
    @error('email')<p class="err">{{ $message }}</p>@enderror
    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>
    <label style="font-weight:400"><input type="checkbox" name="remember" style="width:auto"> Keep me logged in</label>
    <button style="margin-top:1rem">Log in</button>
  </form>
  <p class="muted">New here? <a href="{{ route('register') }}">Create an account</a></p>
</div>
@endsection
