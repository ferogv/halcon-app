@extends('layouts.app')
@section('title','Users')

@section('content')
  <h1>Users</h1>
  <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Create user</a>
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Active</th><th></th></tr></thead>
    <tbody>
      @foreach($users as $u)
        <tr>
          <td>{{ $u->id }}</td>
          <td>{{ $u->name }}</td>
          <td>{{ $u->email }}</td>
          <td>{{ optional($u->role)->name }}</td>
          <td>{{ $u->active ? 'Yes' : 'No' }}</td>
          <td><a href="{{ route('users.edit',$u) }}" class="btn btn-sm btn-outline-secondary">Edit</a></td>
        </tr>
      @endforeach
    </tbody>
  </table>
  {{ $users->links() }}
@endsection
