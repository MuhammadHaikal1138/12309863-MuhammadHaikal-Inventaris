@extends('layout.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.0.96/css/materialdesignicons.min.css" rel="stylesheet">

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Operator Accounts</h2>
        <p class="text-muted mb-0">Manage operator accounts</p>
    </div>

    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="{{ route('operator-account.export') }}" class="btn btn-success">
            Export
        </a>

        <a href="{{ route('operator-account.create') }}" class="btn btn-primary">
            + Add
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($operators as $index => $op)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $op->name }}</td>
                                <td>{{ $op->email }}</td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('operator-account.edit', $op->id) }}"
                                            class="btn btn-sm btn-warning">
                                            edit
                                        </a>

                                        <button class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $op->id }}">
                                            delete
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No operator accounts found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@foreach ($operators as $op)
    <div class="modal fade" id="deleteModal{{ $op->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title text-danger">Delete Confirmation</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    Are you sure you want to delete <b>{{ $op->name }}</b>?
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                    <form action="{{ route('operator-account.destroy', $op->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger">
                            Delete
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endforeach

@endsection