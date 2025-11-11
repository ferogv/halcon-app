@extends('layouts.app')
@section('title','Edit user')

@section('content')
  <h1>Edit user</h1>
  <form method="POST" action="{{ route('users.update',$user) }}">
    @csrf @method('PATCH')
    <div class="form-group"><label>Name</label><input name="name" class="form-control" value="{{ old('name',$user->name) }}"></div>
    <div class="form-group"><label>Email</label><input name="email" class="form-control" value="{{ old('email',$user->email) }}"></div>
    <div class="form-group"><label>Role</label>
      <select name="role_id" class="form-control">
        <option value="">--</option>
        @foreach($roles as $r)
          <option value="{{ $r->id }}" {{ $user->role_id == $r->id ? 'selected':'' }}>{{ $r->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="form-check">
      <input type="checkbox" name="active" class="form-check-input" id="activeCheck" {{ $user->active ? 'checked':'' }}>
      <label for="activeCheck" class="form-check-label">Active</label>
    </div>
    <button class="btn btn-primary mt-2">Update</button>
  </form>
@endsection
