@extends('layouts.app')

@section('content')

<h2>Team Details</h2>

<div class="card">
<div class="card-body">

<p><strong>ID:</strong> {{ $team->id }}</p>

<p><strong>Name:</strong> {{ $team->name }}</p>

<p><strong>Description:</strong> {{ $team->description }}</p>

<p><strong>Status:</strong> 
    <span class="badge {{ $team->status ? 'bg-success' : 'bg-danger' }}">
        {{ $team->status ? 'Active' : 'Inactive' }}
    </span>
</p>

</div>
</div>

<br>

<a href="{{ route('teams.index') }}" class="btn btn-secondary" style="width: 100%">Back</a>

@endsection