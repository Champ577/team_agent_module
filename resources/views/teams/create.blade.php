@extends('layouts.app')

@section('content')

<h2>Add Team</h2>
@if ($errors->any())
    <div id="alert-danger" class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form method="POST" action="{{ route('teams.store') }}">

@csrf

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control">
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-control">
<option value="1">Active</option>
<option value="0">Inactive</option>
</select>
</div>

<button class="btn btn-success">Save Team</button>

<a href="{{ route('teams.index') }}" class="btn btn-secondary">Back</a>

</form>

@endsection