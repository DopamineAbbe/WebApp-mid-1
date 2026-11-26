@extends('layouts.app')
@section('title','Clinics')
@push('head')<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">@endpush
@section('content')
<h1>Where to get vaccines</h1>
<p class="muted">Call before you go. Opening times can change.</p>
<div id="map" role="application" aria-label="Map of clinics"></div>
<div class="grid" style="margin-top:1.25rem">
@foreach($clinics as $c)
  <div class="card" style="margin:0">
    <h3>{{ $c->name }}</h3>
    <p style="margin:0">{{ $c->address }}, {{ $c->city }}</p>
    <p class="muted" style="margin:.25rem 0 0">{{ $c->hours }}@if($c->phone) · {{ $c->phone }}@endif</p>
    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $c->lat }},{{ $c->lng }}" target="_blank" rel="noopener">Get directions</a>
  </div>
@endforeach
</div>
@endsection
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const clinics = {{ Illuminate\Support\Js::from($clinics->map->only(['name','address','hours','lat','lng'])) }};
const map = L.map('map').setView(clinics.length ? [clinics[0].lat, clinics[0].lng] : [32.1167, 20.0667], 12);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {attribution: '&copy; OpenStreetMap contributors'}).addTo(map);
clinics.forEach(c => L.marker([c.lat, c.lng]).addTo(map).bindPopup('<b>' + c.name + '</b><br>' + (c.hours || '')));
</script>
@endpush
