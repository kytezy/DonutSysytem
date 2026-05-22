@extends('layouts.app')

@section('title', 'Register | Donut Delight')

@section('content')
<div class="container auth-shell">
    <div class="row justify-content-center w-100">
        <div class="col-xl-10">
            <div class="auth-card">
                <div class="row g-0">
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="auth-side p-5 h-100">
                            <div class="auth-mark mb-4">
                                <div class="donut-visual" style="width: 3rem;" aria-hidden="true"></div>
                            </div>
                            <h1 class="h3 fw-bold mb-3">Create Access</h1>
                            <p class="text-muted mb-4">Choose customer access for shopping or admin access for store management.</p>
                            <div class="border-top pt-4">
                                <p class="small text-muted mb-1">After registration</p>
                                <p class="mb-0 fw-semibold">You will be sent to the correct dashboard.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="p-4 p-md-5">
                            <span class="badge donut-badge rounded-pill mb-3">New account</span>
                            <h2 class="fw-bold mb-1">Register</h2>
                            <p class="text-muted mb-4">Fill in your details and select your role.</p>

                            <form method="POST" action="{{ route('register.store') }}" class="auth-form">
                                @csrf

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="name">Name</label>
                                        <input
                                            class="form-control @error('name') is-invalid @enderror"
                                            id="name"
                                            type="text"
                                            name="name"
                                            value="{{ old('name') }}"
                                            autocomplete="name"
                                            required
                                            autofocus
                                        >
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="email">Email address</label>
                                        <input
                                            class="form-control @error('email') is-invalid @enderror"
                                            id="email"
                                            type="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            autocomplete="email"
                                            required
                                        >
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Register as</label>
                                        <div class="role-options">
                                            <label class="role-option">
                                                <input type="radio" name="role" value="customer" @checked(old('role', 'customer') === 'customer')>
                                                <span class="fw-semibold">Customer</span>
                                                <div class="small text-muted mt-1">Shop and track orders.</div>
                                            </label>
                                            <label class="role-option">
                                                <input type="radio" name="role" value="admin" @checked(old('role') === 'admin')>
                                                <span class="fw-semibold">Admin</span>
                                                <div class="small text-muted mt-1">Manage products and orders.</div>
                                            </label>
                                        </div>
                                        @error('role')
                                            <div class="text-danger small mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="password">Password</label>
                                        <input
                                            class="form-control @error('password') is-invalid @enderror"
                                            id="password"
                                            type="password"
                                            name="password"
                                            autocomplete="new-password"
                                            required
                                        >
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="password_confirmation">Confirm password</label>
                                        <input
                                            class="form-control"
                                            id="password_confirmation"
                                            type="password"
                                            name="password_confirmation"
                                            autocomplete="new-password"
                                            required
                                        >
                                    </div>
                                </div>

                                <button class="btn btn-dark w-100 py-2 mt-4" type="submit">Register</button>
                            </form>

                            <p class="text-center text-muted mt-4 mb-0">
                                Already have an account?
                                <a class="fw-semibold" href="{{ route('login') }}">Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
