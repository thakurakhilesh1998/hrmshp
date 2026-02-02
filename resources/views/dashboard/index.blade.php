@extends('layouts.auth')

@section('title', 'Dashboard | HRMS')

@section('content')
<div class="row">
    <div class="col-md-12 mb-3">
        <h4>Welcome, {{ auth()->user()->name }}</h4>
        <small class="text-muted">
            Role: {{ auth()->user()->role }}
        </small>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5>Employees</h5>
                <p class="display-6">0</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5>Departments</h5>
                <p class="display-6">0</p>
            </div>
        </div>
    </div>
</div>
@endsection
