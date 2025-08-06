@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create New Permission</h2>
    <form action="{{ route('permissions.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">System Name (code)</label>
            <input type="text" class="form-control" id="name" name="name" required>
            <small class="form-text text-muted">Use lowercase with hyphens (e.g., "edit-payroll")</small>
        </div>
        <div class="form-group">
            <label for="label">Display Name</label>
            <input type="text" class="form-control" id="label" name="label" required>
        </div>
        <button type="submit" class="btn btn-primary">Create Permission</button>
    </form>
</div>
@endsection
