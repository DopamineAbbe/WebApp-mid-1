@extends('layouts.app')
@section('title','Add a baby')
@section('content')
<div class="card auth" style="margin-top:1rem">
  <h1>Add a baby</h1>
  <form method="POST" action="{{ route('babies.store') }}">@csrf
    <label for="name">Name</label>
    <input id="name" name="name" value="{{ old('name') }}" required>
    @error('name')<p class="err">{{ $message }}</p>@enderror
    <label for="birth_date">Date of birth</label>
    <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date') }}" max="{{ today()->toDateString() }}" required>
    @error('birth_date')<p class="err">{{ $message }}</p>@enderror
    <label for="gender">Gender</label>
    <select id="gender" name="gender"><option value="female">Girl</option><option value="male" @selected(old('gender')==='male')>Boy</option></select>
    <label for="birth_weight_kg">Birth weight in kg (optional)</label>
    <input id="birth_weight_kg" type="number" step="0.01" name="birth_weight_kg" value="{{ old('birth_weight_kg') }}">
    @error('birth_weight_kg')<p class="err">{{ $message }}</p>@enderror
    <button style="margin-top:1rem">Save and build schedule</button>
  </form>
</div>
@endsection
