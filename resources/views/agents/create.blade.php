@extends('layouts.app')

@section('content')

<h2>Add Agent</h2>
@if ($errors->any())
    <div id="alert-danger" class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('agents.store') }}" method="POST">

@csrf

<input type="text" name="name" placeholder="Name" class="form-control mb-2">

<input type="email" name="email" placeholder="Email" class="form-control mb-2">

<input type="text" name="phone" placeholder="Phone" class="form-control mb-2">

<select name="team_id" class="form-control mb-2">

@foreach($teams as $team)

<option value="{{ $team->id }}">{{ $team->name }}</option>

@endforeach

</select>

<button class="btn btn-success">Save Agent</button>
<a href="{{ route('agents.index') }}" class="btn btn-secondary">Back</a>


</form>

@endsection