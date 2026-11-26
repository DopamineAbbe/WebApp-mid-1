@extends('layouts.app')
@section('title',$baby->name)
@section('content')
<div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem">
  <div><h1>{{ $baby->name }}</h1><p class="muted">{{ $baby->age }} old. Born {{ $baby->birth_date->format('d M Y') }}.</p></div>
  <div class="noprint">
    <a class="btn ghost small" href="{{ route('babies.ics',$baby) }}">Add to my calendar</a>
    <button class="btn ghost small" style="color:var(--ink)" onclick="window.print()">Print vaccine card</button>
  </div>
</div>

<div class="card">
  <h2>Checkups and vaccines</h2>
  <div class="bar"><i style="width:{{ $baby->progress }}%"></i></div>
  <ul class="rail" style="margin-top:1.25rem">
  @foreach($baby->appointments as $a)
    <li class="{{ $a->status }}">
      <div class="row">
        <div>
          <strong class="t">{{ $a->title }}</strong><br>
          <span class="muted">{{ $a->due_date->format('d M Y') }}@if($a->status==='done'), given {{ $a->done_at->format('d M Y') }}@endif</span>
          @if($a->notes)<br><small class="muted">{{ $a->notes }}</small>@endif
          @if($a->parent_note)<br><small>Question: {{ $a->parent_note }}</small>@endif
          @if($a->status!=='done')
          <details class="noprint" style="margin-top:.4rem"><summary class="muted"><small>{{ $a->booked_for ? 'Booked for '.$a->booked_for->format('d M Y').' (change)' : 'Set booked date or add a question' }}</small></summary>
            <form method="POST" action="{{ route('appointments.plan',$a->id) }}" class="fgrid">@csrf
              <div><label>Booked for</label><input type="date" name="booked_for" value="{{ $a->booked_for?->toDateString() }}"></div>
              <div><label>Question to ask</label><input name="parent_note" maxlength="500" value="{{ $a->parent_note }}"></div>
              <div style="align-self:end"><button class="small">Save</button></div>
            </form>
          </details>
          @endif
        </div>
        <div>
          <span class="badge {{ $a->status }}">{{ $a->status==='overdue' ? abs($a->days_left).' days late' : ($a->status==='done' ? 'Done' : ($a->days_left===0 ? 'Today' : 'In '.$a->days_left.' days')) }}</span>
          <form class="inline noprint" method="POST" action="{{ route('appointments.toggle',$a->id) }}">@csrf
            <button class="small {{ $a->status==='done' ? 'ghost btn' : '' }}" @if($a->status==='done') style="color:var(--ink)" @endif>{{ $a->status==='done' ? 'Undo' : 'Mark done' }}</button>
          </form>
        </div>
      </div>
    </li>
  @endforeach
  </ul>
  <a class="noprint" href="{{ route('clinics') }}">Find a clinic that gives vaccines</a>
</div>

<div class="card noprint" id="log">
  <h2>Quick log</h2>
  <div class="logrow">
  @foreach(\App\Models\Activity::KINDS as $k => $label)
    @php $last = $recent->firstWhere('kind', $k); $n = $recent->where('kind', $k)->filter(fn ($x) => $x->created_at->isToday())->count(); @endphp
    <form method="POST" action="{{ route('log.store', $baby) }}">@csrf<input type="hidden" name="kind" value="{{ $k }}">
      <button class="logbtn"><strong>{{ $label }}</strong><small>{{ $last ? $last->created_at->diffForHumans(null, true).' ago, by '.$last->user->name : 'Not logged yet' }}</small><small>{{ $n }} today</small></button>
    </form>
  @endforeach
  </div>
  @if($recent->isNotEmpty())<form method="POST" action="{{ route('log.undo', $baby) }}" style="margin-top:.7rem">@csrf<button class="btn ghost small" style="color:var(--ink)">Undo my last entry</button></form>@endif
</div>

<div class="card noprint" id="family">
  <h2>Family sharing</h2>
  @if($baby->user_id === auth()->id())
    <p class="muted" style="margin-top:0">Let your partner or a grandparent see and update {{ $baby->name }}. They create their own account and enter this code on their dashboard.</p>
    @if($baby->invite_code)<p style="font:700 1.8rem 'Bricolage Grotesque',sans-serif;letter-spacing:.15em;margin:.3rem 0">{{ $baby->invite_code }}</p>@endif
    <form method="POST" action="{{ route('family.invite', $baby) }}">@csrf<button class="small">{{ $baby->invite_code ? 'Make a new code' : 'Create invite code' }}</button></form>
    @foreach($baby->caregivers as $c)
      <div class="check"><div style="flex:1"><strong>{{ $c->name }}</strong> <span class="muted">{{ $c->email }}</span></div>
        <form class="inline" method="POST" action="{{ route('family.remove', [$baby, $c]) }}" onsubmit="return confirm('Remove this person?')">@csrf @method('DELETE')<button class="small btn danger">Remove</button></form></div>
    @endforeach
  @else
    <p style="margin-top:0">Shared with you by {{ $baby->user->name }}.</p>
    <form method="POST" action="{{ route('family.leave', $baby) }}" onsubmit="return confirm('Leave this baby?')">@csrf @method('DELETE')<button class="small btn danger">Leave</button></form>
  @endif
</div>

<div class="two">
  <div class="card">
    <h2>Registration checklist</h2>
    @foreach($baby->checklistItems as $i)
      <div class="check">
        <form class="inline" method="POST" action="{{ route('checklist.toggle',$i->id) }}">@csrf
          <input type="checkbox" style="width:auto;margin-top:.3rem" onchange="this.form.submit()" @checked($i->is_done) aria-label="Mark {{ $i->title }} as done">
        </form>
        <div><strong @if($i->is_done) style="text-decoration:line-through;color:var(--muted)" @endif>{{ $i->title }}</strong><br><small class="muted">{{ $i->details }}</small></div>
      </div>
    @endforeach
  </div>

  <div class="card">
    <h2>Health record</h2>
    <form method="POST" action="{{ route('records.store',$baby) }}">@csrf
      <label for="recorded_on">Date</label><input id="recorded_on" type="date" name="recorded_on" value="{{ today()->toDateString() }}" required>
      <div class="two" style="gap:.75rem">
        <div><label for="weight_kg">Weight (kg)</label><input id="weight_kg" type="number" step="0.01" name="weight_kg"></div>
        <div><label for="height_cm">Height (cm)</label><input id="height_cm" type="number" step="0.1" name="height_cm"></div>
      </div>
      <label for="note">Note</label><input id="note" name="note" maxlength="500" placeholder="Doctor's advice, reactions, medicine...">
      @if($errors->any())<p class="err">{{ $errors->first() }}</p>@endif
      <button style="margin-top:.8rem" class="small">Save record</button>
    </form>
    @php $pts = $baby->records->whereNotNull('weight_kg')->sortBy('recorded_on')->values(); @endphp
    @if($pts->count() > 1)<canvas id="growth" height="150" style="margin-top:1rem" aria-label="Weight chart"></canvas>@endif
    @if($baby->records->isNotEmpty())
    <table style="margin-top:1rem"><tr><th>Date</th><th>kg</th><th>cm</th><th>Note</th></tr>
      @foreach($baby->records as $r)<tr><td>{{ $r->recorded_on->format('d M Y') }}</td><td>{{ $r->weight_kg }}</td><td>{{ $r->height_cm }}</td><td>{{ $r->note }}</td></tr>@endforeach
    </table>
    @endif
  </div>
</div>

@if($baby->user_id === auth()->id())
<form class="noprint" method="POST" action="{{ route('babies.destroy',$baby) }}" onsubmit="return confirm('Delete this baby and all their records? This cannot be undone.')">@csrf @method('DELETE')
  <button class="btn danger small">Delete this baby</button>
</form>
@endif
@endsection

@push('scripts')
@if($pts->count() > 1)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const p = {{ Illuminate\Support\Js::from($pts->map(fn($r)=>['d'=>$r->recorded_on->format('d M'),'w'=>(float)$r->weight_kg])) }};
new Chart(document.getElementById('growth'), {type:'line', data:{labels:p.map(x=>x.d), datasets:[{label:'Weight (kg)', data:p.map(x=>x.w), borderColor:'#0f766e', backgroundColor:'#0f766e22', fill:true, tension:.3}]}, options:{plugins:{legend:{display:false}}}});
</script>
@endif
@endpush

