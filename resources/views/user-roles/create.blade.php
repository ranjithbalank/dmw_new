@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Assign Role to User</h2>
    <form action="{{ route('user-roles.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="user_id">User</label>
            <select class="form-control" id="user_id" name="user_id" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="role_id">Role</label>
            <select class="form-control" id="role_id" name="role_id" required>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}">
                        {{ $role->name }}
                        @if($role->unit)
                            (Unit: {{ $role->unit->name }})
                        @endif
                        @if($role->department)
                            (Dept: {{ $role->department->name }})
                        @endif
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Assign Role</button>
    </form>
</div>
@endsection
