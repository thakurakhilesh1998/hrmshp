<div class="sidebar d-flex flex-column vh-100 p-3">

    <h5 class="text-white fw-bold mb-4">
        HRMS
    </h5>

    <ul class="nav nav-pills flex-column mb-auto">

        <li class="nav-item mb-1">
            <a href="{{ route('dashboard') }}" class="nav-link text-white">
                Dashboard
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="{{ route('employees.create') }}" class="nav-link text-white">
                Add Employee
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="{{ route('designations.index') }}" class="nav-link text-white">
                Create Designation
            </a>
        </li>

        <li class="nav-item mb-1">
            <a href="{{ route('posting-places.index') }}" class="nav-link text-white">
                Manage Posting Places
            </a>
        </li>

    </ul>

    <hr class="text-white">

    <small class="text-white">
        Logged in as:<br>
        <strong>{{ auth()->user()->username }}</strong>
    </small>
</div>
