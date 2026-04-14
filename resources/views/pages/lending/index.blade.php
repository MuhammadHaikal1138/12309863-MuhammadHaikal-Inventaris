@extends('layout.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.0.96/css/materialdesignicons.min.css" rel="stylesheet">

<div class="container py-4">

    @php $role = auth()->user()->role; @endphp

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Lendings</h2>
        <p class="text-muted mb-0">Manage borrowing records</p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Lending List</h5>

            @if ($role === 'staff')
                <a href="{{ route('lending.create') }}" class="btn btn-primary">
                    <i class="mdi mdi-plus"></i> Add
                </a>
            @endif
        </div>

        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Borrower</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                            <th>Borrowed by</th>
                            <th>Return by</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($lendings as $lend)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $lend->item->item_name }}</td>
                                <td>{{ $lend->qty }}</td>
                                <td>{{ $lend->person_name }}</td>
                                <td>{{ $lend->description ?? '-' }}</td>
                                <td>{{ $lend->created_at->format('d M Y') }}</td>

                                <td>
                                    @if ($lend->is_returned)
                                        <span class="badge bg-success">Returned</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Not Returned</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($role === 'staff')
                                        <div class="d-flex gap-2">

                                            @if (!$lend->is_returned)
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-warning"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#returnModal"
                                                    data-url="{{ route('lending.return', $lend->id) }}"
                                                    data-item="{{ $lend->item->item_name }}">
                                                    <i class="mdi mdi-restore"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-outline-success" disabled>
                                                    <i class="mdi mdi-check"></i>
                                                </button>
                                            @endif

                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteModal"
                                                data-url="{{ route('lending.destroy', $lend->id) }}">
                                                <i class="mdi mdi-trash-can"></i>
                                            </button>

                                        </div>
                                    @else
                                        <span class="text-muted small">Read Only</span>
                                    @endif
                                </td>

                                <td>{{ $lend->borrower->name ?? '-' }}</td>
                                <td>{{ $lend->returnReceiver->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    No data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="returnModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="returnForm" method="POST">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title">Return Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-3">Mark <b id="returnItemName"></b> as returned?</p>

                    <!-- <label class="form-label">Receiver Name</label>
                    <input type="text" name="receiver_name" class="form-control" required> -->
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Confirm</button>
                </div>

            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h5 class="modal-title text-danger">Delete Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    Are you sure you want to delete this record?
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const returnModal = document.getElementById('returnModal');
    returnModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('returnForm').action = button.getAttribute('data-url');
        document.getElementById('returnItemName').textContent = button.getAttribute('data-item');
    });

    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('deleteForm').action = button.getAttribute('data-url');
    });

});
</script>

@endsection