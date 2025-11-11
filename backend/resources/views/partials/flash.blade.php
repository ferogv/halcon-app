@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@error('*')
  <div class="alert alert-danger">{{ $message }}</div>
@enderror
