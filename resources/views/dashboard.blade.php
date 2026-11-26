@extends('layouts.app')
@section('title','My babies')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1rem">
  <h1>My babies</h1>
  <a class="btn" href="{{ route('babies.create') }}">Add a baby</a>
</div>

@if($attention->isNotEmpty())
<div class="card">
  <h2>Needs your attention</h2>
  @foreach($attention as $a)
    <div class="check">
      <span class="badge {{ $a->status }}">{{ $a->status === 'overdue' ? abs($a->days_left).' days late' : ($a->days_left === 0 ? 'Today' : 'In '.$a->days_left.' days') }}</span>
      <div><strong>{{ $a->baby->name }}</strong>: {{ $a->title }}<br><span class="muted">{{ $a->due_date->format('d M Y') }}</span></div>
    </div>
  @endforeach
</div>
@endif

@forelse($babies as $b)
  @if($loop->first)<div class="grid">@endif
  <a href="{{ route('babies.show',$b) }}" class="card" style="text-decoration:none;color:inherit;margin:0">
    <h2>{{ $b->name }}</h2>
    <p class="muted" style="margin:0">{{ $b->age }} old</p>
    <div class="bar"><i style="width:{{ $b->progress }}%"></i></div>
    <small class="muted">{{ $b->progress }}% of the schedule done</small>
    @php $next = $b->appointments->whereNull('done_at')->first(); @endphp
    @if($next)<p style="margin:.6rem 0 0"><strong>Next:</strong> {{ $next->title }}<br><span class="muted">{{ $next->due_date->format('d M Y') }}</span></p>@endif
  </a>
  @if($loop->last)</div>@endif
@empty
  <div class="card"><h2>No babies yet</h2><p>Add your baby's birth date and BabyTrack builds the checkup and vaccine schedule for you.</p><a class="btn" href="{{ route('babies.create') }}">Add your first baby</a></div>
@endforelse
<div class="card" style="margin-top:1.25rem"><h2>Join a baby shared with you</h2>
  <form method="POST" action="{{ route('family.join') }}" style="display:flex;gap:.5rem;flex-wrap:wrap">@csrf
    <input name="code" placeholder="Invite code" maxlength="12" required style="flex:1;min-width:200px;text-transform:uppercase">
    <button>Join</button>
  </form>
  @error('code')<p class="err">{{ $message }}</p>@enderror
</div>
@endsection
