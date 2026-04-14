@extends('layout.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.0.96/css/materialdesignicons.min.css" rel="stylesheet">

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Admin</h2>
        <p class="text-muted mb-0">Update admin account data</p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <form action="{{ route('admin-account.update', $admin->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ $admin->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ $admin->email }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password (optional)</label>
                    <input type="password" name="password" class="form-control">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin-account.index') }}" class="btn btn-secondary">Back</a>
                </div>

            </form>

        </div>

    </div>

</div>

@endsection