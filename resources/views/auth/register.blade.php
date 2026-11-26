@extends('layouts.app')
@section('title','Create account')
@section('content')
<div class="card auth">
  <h1>Create your account</h1>
  <form method="POST" action="{{ route('register') }}">@csrf
    <label for="name">Your name</label>
    <input id="name" name="name" value="{{ old('name') }}" required>
    @error('name')<p class="err">{{ $message }}</p>@enderror
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
    @error('email')<p class="err">{{ $message }}</p>@enderror
    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>
    <small class="muted">At least 8 characters, with letters and numbers.</small>
    @error('password')<p class="err">{{ $message }}</p>@enderror
    <label for="password_confirmation">Repeat password</label>
    <input id="password_confirmation" type="password" name="password_confirmation" required>
    <button style="margin-top:1rem">Create account</button>
  </form>
  <p class="muted">Already registered? <a href="{{ route('login') }}">Log in</a></p>
</div>
@endsection
