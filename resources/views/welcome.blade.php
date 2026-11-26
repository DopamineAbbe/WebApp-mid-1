@extends('layouts.app')
@section('title','BabyTrack: your baby\'s first year')
@section('mainclass','full')
@section('content')
<section class="hero">
  <i class="blob b1" data-speed="-.18"></i><i class="blob b2" data-speed=".12"></i><i class="blob b3" data-speed="-.08"></i>
  <div>
    <h1>@foreach(explode(' ', "Your baby's first year, one scroll at a time.") as $i=>$w)<span class="w" style="--i:{{ $i }}">{{ $w }}</span> @endforeach</h1>
    <p class="lead w" style="--i:8">Register the birth, never miss a vaccine, and keep every record in one place.</p>
    <a class="btn w" style="--i:9" href="{{ route('register') }}">Create a free account</a>
    <a class="btn ghost w" style="--i:10" href="{{ route('login') }}">Log in</a>
  </div>
</section>

<section class="stats">
  <div><b class="count" data-to="9">0</b>checkups and vaccines planned for you</div>
  <div><b class="count" data-to="6">0</b>steps to register your baby</div>
  <div><b class="count" data-to="1">0</b>place for the whole health record</div>
</section>

<section class="journey" aria-label="Example vaccine journey">
  <h2 class="center" style="margin-bottom:2.5rem">Scroll through the first year</h2>
  @foreach([['Day 0','Born','BCG, Hepatitis B and OPV 0 are given at birth.'],['Week 1','First checkup','Weight, feeding and jaundice check.'],['Month 1','One-month visit','Growth and feeding review.'],['Month 2','First routine vaccines','Penta 1, OPV 1, PCV 1, Rota 1.'],['Month 6','Third round','Penta 3, OPV 3, PCV 3.'],['Month 9','Measles','Measles protection.'],['Year 1','One-year milestone','Growth review and MMR.']] as [$when,$t,$d])
  <div class="jstep"><small class="muted">{{ $when }}</small><h3>{{ $t }}</h3><p class="muted" style="margin:0">{{ $d }}</p></div>
  @endforeach
  <p class="muted center"><small>Example schedule. BabyTrack builds yours from your baby's birth date.</small></p>
</section>

<section class="feat">
  <h2 class="center" style="margin-bottom:1.5rem">Everything in one place</h2>
  <div class="grid">
    @foreach([['Schedule','Every checkup and vaccine, dated from the birth date.'],['Registration checklist','Know which papers to bring and in what order.'],['Clinics map','Find where vaccines are given and when they open.'],['Reminders','Alerts for what is due soon or late.'],['Health record','Weight, height and notes, with a growth chart.'],['Calendar export','Send every date to your phone calendar.']] as [$t,$d])
    <div class="card tilt" style="margin:0"><h3>{{ $t }}</h3><p class="muted" style="margin:0">{{ $d }}</p></div>
    @endforeach
  </div>
</section>

<section class="cta">
  <h2 style="color:#fff;font-size:2.4rem">Ready for the first appointment?</h2>
  <p style="color:#bfdad7">It takes one minute to add your baby.</p>
  <a class="btn" style="background:var(--warn);color:#2b2000" href="{{ route('register') }}">Get started</a>
</section>
@endsection
