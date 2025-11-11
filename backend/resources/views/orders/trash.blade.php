@extends('layouts.app')
@section('title','Archived orders')

@section('content')
  <h1>Archived orders</h1>
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Invoice</th><th>Deleted at</th><th></th></tr></thead>
    <tbody>
      @foreach($orders as $o)
        <tr>
          <td>{{ $o->id }}</td>
          <td>{{ $o->invoice_number }}</td>
          <td>{{ $o->deleted_at }}</td>
          <td>
            <form action="{{ route('orders.restore',$o->id) }}" method="POST" style="display:inline">@csrf @method('PATCH')<button class="btn btn-sm btn-success">Restore</button></form>
            <form action="{{ route('orders.forceDelete',$o->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete permanently</button></form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endsection
