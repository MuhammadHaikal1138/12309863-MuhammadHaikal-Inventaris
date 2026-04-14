@extends('layout.app')

@section('content')

    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.0.96/css/materialdesignicons.min.css" rel="stylesheet">

    <div class="container py-4">

        <div class="mb-4">
            <h2 class="fw-bold mb-1">Add Admin</h2>
            <p class="text-muted mb-0">Create new admin account</p>
        </div>

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <form action="{{ route('admin-account.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('admin-account.index') }}" class="btn btn-secondary">Back</a>
                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection