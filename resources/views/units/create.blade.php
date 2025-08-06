@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create New Unit</h2>
    <form action="{{ route('units.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Unit Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <button type="submit" class="btn btn-primary">Create Unit</button>
    </form>
</div>
@endsection
