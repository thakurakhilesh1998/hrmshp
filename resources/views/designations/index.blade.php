@extends('layouts.auth')

@section('title', 'Designation Master')

@section('content')

<div class="row">

    {{-- ADD DESIGNATION FORM --}}
    <div class="col-md-6">
        <h5 class="mb-3">Add Designation</h5>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('designations.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Designation Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <button class="btn btn-primary">Save</button>
        </form>
    </div>

</div>

<hr class="my-4">

{{-- DESIGNATION LIST --}}
<div class="row">
    <div class="col-md-8">

        <h5 class="mb-3">Designation List</h5>

        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th width="10%">Sr. No.</th>
                    <th>Designation Name</th>
                    <th width="25%">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($designations as $index => $designation)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $designation->name }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal{{ $designation->id }}">
                            Edit
                        </button>

                        <button class="btn btn-sm btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $designation->id }}">
                            Delete
                        </button>
                    </td>
                </tr>

                {{-- EDIT MODAL --}}
                <div class="modal fade" id="editModal{{ $designation->id }}">
                    <div class="modal-dialog">
                        <form method="POST" action="{{ route('designations.update', $designation) }}">
                            @csrf
                            @method('PUT')

                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Designation</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Designation Name</label>
                                        <input type="text"
                                               name="name"
                                               class="form-control"
                                               value="{{ $designation->name }}"
                                               required>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- DELETE MODAL --}}
                <div class="modal fade" id="deleteModal{{ $designation->id }}">
                    <div class="modal-dialog modal-dialog-centered">
                        <form method="POST" action="{{ route('designations.destroy', $designation) }}">
                            @csrf
                            @method('DELETE')

                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title text-danger">Confirm Delete</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    Are you sure you want to delete
                                    <strong>{{ $designation->name }}</strong>?
                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button class="btn btn-danger">Delete</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">
                        No designations found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
