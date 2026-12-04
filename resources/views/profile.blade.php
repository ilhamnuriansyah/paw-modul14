@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>{{ $pageTitle }}</h4>
    <hr>
    <div class="p-5 bg-light rounded-3 border">
        <div class="d-flex align-items-center mb-3">
            <i class="bi-person-circle fs-1 text-primary me-3"></i>
            <div>
                <h5 class="mb-0">{{ Auth::user()->name }}</h5>
                <small class="text-muted">{{ Auth::user()->email }}</small>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-6 mb-2">
                <label class="form-label fw-bold">Nama Pengguna</label>
                <p class="form-control-plaintext">{{ Auth::user()->name }}</p>
            </div>
            <div class="col-md-6 mb-2">
                <label class="form-label fw-bold">Alamat Email</label>
                <p class="form-control-plaintext">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
