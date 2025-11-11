@extends('layouts.app')
@section('title','Order '.$order->invoice_number)

@section('content')
  <h1>Order {{ $order->invoice_number }}</h1>
  <p><strong>Status:</strong> {{ $order->status }}</p>
  <p><strong>Customer:</strong> {{ $order->customer_name }} ({{ $order->customer_number }})</p>
  <p><strong>Address:</strong> {{ $order->delivery_address }}</p>

  <h4>Photos</h4>
  @forelse($order->photos as $photo)
    <div class="mb-2">
      <strong>{{ ucfirst($photo->type) }}</strong><br>
      <img src="{{ $photo->url }}" style="max-width:400px" class="img-fluid">
    </div>
  @empty
    <p class="text-muted">No photos yet.</p>
  @endforelse

  <h4>Upload evidence</h4>
  <form action="{{ route('orders.photo',$order) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
      <label>Type</label>
      <select name="type" class="form-control">
        <option value="load">Load</option>
        <option value="delivery">Delivery</option>
      </select>
    </div>
    <div class="form-group"><input type="file" name="photo" class="form-control-file"></div>
    <button class="btn btn-primary">Upload</button>
  </form>

  <h4>Change status</h4>
  <form method="POST" action="{{ route('orders.status',$order) }}">
    @csrf @method('PATCH')
    <select name="status" class="form-control mb-2">
      <option {{ $order->status=='Ordered'?'selected':'' }}>Ordered</option>
      <option {{ $order->status=='In process'?'selected':'' }}>In process</option>
      <option {{ $order->status=='In route'?'selected':'' }}>In route</option>
      <option {{ $order->status=='Delivered'?'selected':'' }}>Delivered</option>
    </select>
    <button class="btn btn-secondary">Update status</button>
  </form>
@endsection
