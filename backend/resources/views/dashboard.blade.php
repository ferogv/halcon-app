@extends('layouts.app')
@section('title','Dashboard')

@section('content')
  <h1>Dashboard</h1>
  <div class="list-group">
    <a href="{{ route('orders.index') }}" class="list-group-item list-group-item-action">Orders</a>
    <a href="{{ route('users.index') }}" class="list-group-item list-group-item-action">Users</a>
    <a href="{{ route('orders.trash') }}" class="list-group-item list-group-item-action">Archived orders</a>
  </div>
@endsection
