@extends('layouts.auth')

@section('title', 'Place of Posting Master')

@section('content')

<div class="row">

    {{-- ADD PLACE FORM --}}
    <div class="col-md-6">
        <h5 class="mb-3">Add Place of Posting</h5>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('posting-places.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Place Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">District</label>
                <input type="text" name="district" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Place Level</label>
                <select name="level" class="form-select" required>
                    <option value="">Select</option>
                    <option value="dir">State</option>
                    <option value="district">District</option>
                    <option value="block">Block</option>
                    <option value="gp">Gram Panchayat</option>
                    <option value="prti">PRTI</option>
                </select>
            </div>

            <button class="btn btn-primary">Save</button>
        </form>
    </div>

</div>

<hr class="my-4">

{{-- PLACE LIST --}}
<div class="row">
    <div class="col-md-10">

        <h5 class="mb-3">Place of Posting List</h5>

        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th width="8%">Sr. No.</th>
                    <th>Place Name</th>
                    <th>District</th>
                    <th>Level</th>
                    <th width="20%">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($postingPlaces as $index => $place)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $place->name }}</td>
                    <td>{{ $place->district }}</td>
                    <td>{{ $place->level }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal{{ $place->id }}">
                            Edit
                        </button>

                        <button class="btn btn-sm btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $place->id }}">
                            Delete
                        </button>
                    </td>
                </tr>

                {{-- EDIT MODAL --}}
                <div class="modal fade" id="editModal{{ $place->id }}">
                    <div class="modal-dialog">
                        <form method="POST" action="{{ route('posting-places.update', $place) }}">
                            @csrf
                            @method('PUT')

                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Place of Posting</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Place Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $place->name }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">District</label>
                                        <input type="text" name="district" class="form-control" value="{{ $place->district }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Place Level</label>
                                        <select name="level" class="form-select" required>
                                            @foreach(['State','District','Block','Gram Panchayat','PRTI'] as $level)
                                                <option value="{{ $level }}" {{ $place->level == $level ? 'selected' : '' }}>
                                                    {{ $level }}
                                                </option>
                                            @endforeach
                                        </select>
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
                <div class="modal fade" id="deleteModal{{ $place->id }}">
                    <div class="modal-dialog modal-dialog-centered">
                        <form method="POST" action="{{ route('posting-places.destroy', $place) }}">
                            @csrf
                            @method('DELETE')

                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title text-danger">Confirm Delete</h5>
                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    Are you sure you want to delete
                                    <strong>{{ $place->name }}</strong>?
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
                    <td colspan="5" class="text-center text-muted">
                        No places found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
