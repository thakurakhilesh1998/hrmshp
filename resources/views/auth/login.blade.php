@extends('layouts.app')

@section('title', 'Login | HRMS')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                {{-- Logo --}}
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo_img1.png') }}"
                         alt="HRMS Logo"
                         style="height: 80px;">
                    <h5 class="mt-2 fw-bold">
                        Human Resource Management System
                    </h5>
                    <small class="text-muted">
                        Government Office Login
                    </small>
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Login Form --}}
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text"
                               name="username"
                               class="form-control"
                               value="{{ old('username') }}" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                        Captcha: <strong>{{ \App\Http\Controllers\CaptchaController::generate() }}</strong>
                        </label>
                        <input type="text" name="captcha" class="form-control" required>
                    </div>


                    <div class="mb-3 form-check">
                        <input type="checkbox"
                               name="remember"
                               class="form-check-input"
                               id="remember">
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            Login
                        </button>
                    </div>

                    {{-- @if (Route::has('password.request'))
                        <div class="text-center mt-3">
                            <a class="small" href="{{ route('password.request') }}">
                                Forgot your password?
                            </a>
                        </div>
                    @endif --}}

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
