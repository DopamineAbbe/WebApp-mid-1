@extends('layouts.app')
@section('title','Feedback')
@section('content')
<div class="card auth" style="margin-top:1rem">
  <h1>Tell us what you think</h1>
  <p class="muted">Your feedback helps improve BabyTrack.</p>
  <form method="POST" action="{{ route('feedback') }}">@csrf
    <label for="rating">How easy was the app to use?</label>
    <select id="rating" name="rating"><option value="5">5 - Very easy</option><option value="4">4</option><option value="3">3</option><option value="2">2</option><option value="1">1 - Hard to use</option></select>
    <label for="message">Comments</label>
    <textarea id="message" name="message" rows="4" maxlength="1000"></textarea>
    @error('rating')<p class="err">{{ $message }}</p>@enderror
    <button style="margin-top:1rem">Send feedback</button>
  </form>
</div>
@endsection
