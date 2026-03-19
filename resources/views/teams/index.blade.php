@extends('layouts.app')

@section('content')

<h2>Teams</h2>
@if(session('success'))
    <div id="success-alert" class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
<a href="{{ route('teams.create') }}" class="btn btn-primary mb-3" style="float:right">Add Team</a>
<!-- <a href="/agents" class="mb-3">Agents</a> -->
<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Name</th>
<th>Status</th>
<th>Actions</th>
</tr>

@forelse($teams as $team)

<tr>

<td>{{ $team->id }}</td>
<td>{{ $team->name }}</td>
<td>
    <span class="badge {{ $team->status ? 'bg-success' : 'bg-danger' }}">
        {{ $team->status ? 'Active' : 'Inactive' }}
    </span>
</td>
<td>

<a href="{{ route('teams.show',$team->id) }}" class="btn btn-info btn-sm">View</a>

<a href="{{ route('teams.edit',$team->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('teams.destroy',$team->id) }}" method="POST" style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">Delete</button>

</form>

</td>

</tr>


 
@empty
<tr>
    <td colspan="7" class="text-center">No teams found</td>
</tr>
@endforelse

</table>

@endsection