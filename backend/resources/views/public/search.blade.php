@extends('layouts.app')
@section('title','Public search')

@section('content')
  <h1>Search by invoice</h1>
  <form method="GET" action="{{ route('public.search') }}" class="form-inline mb-3">
    <input name="invoice" class="form-control mr-2" placeholder="Invoice number (e.g. INV-1004)" value="{{ request('invoice') }}">
    <button class="btn btn-primary">Search</button>
  </form>

  @if(isset($order) && $order)
    <div class="card">
      <div class="card-body">
        <h5 class="mb-2">Invoice: {{ $order->invoice_number }}</h5>
        <p class="mb-1"><strong>Status:</strong> {{ $order->status }}</p>
        <p class="mb-1"><strong>Customer:</strong> {{ $order->customer_name }} ({{ $order->customer_number }})</p>
        @if($order->status === 'Delivered')
          <p class="mb-2">Delivered evidence:</p>
          @forelse($order->photos->where('type','delivery') as $photo)
            <img src="{{ $photo->url }}" class="img-fluid mb-2" style="max-width:360px">
          @empty
            <p class="text-muted">No delivery evidence uploaded yet.</p>
          @endforelse
        @elseif($order->status === 'In route')
          <p class="mb-2">In-route evidence (load):</p>
          @forelse($order->photos->where('type','load') as $photo)
            <img src="{{ $photo->url }}" class="img-fluid mb-2" style="max-width:360px">
          @empty
            <p class="text-muted">No load evidence uploaded yet.</p>
          @endforelse
        @else
          <p class="text-muted">Ordered at: {{ optional($order->ordered_at)->format('Y-m-d H:i') }}</p>
        @endif
      </div>
    </div>
  @elseif(request()->has('invoice'))
    <div class="alert alert-warning">No order found for that invoice.</div>
  @endif
@endsection
