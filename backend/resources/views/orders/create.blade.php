@extends('layouts.app')
@section('title','Create order')

@section('content')
  <h1>Create order</h1>
  <form method="POST" action="{{ route('orders.store') }}">
    @csrf
    <div class="form-group"><label>Invoice number</label><input name="invoice_number" class="form-control" value="{{ old('invoice_number') }}"></div>
    <div class="form-group"><label>Customer number</label><input name="customer_number" class="form-control" value="{{ old('customer_number') }}"></div>
    <div class="form-group"><label>Customer name</label><input name="customer_name" class="form-control" value="{{ old('customer_name') }}"></div>
    <div class="form-group"><label>Delivery address</label><input name="delivery_address" class="form-control" value="{{ old('delivery_address') }}"></div>
    <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control">{{ old('notes') }}</textarea></div>
    <button class="btn btn-primary">Save</button>
  </form>
@endsection
