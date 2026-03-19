@extends('layouts.app')

@section('content')

<h2>Agent Details</h2>

<div class="card">

<div class="card-body">

<p><strong>Name:</strong> {{ $agent->name }}</p>

<p><strong>Email:</strong> {{ $agent->email }}</p>

<p><strong>Phone:</strong> {{ $agent->phone }}</p>

<p><strong>Team:</strong> {{ $agent->team->name ?? '' }}</p>

<p><strong>Status:</strong>
<span class="badge {{ $agent->status ? 'bg-success' : 'bg-danger' }}">
        {{ $agent->status ? 'Active' : 'Inactive' }}
    </span>
</p>

</div>

</div>

<br>

<a href="{{ route('agents.index') }}" class="btn btn-secondary" style="width: 100%">Back</a>

@endsection