@extends('layouts.auth')

@section('title', 'Add Employee')

@section('content')

<h5 class="mb-4">Add Employee</h5>

<form method="POST" action="{{ route('employees.store') }}">
@csrf

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Employee Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Designation</label>
        <select name="designation_id" class="form-select select-search" required>
            <option value="">Select</option>
            @foreach($designations as $designation)
                <option value="{{ $designation->id }}">{{ $designation->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="date_of_birth" class="form-control">
    </div>

    <div class="col-md-4">
        <label class="form-label">Date of Joining</label>
        <input type="date" name="date_of_joining" class="form-control">
    </div>

    <div class="col-md-4">
        <label class="form-label">Date of Confirmation</label>
        <input type="date" name="date_of_confirmation" class="form-control">
    </div>

    <div class="col-md-4">
        <label class="form-label">Date of Regularization</label>
        <input type="date" name="date_of_regularization" class="form-control">
    </div>

    <div class="col-md-4">
        <label class="form-label">Employment Type</label>
        <select name="employment_type" class="form-select">
            <option value="Contractual">Contractual</option>
            <option value="Regular">Regular</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Current Place of Posting</label>
        <select name="posting_place_id" class="form-select select-search">
            @foreach($postingPlaces as $place)
                <option value="{{ $place->id }}">{{ $place->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Education Qualification</label>
        <select name="education_qualification" class="form-select">
            <option>10+2</option>
            <option>Graduate</option>
            <option>Post Graduate</option>
            <option>Professional</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Category</label>
        <select name="category" class="form-select">
            <option>General</option>
            <option>SC</option>
            <option>ST</option>
            <option>OBC</option>
        </select>
    </div>

</div>

<div class="mt-4">
    <button class="btn btn-success">Save Employee</button>
</div>

</form>

@push('scripts')
<script>
    $(document).ready(function () {
        $('.select-search').select2({
            placeholder: 'Select an option',
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endpush

@endsection
