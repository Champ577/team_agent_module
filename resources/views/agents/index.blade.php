@extends('layouts.app')

@section('content')

<h2 class="mb-4">Agents</h2>

@if(session('success'))
    <div id="success-alert" class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<!-- <div class="d-flex justify-content-between mb-3"> -->
    <!-- <a href="{{ route('teams.index') }}"  >Teams</a> -->
    <a href="{{ route('agents.create') }}" class="btn btn-primary mb-3" style="float:right">Add Agent</a>
<!-- </div> -->

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Team</th>
<th>Status</th>
<th>Action</th>
</tr>

@forelse($agents as $agent)

<tr>
<td>{{ $agent->id }}</td>
<td>{{ $agent->name }}</td>
<td>{{ $agent->email }}</td>
<td>{{ $agent->phone }}</td>
<td>{{ $agent->team->name ?? '' }}</td>

<td>
    <span class="badge {{ $agent->status ? 'bg-success' : 'bg-danger' }}">
        {{ $agent->status ? 'Active' : 'Inactive' }}
    </span>
</td>

<td>
<a href="{{ route('agents.show',$agent->id) }}" class="btn btn-info btn-sm">View</a>
<a href="{{ route('agents.edit',$agent->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('agents.destroy',$agent->id) }}" method="POST" style="display:inline">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
</form>

</td>
</tr>

@empty
<tr>
    <td colspan="7" class="text-center">No agents found</td>
</tr>
@endforelse

</table>

@endsection