@extends('layouts.app')
@section('title','Edit order')

@section('content')
  <h1>Edit order {{ $order->invoice_number }}</h1>
  <form method="POST" action="{{ route('orders.update',$order) }}">
    @csrf @method('PATCH')
    <div class="form-group"><label>Customer name</label><input name="customer_name" class="form-control" value="{{ old('customer_name',$order->customer_name) }}"></div>
    <div class="form-group"><label>Delivery address</label><input name="delivery_address" class="form-control" value="{{ old('delivery_address',$order->delivery_address) }}"></div>
    <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control">{{ old('notes',$order->notes) }}</textarea></div>
    <button class="btn btn-primary">Update</button>
  </form>
@endsection
