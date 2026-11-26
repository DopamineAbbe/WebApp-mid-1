@extends('layouts.app')
@section('title','Feedback')
@section('content')
<h1>Parent feedback</h1>
<div class="card">
@forelse($items as $f)
  <div class="check"><span class="badge done">{{ $f->rating }}/5</span><div><strong>{{ $f->user->name }}</strong> <span class="muted">{{ $f->created_at->format('d M Y') }}</span><br>{{ $f->message ?: 'No comment.' }}</div></div>
@empty<p class="muted">No feedback yet.</p>@endforelse
@if($items->isNotEmpty())<p style="margin:1rem 0 0"><strong>Average rating: {{ number_format($items->avg('rating'),1) }}/5</strong> from {{ $items->count() }} parents</p>@endif
</div>
@endsection
