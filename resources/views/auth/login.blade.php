@extends('layouts.app')

@section('title', 'Login | Donut Delight')

@section('content')
<div class="container auth-shell">
    <div class="row justify-content-center w-100">
        <div class="col-xl-9">
            <div class="auth-card">
                <div class="row g-0">
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="auth-side p-5 h-100">
                            <div class="auth-mark mb-4">
                                <div class="donut-visual" style="width: 3rem;" aria-hidden="true"></div>
                            </div>
                            <h1 class="h3 fw-bold mb-3">Donut Delight</h1>
                            <p class="text-muted mb-4">Sign in to continue to your customer or admin dashboard.</p>
                            <div class="border-top pt-4">
                                <p class="small text-muted mb-1">Demo admin</p>
                                <p class="mb-0 fw-semibold">admin@example.com</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="p-4 p-md-5">
                            <span class="badge donut-badge rounded-pill mb-3">Welcome back</span>
                            <h2 class="fw-bold mb-1">Login</h2>
                            <p class="text-muted mb-4">Enter your account details.</p>

                            <form method="POST" action="{{ route('login.store') }}" class="auth-form">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label" for="email">Email address</label>
                                    <input
                                        class="form-control @error('email') is-invalid @enderror"
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        autocomplete="email"
                                        required
                                        autofocus
                                    >
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="password">Password</label>
                                    <input
                                        class="form-control @error('password') is-invalid @enderror"
                                        id="password"
                                        type="password"
                                        name="password"
                                        autocomplete="current-password"
                                        required
                                    >
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" id="remember" type="checkbox" name="remember" value="1">
                                        <label class="form-check-label" for="remember">Remember me</label>
                                    </div>
                                </div>

                                <button class="btn btn-dark w-100 py-2" type="submit">Login</button>
                            </form>

                            <p class="text-center text-muted mt-4 mb-0">
                                No account yet?
                                <a class="fw-semibold" href="{{ route('register') }}">Create one</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
