@extends('layout.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.0.96/css/materialdesignicons.min.css" rel="stylesheet">

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Admin Accounts</h2>
        <p class="text-muted mb-0">Manage admin users</p>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div></div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin-account.export') }}" class="btn btn-success d-flex align-items-center gap-1">
                Export
            </a>

            <a href="{{ route('admin-account.create') }}" class="btn btn-primary d-flex align-items-center gap-1">
                <i class="mdi mdi-plus"></i>
                Add
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th class="text-center" style="width: 140px;">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($admins as $index => $admin)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-medium">{{ $admin->name }}</td>
                                <td>{{ $admin->email }}</td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('admin-account.edit', $admin->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <button class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $admin->id }}">
                                            Delete
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No admin accounts found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    @foreach ($admins as $admin)
        <div class="modal fade" id="deleteModal{{ $admin->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Delete Confirmation</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        Are you sure you want to delete <b>{{ $admin->name }}</b>?
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                        <form action="{{ route('admin-account.destroy', $admin->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    @endforeach

</div>

@endsection