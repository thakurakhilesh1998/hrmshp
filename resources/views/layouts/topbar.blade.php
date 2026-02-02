<nav class="navbar navbar-light bg-light border-bottom px-4">
    <div class="ms-auto">

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">
                Logout
            </button>
        </form>

    </div>
</nav>
