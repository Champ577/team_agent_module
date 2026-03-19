@extends('layouts.app')

@section('content')

<h2>Edit Team</h2>

@if ($errors->any())
    <div id="alert-danger" class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('teams.update',$team->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Team Name</label>
<input type="text" name="name" value="{{ $team->name }}" class="form-control">
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control">{{ $team->description }}</textarea>
</div>

<div class="mb-3">
<label>Status</label>

<select name="status" class="form-control">

<option value="1" {{ $team->status == 1 ? 'selected' : '' }}>Active</option>
<option value="0" {{ $team->status == 0 ? 'selected' : '' }}>Inactive</option>

</select>

</div>

<button class="btn btn-success">Update</button>

<a href="{{ route('teams.index') }}" class="btn btn-secondary">Back</a>

</form>

@endsection