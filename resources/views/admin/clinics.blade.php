@extends('layouts.app')
@section('title','Manage clinics')
@section('content')
@php $fields = ['name'=>'Name','city'=>'City','address'=>'Address','phone'=>'Phone','hours'=>'Opening hours','lat'=>'Latitude','lng'=>'Longitude']; @endphp
<h1>Manage clinics</h1>
@if($errors->any())<p class="err">{{ $errors->first() }}</p>@endif
<details class="card" open><summary><h2 style="display:inline">Add a clinic</h2></summary>
  <form method="POST" action="{{ route('admin.clinics.store') }}" class="fgrid">@csrf
    @foreach($fields as $k=>$l)<div><label>{{ $l }}</label><input name="{{ $k }}" value="{{ old($k) }}" {{ in_array($k,['name','city','lat','lng'])?'required':'' }}></div>@endforeach
    <div style="align-self:end"><button>Add clinic</button></div>
  </form>
  <small class="muted">Tip: in Google Maps, right-click a place and click the coordinates to copy latitude and longitude.</small>
</details>
@foreach($clinics as $c)
<details class="card"><summary><strong>{{ $c->name }}</strong> <span class="muted">{{ $c->city }}</span></summary>
  <form method="POST" action="{{ route('admin.clinics.update',$c) }}" class="fgrid">@csrf @method('PUT')
    @foreach($fields as $k=>$l)<div><label>{{ $l }}</label><input name="{{ $k }}" value="{{ $c->$k }}"></div>@endforeach
    <div style="align-self:end"><button>Save</button></div>
  </form>
  <form method="POST" action="{{ route('admin.clinics.destroy',$c) }}" onsubmit="return confirm('Delete this clinic?')" style="margin-top:.75rem">@csrf @method('DELETE')<button class="btn danger small">Delete</button></form>
</details>
@endforeach
@endsection
