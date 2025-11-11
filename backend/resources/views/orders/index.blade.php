@extends('layouts.app')
@section('title','Orders')

@section('content')
  <h1>Orders</h1>
  <a href="{{ route('orders.create') }}" class="btn btn-primary mb-3">Create order</a>
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Invoice</th><th>Customer</th><th>Status</th><th>Created</th><th></th></tr></thead>
    <tbody>
      @foreach($orders as $o)
        <tr>
          <td>{{ $o->id }}</td>
          <td><a href="{{ route('orders.show',$o) }}">{{ $o->invoice_number }}</a></td>
          <td>{{ $o->customer_name }}</td>
          <td>{{ $o->status }}</td>
          <td>{{ $o->created_at->format('Y-m-d') }}</td>
          <td>
            <a href="{{ route('orders.edit',$o) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="{{ route('orders.destroy',$o) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Archive</button></form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
  {{ $orders->links() }}
@endsection
