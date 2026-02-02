@extends('layouts.app')

@section('title', 'HRMS | Home')

@section('content')

<div class="row align-items-center">
    <div class="col-md-7">
        <h2 class="fw-bold mb-3">
            Human Resource Management System (HRMS)
        </h2>

        <p class="text-muted">
            The Human Resource Management System (HRMS) is designed to manage
            employee records, service details, postings, and administrative
            functions in a secure and efficient manner for government offices.
        </p>

        <ul class="list-group list-group-flush mb-4">
            <li class="list-group-item">✔ Employee Master Data Management</li>
            <li class="list-group-item">✔ Department & Designation Management</li>
            <li class="list-group-item">✔ Leave & Attendance Records</li>
            <li class="list-group-item">✔ Role-based Secure Access</li>
            <li class="list-group-item">✔ Government-compliant Record Keeping</li>
        </ul>

        <a href="{{ route('login') }}" class="btn btn-primary">
            Login to HRMS
        </a>
    </div>

    <div class="col-md-5 text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/942/942748.png"
             class="img-fluid"
             style="max-height: 300px;"
             alt="HRMS">
    </div>
</div>

@endsection
