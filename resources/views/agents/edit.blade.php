@extends('layouts.app')

@section('content')

<h2>Edit Agent</h2>

@if ($errors->any())
    <div id="alert-danger" class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('agents.update',$agent->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" value="{{ $agent->name }}" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" value="{{ $agent->email }}" class="form-control">
</div>

<div class="mb-3">
<label>Phone</label>
<input type="text" name="phone" value="{{ $agent->phone }}" class="form-control">
</div>

<div class="mb-3">
<label>Team</label>

<select name="team_id" class="form-control">

@foreach($teams as $team)

<option value="{{ $team->id }}" {{ $agent->team_id == $team->id ? 'selected' : '' }}>
{{ $team->name }}
</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Status</label>

<select name="status" class="form-control">

<option value="1" {{ $agent->status == 1 ? 'selected' : '' }}>Active</option>
<option value="0" {{ $agent->status == 0 ? 'selected' : '' }}>Inactive</option>

</select>

</div>

<button class="btn btn-success">Update</button>

<a href="{{ route('agents.index') }}" class="btn btn-secondary">Back</a>

</form>

@endsection