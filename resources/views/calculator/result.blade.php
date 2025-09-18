@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card text-center">
      <div class="card-body">
        <h3 class="card-title mb-3">Result</h3>
        <p class="fs-4">{{ $expression }} = <strong>{{ $result }}</strong></p>
        <div class="d-flex justify-content-center gap-2">
          <a class="btn btn-primary" href="{{ route('calculator') }}">Back</a>
          <a class="btn btn-outline-secondary" href="{{ route('welcome') }}">Home</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
