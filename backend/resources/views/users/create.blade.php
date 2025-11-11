@extends('layouts.app')
@section('title','Create user')

@section('content')
  <h1>Create user</h1>
  <form method="POST" action="{{ route('users.store') }}">
    @csrf
    <div class="form-group"><label>Name</label><input name="name" class="form-control" value="{{ old('name') }}"></div>
    <div class="form-group"><label>Email</label><input name="email" class="form-control" value="{{ old('email') }}"></div>
    <div class="form-group"><label>Password</label><input name="password" type="password" class="form-control"></div>
    <div class="form-group"><label>Password confirmation</label><input name="password_confirmation" type="password" class="form-control"></div>
    <div class="form-group"><label>Role</label>
      <select name="role_id" class="form-control">
        <option value="">--</option>
        @foreach(\App\Role::all() as $r)
          <option value="{{ $r->id }}">{{ $r->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="form-check">
      <input type="checkbox" name="active" class="form-check-input" checked id="activeCheck">
      <label for="activeCheck" class="form-check-label">Active</label>
    </div>
    <button class="btn btn-primary mt-2">Save</button>
  </form>
@endsection
